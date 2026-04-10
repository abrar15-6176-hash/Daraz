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
    
    if ($cart_id <= 0) {
        echo json_encode(['status' => false, 'message' => 'Invalid cart item']);
        exit;
    }
    
    // Verify and delete
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'message' => 'Item removed from cart']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Error removing item']);
    }
} else {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
}
?>
