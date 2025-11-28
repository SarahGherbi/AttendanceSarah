<?php
require_once 'db_connect.php';
$conn = db_connect();

$session_id = isset($_GET['session_id']) ? (int)$_GET['session_id'] : 0;
if ($session_id <= 0) die("Invalid session.");

// Load session
$sq = $conn->prepare("SELECT * FROM attendance_sessions WHERE id=?");
$sq->bind_param("i", $session_id);
$sq->execute();
$session = $sq->get_result()->fetch_assoc();
$sq->close();

if (!$session) die("Session not found.");

// Determine which session number to use for attendance_records (records use session numbers 1..6)
$session_num = isset($_GET['session_num']) ? (int)$_GET['session_num'] : 0;

// Check whether any attendance_records exist for the provided session_id (could be a session number)
$cntStmt = $conn->prepare("SELECT COUNT(*) AS c FROM attendance_records WHERE session_id = ?");
$cntStmt->bind_param('i', $session_id);
$cntStmt->execute();
$cntRes = $cntStmt->get_result();
$cntRow = $cntRes->fetch_assoc();
$recordsForParam = intval($cntRow['c']);
$cntStmt->close();

$usedFallback = false;
$rows = null;

if ($session_num >= 1 && $session_num <= 6) {
    // explicit session number requested
    $use_session = $session_num;
} else {
    // no explicit session_num provided
    if ($recordsForParam > 0 && $session_id >= 1 && $session_id <= 6) {
        // param itself looks like a valid session number
        $use_session = $session_id;
    } else if ($recordsForParam === 0) {
        // No records for given param - likely the param is attendance_sessions.id
        // Ask the user which session number (1..6) to view
        ?>
        <!DOCTYPE html>
        <html>
        <head>
        <meta charset="utf-8">
        <title>Choose Session Number</title>
        <link rel="stylesheet" href="style.css">
        </head>
        <body>
        <h1>Choose Session Number to View</h1>
        <p>Session record id: <strong><?= htmlspecialchars($session_id) ?></strong></p>
        <form method="GET" action="view_attendance.php" style="text-align:center; margin-top:20px;">
            <input type="hidden" name="session_id" value="<?= htmlspecialchars($session_id) ?>">
            <label for="session_num">Session number (1..6): </label>
            <select name="session_num" id="session_num">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?= $i ?>">S<?= $i ?></option>
                <?php endfor; ?>
            </select>
            <button type="submit">View</button>
        </form>
        <div style="text-align:center;margin-top:20px;"><a href="index.php">Back to Home</a></div>
        </body>
        </html>
        <?php
        exit;
    } else {
        // fallback: treat param as session number if within 1..6
        $maybe = (int)$session_id;
        if ($maybe >= 1 && $maybe <= 6) {
            $use_session = $maybe;
            $usedFallback = true;
        } else {
            // nothing sensible - default to 1
            $use_session = 1;
        }
    }
}

// Load attendance rows for chosen session number
$q = $conn->prepare(
    "SELECT s.fullname, s.matricule, COALESCE(r.status, 'absent') AS status
     FROM students s
     LEFT JOIN attendance_records r ON s.id = r.student_id AND r.session_id = ?
     ORDER BY s.fullname"
);
$q->bind_param('i', $use_session);
$q->execute();
$rows = $q->get_result();
$q->close();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>View Attendance</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Attendance — Session <?= htmlspecialchars($session_id) ?></h1>

<?php
// helpful debug info for troubleshooting
$countQ = $conn->query("SELECT COUNT(*) AS c FROM students");
$totalStudents = $countQ ? intval($countQ->fetch_assoc()['c']) : 0;
$returned = $rows ? $rows->num_rows : 0;
?>
<div style="max-width:900px;margin:auto;">
    <div style="margin-bottom:10px; font-size:14px; color:#444; text-align:left;">
        <strong>Debug:</strong> Session ID: <?= htmlspecialchars($session_id) ?>; Total students: <?= $totalStudents ?>; Rows returned: <?= $returned ?>
        <?php if (isset($usedFallback) && $usedFallback): ?>
            <br><em>Note: fallback used — treated parameter as session number (1..6).</em>
        <?php endif; ?>
    </div>
<table>
    <thead>
        <tr>
            <th>Fullname</th>
            <th>Matricule</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($r = $rows->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($r['fullname']) ?></td>
            <td><?= htmlspecialchars($r['matricule']) ?></td>
            <td style="font-weight:600; color:<?= $r['status']=='present'?'#2ecc71':'#e74c3c' ?>;">
                <?= ucfirst($r['status']) ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

<div style="text-align:center;margin-top:25px;">
    <a href="index.php"
       style="
           text-decoration:none;
           background: linear-gradient(135deg, #a7c8ff, #7baeff);
           padding: 12px 20px;
           color:white;
           border-radius:10px;
           font-size:15px;
           box-shadow: 0 4px 10px rgba(123,174,255,0.35);
           transition:0.2s;
        "
        onmouseover="this.style.transform='translateY(-2px)'"
        onmouseout="this.style.transform='none'">
        ⬅ Back to Home
    </a>
</div>

</body>
</html>
