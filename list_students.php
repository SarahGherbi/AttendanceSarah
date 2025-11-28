<?php
require_once 'db_connect.php';
$conn = db_connect();

$res = $conn->query("SELECT id, first_name, last_name, email, group_id, matricule FROM students ORDER BY last_name, first_name");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Students</title></head>
<body>
<h2>Students</h2>
<p><a href="add_student.php">+ Add Student</a></p>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Group</th><th>Matricule</th><th>Actions</th></tr>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
    <td><?= htmlspecialchars($r['email']) ?></td>
    <td><?= htmlspecialchars($r['group_id']) ?></td>
    <td><?= htmlspecialchars($r['matricule']) ?></td>
    <td>
        <a href="update_student.php?id=<?= $r['id'] ?>">Edit</a> |
        <a href="delete_student.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<p><a href="index.php">Back to Dashboard</a></p>
</body>
</html>
