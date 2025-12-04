<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Fetch all sessions (for dashboard viewing only)

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB connection failed', 'sessions' => []]);
    exit();
}
$conn->set_charset('utf8');

// Get all sessions ordered by expiry time (oldest first)
$sql = "SELECT id, session_id, user_id, login_time, expiry_time, is_active FROM sessions ORDER BY expiry_time ASC LIMIT 50";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Query failed', 'sessions' => []]);
    exit();
}

$sessions = [];
while ($row = $result->fetch_assoc()) {
    $sessions[] = $row;
}

echo json_encode(['success' => true, 'sessions' => $sessions]);

$conn->close();
?>
