<?php
require_once 'db_connect.php';
$conn = db_connect();

// Fetch current open session if needed
$sessionQ = $conn->query("SELECT id FROM attendance_sessions WHERE status='open' ORDER BY id DESC LIMIT 1");
$active = $sessionQ && $sessionQ->num_rows ? $sessionQ->fetch_assoc()['id'] : null;

// Fetch ALL STUDENTS — very important
$students = $conn->query("SELECT * FROM students ORDER BY fullname");

while ($s = $students->fetch_assoc()) {

    // Build arrays for 6 sessions
    $att = array_fill(1, 6, "");   // ✓ or empty
    $part = array_fill(1, 6, "");  // ✓ or empty

    // Fetch attendance for this student
    $sid = $s['id'];
    $q = $conn->query("
        SELECT session_id, status, participation 
        FROM attendance_records 
        WHERE student_id = $sid
    ");

    while ($row = $q->fetch_assoc()) {
        $sessionNum = intval($row['session_id']);

        if ($sessionNum >= 1 && $sessionNum <= 6) {
            if ($row['status'] == 'present') {
                $att[$sessionNum] = "✓";
            }
            if ($row['participation'] == 1) {
                $part[$sessionNum] = "✓";
            }
        }
    }
?>
<tr data-id="<?= $s['id'] ?>">
    <td><?= htmlspecialchars($s['fullname']) ?></td>
    <td><?= htmlspecialchars($s['matricule']) ?></td>

    <?php for ($i=1; $i<=6; $i++): ?>
        <td class="session" data-session="<?= $i ?>"><?= $att[$i] ?></td>
    <?php endfor; ?>

    <?php for ($i=1; $i<=6; $i++): ?>
        <td class="participation" data-part="<?= $i ?>"><?= $part[$i] ?></td>
    <?php endfor; ?>

    <td class="abs"></td>
    <td class="par"></td>
    <td class="msg"></td>
</tr>
<?php } ?>
