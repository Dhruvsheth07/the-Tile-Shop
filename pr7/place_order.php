<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

start_secure_session();
require_auth();

// Always return JSON
header('Content-Type: application/json; charset=utf-8');

// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'User not logged in.']);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

// Get POST data
$order_data = $_POST['order_data'] ?? null;
if (!$order_data) {
    echo json_encode(['success' => false, 'error' => 'No order data provided.']);
    exit;
}

$order_items = json_decode($order_data, true);
if (!$order_items || !is_array($order_items)) {
    echo json_encode(['success' => false, 'error' => 'Invalid order data.']);
    exit;
}

// Calculate total
$total = 0;
foreach ($order_items as $item) {
    $price = floatval($item['price'] ?? 0);
    $quantity = intval($item['quantity'] ?? 0);
    $total += $price * $quantity;
}

$shipping = 200;
$tax = $total * 0.1;
$total_amount = $total + $shipping + $tax;

// Optional: payment info (demo only, not stored securely)
$card_name = trim($_POST['card_name'] ?? '');
$card_number = trim($_POST['card_number'] ?? '');
$expiry = trim($_POST['expiry'] ?? '');
$cvv = trim($_POST['cvv'] ?? '');

// Insert order into database
$stmt = $conn->prepare("INSERT INTO orders (user_id, order_data, total, created_at) VALUES (?, ?, ?, NOW())");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => $conn->error]);
    exit;
}

$order_json = json_encode($order_items);
$stmt->bind_param("isd", $user_id, $order_json, $total_amount);

if ($stmt->execute()) {
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Clear cart session
    $_SESSION['cart'] = [];

    echo json_encode(['success' => true, 'order_id' => $order_id]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$conn->close();
exit;
