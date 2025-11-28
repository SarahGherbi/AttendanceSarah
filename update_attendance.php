<?php
include 'db_connect.php';

$student_id = $_POST['student_id'];
$session_id = $_POST['session_id'];
$participation = $_POST['participation'];

$sql = "UPDATE attendance_records
        SET participation = '$participation'
        WHERE student_id = '$student_id' AND session_id = '$session_id'";

if ($conn->query($sql)) {
    echo "OK";
} else {
    echo "ERROR: " . $conn->error;
}
?>
