<?php
require_once 'db_connect.php';
$conn = db_connect();

$course_id  = intval($_POST['course_id']);
$group_id   = $_POST['group_id'];
$opened_by  = intval($_POST['opened_by']);

$q = $conn->prepare("
    INSERT INTO attendance_sessions (course_id, group_id, opened_by, status, date)
    VALUES (?, ?, ?, 'open', NOW())
");
$q->bind_param("isi", $course_id, $group_id, $opened_by);
$q->execute();

$session_id = $conn->insert_id;

// Back to home
header("Location: index.php");
exit;
