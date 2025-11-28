<?php
require_once 'db_connect.php';
$conn = db_connect();

$student_id = $_POST['student_id'];
$session = $_POST['session'];
$value = $_POST['value']; // 0 or 1

// Example table: attendance_data
$q = $conn->prepare("REPLACE INTO attendance_data (student_id, session_number, present) VALUES (?, ?, ?)");
$q->bind_param("iii", $student_id, $session, $value);
$q->execute();

echo "OK";
