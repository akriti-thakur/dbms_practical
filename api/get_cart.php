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

// Get session ID from query parameter
if (!isset($_GET['session_id'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Session ID required',
        'items' => []
    ]);
    exit();
}

$session_id = $conn->real_escape_string($_GET['session_id']);

// Get cart items with menu item details
$sql = "SELECT 
            ci.id,
            ci.menu_item_id,
            ci.quantity,
            ci.price_at_time,
            mi.name,
            mi.description
        FROM cart_items ci
        JOIN menu_items mi ON ci.menu_item_id = mi.id
        WHERE ci.session_id = '$session_id'
        ORDER BY ci.created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Query failed: ' . $conn->error,
        'items' => []
    ]);
    exit();
}

$cart_items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $row_total = floatval($row['price_at_time']) * intval($row['quantity']);
    $total += $row_total;
    $cart_items[] = array_merge($row, ['row_total' => $row_total]);
}

$conn->close();

echo json_encode([
    'success' => true,
    'items' => $cart_items,
    'total' => round($total, 2)
]);
?>
