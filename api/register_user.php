<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit();
}

$conn->set_charset("utf8");

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['name']) || !isset($data['phone'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
    exit();
}

$name = $conn->real_escape_string($data['name']);
$email = isset($data['email']) ? $conn->real_escape_string($data['email']) : '';
$phone = $conn->real_escape_string($data['phone']);
$address = isset($data['address']) ? $conn->real_escape_string($data['address']) : '';

// Insert user into database
$sql = "INSERT INTO users (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";

if ($conn->query($sql)) {
    $user_id = $conn->insert_id;
    
    // Automatically create a session
    $session_id = bin2hex(random_bytes(64)); // Generate random session ID
    $expiry_sql = "DATE_ADD(NOW(), INTERVAL 2 MINUTE)";
    $session_insert = "INSERT INTO sessions (session_id, user_id, expiry_time, is_active) VALUES ('$session_id', $user_id, $expiry_sql, 1)";
    
    if ($conn->query($session_insert)) {
        echo json_encode([
            'success' => true,
            'message' => 'User registered and session created',
            'user_id' => $user_id,
            'session_id' => $session_id
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'User registered but session creation failed',
            'user_id' => $user_id,
            'session_id' => null
        ]);
    }
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error registering user: ' . $conn->error
    ]);
}

$conn->close();
?>
