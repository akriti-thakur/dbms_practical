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

if (!isset($data['session_id']) || !isset($data['menu_item_id']) || !isset($data['quantity']) || !isset($data['price'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
    exit();
}

$session_id = $conn->real_escape_string($data['session_id']);
$menu_item_id = intval($data['menu_item_id']);
$quantity = intval($data['quantity']);
$price = floatval($data['price']);

// Check if item already exists in cart for this session
$check_sql = "SELECT id, quantity FROM cart_items WHERE session_id = '$session_id' AND menu_item_id = $menu_item_id";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    // Update quantity
    $row = $check_result->fetch_assoc();
    $new_quantity = $row['quantity'] + $quantity;
    $update_sql = "UPDATE cart_items SET quantity = $new_quantity WHERE id = " . $row['id'];
    if (!$conn->query($update_sql)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error updating cart: ' . $conn->error
        ]);
        exit();
    }
} else {
    // Insert new item
    $insert_sql = "INSERT INTO cart_items (session_id, menu_item_id, quantity, price_at_time) 
                   VALUES ('$session_id', $menu_item_id, $quantity, $price)";
    if (!$conn->query($insert_sql)) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error adding to cart: ' . $conn->error
        ]);
        exit();
    }
}

$conn->close();

echo json_encode([
    'success' => true,
    'message' => 'Item added to cart successfully'
]);
?>
