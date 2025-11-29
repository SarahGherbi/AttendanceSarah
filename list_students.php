<?php
require_once 'db_connect.php';
$conn = db_connect();

$res = $conn->query("SELECT id, first_name, last_name, email, group_id, matricule FROM students ORDER BY last_name, first_name");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Students</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .students-table { width:100%; border-collapse:collapse; }
        .students-table th, .students-table td { padding:10px 12px; border-bottom:1px solid #eef6ff; }
        .students-table th { background:#f8fbff; font-weight:600; }
    </style>
</head>
<body>

<div class="sessions-container">
    <div class="session-card">
        <h1 style="text-align:center">Students</h1>
        <div style="text-align:center; margin-bottom:12px;"><a class="add-btn" href="add_student.php">+ Add Student</a></div>

        <div style="overflow:auto;">
        <table class="students-table">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Group</th><th>Matricule</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php while($r = $res->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['group_id']) ?></td>
                <td><?= htmlspecialchars($r['matricule']) ?></td>
                <td>
                    <a href="update_student.php?id=<?= urlencode($r['id']) ?>">Edit</a> |
                    <a href="delete_student.php?id=<?= urlencode($r['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>

        <div style="text-align:center;margin-top:18px;"><a class="add-btn" href="index.php">⬅ Back</a></div>
    </div>
</div>

</body>
</html>
