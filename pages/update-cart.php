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
    $cart_id = $_POST['cart_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;
    
    if ($cart_id <= 0 || $quantity <= 0) {
        echo json_encode(['status' => false, 'message' => 'Invalid cart item or quantity']);
        exit;
    }
    
    // Verify cart item belongs to user
    $stmt = $conn->prepare("SELECT id FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows == 0) {
        echo json_encode(['status' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    // Update quantity
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'message' => 'Cart updated']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Error updating cart']);
    }
} else {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
}
?>
