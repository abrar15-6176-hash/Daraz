<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

if (!$auth->isLoggedIn()) {
    echo json_encode(['status' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;
    
    if ($product_id <= 0 || $quantity <= 0) {
        echo json_encode(['status' => false, 'message' => 'Invalid product or quantity']);
        exit;
    }
    
    // Check if product exists
    $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows == 0) {
        echo json_encode(['status' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Check if product already in cart
    $stmt = $conn->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $existing = $stmt->get_result();
    
    if ($existing->num_rows > 0) {
        // Update quantity
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("iii", $quantity, $user_id, $product_id);
    } else {
        // Add new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $product_id, $quantity);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'message' => 'Product added to cart']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Error adding to cart']);
    }
} else {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
}
?>
