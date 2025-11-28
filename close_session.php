<?php
require_once 'db_connect.php';
$conn = db_connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$session_id = isset($_POST['session_id']) ? (int)$_POST['session_id'] : 0;
if ($session_id <= 0) die("Invalid session id.");

$stmt = $conn->prepare("UPDATE attendance_sessions SET `STATUS`='closed' WHERE id=?");
$stmt->bind_param("i", $session_id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
