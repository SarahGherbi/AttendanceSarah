<?php
require_once 'db_connect.php';
$conn = db_connect();

// Client should pass active=1 and session_num to load rows; otherwise return nothing
// client may pass active=1 to indicate an active session, but always render
$activeFlag = isset($_GET['active']) && $_GET['active'] == '1';
$session_num = isset($_GET['session_num']) ? intval($_GET['session_num']) : 0;
// Note: we intentionally render the student list regardless of active flag so
// the table always shows the same students. The caller (index.php / JS)
// can hide the entire wrapper when no session is active.

// Fetch all students
$students = $conn->query("SELECT * FROM students ORDER BY fullname");
if (!$students) {
    // If query failed, avoid fatal error and render nothing
    // (caller should check and show a friendly message)
    exit;
}

// Preload attendance records for sessions 1..6 (so each column displays correct values)
// Preload attendance records for sessions 1..6 (so each column displays correct values)
$recordsQ = $conn->query("SELECT student_id, session_id, status, participation FROM attendance_records WHERE session_id BETWEEN 1 AND 6");
$byStudent = [];
if ($recordsQ) {
    while ($r = $recordsQ->fetch_assoc()) {
        $sid = $r['student_id'];
        $sess = intval($r['session_id']);
        $byStudent[$sid][$sess] = $r;
    }
}

while ($s = $students->fetch_assoc()) {
    $sid = $s['id'];
    // Build arrays for 6 sessions
    $att = array_fill(1, 6, "");
    $part = array_fill(1, 6, "");

    if (isset($byStudent[$sid])) {
        foreach ($byStudent[$sid] as $sn => $row) {
            if ($sn >= 1 && $sn <= 6) {
                if ($row['status'] === 'present') $att[$sn] = '✓';
                if (intval($row['participation']) === 1) $part[$sn] = '✓';
            }
        }
    }
    ?>
    <tr data-id="<?= $sid ?>">
        <td><?= htmlspecialchars($s['fullname']) ?></td>
        <td><?= htmlspecialchars($s['matricule']) ?></td>

        <?php for ($i = 1; $i <= 6; $i++): ?>
            <td class="session" data-session="<?= $i ?>"><?= $att[$i] ?></td>
        <?php endfor; ?>

        <?php for ($i = 1; $i <= 6; $i++): ?>
            <td class="participation" data-part="<?= $i ?>"><?= $part[$i] ?></td>
        <?php endfor; ?>

        <td class="abs"></td>
        <td class="par"></td>
        <td class="msg"></td>
    </tr>
    <?php
}
?>
