<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Check if a session is valid and active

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

$session_id = isset($_GET['session_id']) ? $conn->real_escape_string($_GET['session_id']) : '';

if (!$session_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No session_id provided']);
    exit();
}

$sql = "SELECT id, user_id, expiry_time, is_active, login_time FROM sessions WHERE session_id = '$session_id' AND is_active = 1 AND expiry_time > NOW() LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $session = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'is_valid' => true,
        'session' => $session
    ]);
} else {
    echo json_encode([
        'success' => true,
        'is_valid' => false,
        'message' => 'Session expired or not found'
    ]);
}

$conn->close();
?>
