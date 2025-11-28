<?php
require_once "db_connect.php";
$conn = db_connect();

$result = $conn->query("SELECT * FROM attendance_sessions ORDER BY id DESC");
?>

<h2>All Attendance Sessions</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Course</th>
    <th>Group</th>
    <th>Date</th>
    <th>Opened By</th>
    <th>Status</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['course_id']; ?></td>
    <td><?= $row['group_id']; ?></td>
    <td><?= $row['date']; ?></td>
    <td><?= $row['opened_by']; ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php endwhile; ?>

</table>
