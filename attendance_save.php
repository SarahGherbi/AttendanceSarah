<?php
require_once 'db_connect.php';
$conn = db_connect();

header('Content-Type: application/json; charset=utf-8');

// Accept form POSTs (from $.post) or JSON body
$raw = file_get_contents('php://input');
$data = $_POST;
if (empty($data) && $raw) {
    $json = json_decode($raw, true);
    if (is_array($json)) $data = $json;
}

$student_id    = isset($data['student_id']) ? intval($data['student_id']) : 0;
$session_id    = isset($data['session_id']) ? intval($data['session_id']) : 0;
$status        = isset($data['status']) ? $data['status'] : 'absent';
$participation = isset($data['participation']) ? intval($data['participation']) : 0;

if ($student_id <= 0 || $session_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid student_id or session_id']);
    exit;
}

// Ensure there is an active/open attendance session before allowing saves
$scheck = $conn->query("SELECT id FROM attendance_sessions WHERE status='open' ORDER BY id DESC LIMIT 1");
if (!$scheck || $scheck->num_rows === 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'No open attendance session. Start a session first.']);
    exit;
}

// check if record exists
$check = $conn->prepare(
    "SELECT id FROM attendance_records WHERE student_id=? AND session_id=?"
);
$check->bind_param("ii", $student_id, $session_id);
$ok = $check->execute();
if ($ok === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'DB check failed: ' . $conn->error]);
    exit;
}
$res = $check->get_result();

try {
    if ($res->num_rows > 0) {
        // update
        $update = $conn->prepare(
            "UPDATE attendance_records SET status=?, participation=? WHERE student_id=? AND session_id=?"
        );
        $update->bind_param("siii", $status, $participation, $student_id, $session_id);
        if (!$update->execute()) throw new Exception($update->error);
    } else {
        // insert
        $insert = $conn->prepare(
            "INSERT INTO attendance_records (session_id, student_id, status, participation) VALUES (?, ?, ?, ?)"
        );
        $insert->bind_param("iisi", $session_id, $student_id, $status, $participation);
        if (!$insert->execute()) throw new Exception($insert->error);
    }

    echo json_encode(['status' => 'ok']);
} catch (Exception $ex) {
    http_response_code(500);
    error_log('attendance_save error: ' . $ex->getMessage());
    echo json_encode(['status' => 'error', 'message' => $ex->getMessage()]);
}

