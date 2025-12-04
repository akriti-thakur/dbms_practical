<?php
// This script deactivates expired sessions.
header('Content-Type: application/json');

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

// Option A: mark expired sessions as inactive
$sql = "UPDATE sessions SET is_active = 0 WHERE expiry_time <= NOW() AND is_active = 1";
$result = $conn->query($sql);



if ($result === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error running cleanup: ' . $conn->error]);
} else {
    echo json_encode(['success' => true, 'message' => 'Cleanup complete', 'affected_rows' => $conn->affected_rows]);
}

$conn->close();
?>