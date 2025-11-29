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

// Allow the user to select one or more session numbers (1..6) to view
$selected = isset($_GET['session_nums']) ? $_GET['session_nums'] : null;
if ($selected === null) {
    // default to session 1
    $selected = [1];
} elseif (!is_array($selected)) {
    // normalize single value to array
    $selected = [(int)$selected];
}

// sanitize and keep only 1..6
$sessions = [];
foreach ($selected as $s) {
    $n = intval($s);
    if ($n >= 1 && $n <= 6) $sessions[] = $n;
}
if (count($sessions) === 0) $sessions = [1];

// Fetch all students
$studentsRes = $conn->query("SELECT id, fullname, matricule FROM students ORDER BY fullname");
$students = [];
while ($r = $studentsRes->fetch_assoc()) {
    $students[$r['id']] = $r;
}

// Fetch attendance records for selected session numbers
$placeholders = implode(',', array_fill(0, count($sessions), '?'));
$types = str_repeat('i', count($sessions));
$sql = "SELECT student_id, session_id, status FROM attendance_records WHERE session_id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$sessions);
$stmt->execute();
$res = $stmt->get_result();
$records = [];
while ($row = $res->fetch_assoc()) {
    $records[$row['student_id']][$row['session_id']] = $row['status'];
}
$stmt->close();

// We'll render a table with one column per selected session, plus summary columns
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>View Attendance</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sessions-container">
    <div class="session-card">
        <h1 style="text-align:center">Attendance — Session <?= htmlspecialchars($session_id) ?></h1>

        <form method="GET" action="view_attendance.php" style="margin-bottom:18px; text-align:center;">
            <input type="hidden" name="session_id" value="<?= htmlspecialchars($session_id) ?>">
            <div style="margin-bottom:8px;">Select sessions to view (choose one or more):</div>
            <?php foreach (range(1,6) as $s): ?>
                <label style="margin-right:8px;">
                    <input type="checkbox" name="session_nums[]" value="<?= $s ?>" <?= in_array($s, $sessions) ? 'checked' : '' ?>> S<?= $s ?>
                </label>
            <?php endforeach; ?>
            <div style="margin-top:10px;"><button type="submit">Show</button></div>
        </form>

        <?php
        // Render table header
        $totalStudents = count($students);
        $selectedSessions = $sessions; // array of ints
        ?>

        <div style="overflow:auto;">
        <table class="sessions-table" style="width:100%;">
            <thead>
                <tr>
                    <th>Fullname</th>
                    <th>Matricule</th>
                    <?php foreach ($selectedSessions as $sn): ?>
                        <th style="text-align:center;">S<?= $sn ?></th>
                    <?php endforeach; ?>
                    <th style="text-align:center;">Absences</th>
                    <th style="text-align:center;">Presents</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $totalAbsences = 0;
            $totalPresents = 0;
            foreach ($students as $sid => $stu):
                $abs = 0; $pres = 0;
            ?>
                <tr>
                    <td><?= htmlspecialchars($stu['fullname']) ?></td>
                    <td><?= htmlspecialchars($stu['matricule']) ?></td>
                    <?php foreach ($selectedSessions as $sn):
                        $st = isset($records[$sid][$sn]) ? $records[$sid][$sn] : 'absent';
                        $isPresent = ($st === 'present');
                        if ($isPresent) { $pres++; } else { $abs++; }
                    ?>
                        <td style="text-align:center; font-weight:600; color:<?= $isPresent ? '#2ecc71' : '#e74c3c' ?>;">
                            <?= $isPresent ? 'Present' : 'Absent' ?>
                        </td>
                    <?php endforeach; ?>
                    <td style="text-align:center;"><strong><?= $abs ?></strong></td>
                    <td style="text-align:center;"><strong><?= $pres ?></strong></td>
                </tr>
            <?php
                $totalAbsences += $abs;
                $totalPresents += $pres;
            endforeach;
            ?>
            </tbody>
        </table>
        </div>

        <div style="margin-top:12px; font-weight:600;">
            Total students: <?= $totalStudents ?> &nbsp; | &nbsp; Total absences (sum across selected sessions): <?= $totalAbsences ?> &nbsp; | &nbsp; Total presents (sum): <?= $totalPresents ?>
        </div>

        <div style="text-align:center;margin-top:18px;">
            <a class="add-btn" href="index.php">⬅ Back to Home</a>
        </div>
    </div>
    
</div>

</body>
</html>
