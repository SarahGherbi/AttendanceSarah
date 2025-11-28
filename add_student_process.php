<?php
require_once "db_connect.php";
$conn = db_connect();

$fullname  = trim($_POST['fullname']);
$matricule = trim($_POST['matricule']);
$group_id  = trim($_POST['group_id']);

if ($fullname == "" || $matricule == "") {
    die("<h2 style='color:red;text-align:center;'>Please fill in all required fields.</h2>");
}

// CHECK for existing matricule
$stmt = $conn->prepare("SELECT id FROM students WHERE matricule = ?");
$stmt->bind_param("s", $matricule);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "
        <div style='
            max-width:500px;
            margin:50px auto;
            padding:20px;
            background:#ffe5e5;
            border-radius:10px;
            text-align:center;
            border:1px solid #ff7b7b;
            font-family: Arial;
        '>
            <h2 style='color:#cc0000;'>❌ Matricule Already Exists</h2>
            <p>The matricule <b>$matricule</b> is already used by another student.</p>
            <a href='add_student.php' style='
                display:inline-block;
                margin-top:15px;
                background:#007bff;
                padding:10px 20px;
                color:white;
                border-radius:6px;
                text-decoration:none;
            '>Back</a>
        </div>
    ";
    exit;
}
$stmt->close();

// INSERT student
$stmt = $conn->prepare("INSERT INTO students (fullname, matricule, group_id) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $fullname, $matricule, $group_id);

if ($stmt->execute()) {
    echo "
        <div style='
            max-width:500px;
            margin:50px auto;
            padding:20px;
            background:#e5ffe5;
            border-radius:10px;
            text-align:center;
            border:1px solid #7bff7b;
            font-family: Arial;
        '>
            <h2 style='color:#008000;'>✔ Student Added Successfully</h2>
            <a href='add_student.php' style='
                display:inline-block;
                margin-top:15px;
                background:#007bff;
                padding:10px 20px;
                color:white;
                border-radius:6px;
                text-decoration:none;
            '>Add Another</a>
        </div>
    ";
} else {
    echo "<h2 style='color:red;text-align:center;'>Error saving student.</h2>";
}

