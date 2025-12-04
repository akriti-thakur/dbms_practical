<?php
// CORS headers for cross-origin requests
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Database configuration
$servername = "localhost";
$username = "root";        // Default phpMyAdmin username
$password = "";            // Default phpMyAdmin password (usually empty)
$dbname = "restaurant_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]);
    exit();
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Get menu items from database
$sql = "SELECT id, name, description, price FROM menu_items ORDER BY id ASC";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Query failed: ' . $conn->error
    ]);
    exit();
}

$menu_items = [];
while ($row = $result->fetch_assoc()) {
    $menu_items[] = $row;
}

$conn->close();

// Return JSON response
echo json_encode([
    'success' => true,
    'menu' => $menu_items
]);
?>
