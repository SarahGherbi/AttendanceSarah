<?php
require_once 'db_connect.php';
$conn = db_connect();

$student_id = $_POST['student_id'];
$part = $_POST['part'];
$value = $_POST['value'];

$q = $conn->prepare("REPLACE INTO participation (student_id, part_number, value) VALUES (?, ?, ?)");
$q->bind_param("iii", $student_id, $part, $value);
$q->execute();

echo "OK";
