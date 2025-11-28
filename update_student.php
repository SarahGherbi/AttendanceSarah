<?php
require_once 'db_connect.php';
$conn = db_connect();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Invalid ID.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $birthdate  = trim($_POST['birthdate'] ?? null);
    $group_id   = trim($_POST['group_id'] ?? null);
    $matricule  = trim($_POST['matricule'] ?? null);

    $stmt = $conn->prepare("UPDATE students SET first_name=?, last_name=?, email=?, phone=?, birthdate=?, group_id=?, matricule=? WHERE id=?");
    $stmt->bind_param("sssssssi", $first_name, $last_name, $email, $phone, $birthdate, $group_id, $matricule, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: list_students.php");
    exit;
}

// load
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();
$stmt->close();
if (!$student) die("Student not found.");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Student</title></head>
<body>
<h2>Edit Student</h2>
<form method="POST">
    First name: <input name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required><br><br>
    Last name: <input name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required><br><br>
    Email: <input name="email" type="email" value="<?= htmlspecialchars($student['email']) ?>"><br><br>
    Phone: <input name="phone" value="<?= htmlspecialchars($student['phone']) ?>"><br><br>
    Birthdate: <input name="birthdate" type="date" value="<?= htmlspecialchars($student['birthdate']) ?>"><br><br>
    Group ID: <input name="group_id" value="<?= htmlspecialchars($student['group_id'] ?? '') ?>"><br><br>
    Matricule: <input name="matricule" value="<?= htmlspecialchars($student['matricule'] ?? '') ?>"><br><br>

    <button type="submit">Save</button>
</form>
<p><a href="list_students.php">Back</a></p>
</body>
</html>
