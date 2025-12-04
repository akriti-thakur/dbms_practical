<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Creates a session row for a logged-in user. Does NOT modify site automatically.
// Expected JSON POST: { session_id, user_id }

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit();
}
$conn->set_charset('utf8');

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['session_id']) || !isset($data['user_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing session_id or user_id']);
    exit();
}

$session_id = $conn->real_escape_string($data['session_id']);
$user_id = intval($data['user_id']);

// expiry 2 minutes from now
$expiry_sql = "DATE_ADD(NOW(), INTERVAL 2 MINUTE)";

$sql = "INSERT INTO sessions (session_id, user_id, expiry_time, is_active) VALUES ('$session_id', $user_id, $expiry_sql, 1)";

if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Session created']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error creating session: ' . $conn->error]);
}

$conn->close();
?>