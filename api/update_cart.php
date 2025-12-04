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

if (!isset($data['session_id']) || !isset($data['cart_item_id']) || !isset($data['quantity'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
    exit();
}

$session_id = $conn->real_escape_string($data['session_id']);
$cart_item_id = intval($data['cart_item_id']);
$quantity = intval($data['quantity']);

// Update quantity
$sql = "UPDATE cart_items SET quantity = $quantity WHERE id = $cart_item_id AND session_id = '$session_id'";

if ($conn->query($sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Cart updated successfully'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error updating cart: ' . $conn->error
    ]);
}

$conn->close();
?>
