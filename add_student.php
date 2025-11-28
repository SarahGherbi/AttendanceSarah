<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Add New Student</h1>

<div style="text-align:center; margin-bottom:20px;">
    <a href="index.php">
        <button style="padding:10px 20px; border-radius:10px; background:#7baeff; color:white; border:none;">← Back</button>
    </a>
</div>

<form action="add_student_process.php" method="POST">

    <label>Fullname:</label>
    <input type="text" name="fullname" required placeholder="ex: Sarah Gherbi">

    <label>Matricule:</label>
    <input type="text" name="matricule" required placeholder="ex: 23154879">

    <label>Group ID:</label>
    <input type="text" name="group_id" required placeholder="ex: G1, L2, TP03">

    <button type="submit">Add Student</button>

</form>

</body>
</html>
