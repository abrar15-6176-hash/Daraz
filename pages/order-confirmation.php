<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? 0;

// Fetch order
$query = "SELECT o.id, o.total_amount, o.status, o.delivery_address, o.payment_method, o.created_at FROM orders o WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('Location: orders.php');
    exit;
}

$order = $result->fetch_assoc();

// Fetch order items
$query = "SELECT oi.product_id, oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order_items = [];
while ($row = $result->fetch_assoc()) {
    $order_items[] = $row;
}

$page_title = 'Order Confirmation';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Daraz Bangladesh</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
            padding: 15px 0;
        }
        
        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .logo {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        }
        
        .nav-items a {
            color: white;
            text-decoration: none;
            margin-left: 30px;
        }
        
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .confirmation-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .confirmation-header {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        
        .confirmation-header i {
            font-size: 60px;
            margin-bottom: 10px;
        }
        
        .confirmation-header h1 {
            margin: 10px 0 5px 0;
            font-size: 32px;
        }
        
        .confirmation-header p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
        }
        
        .confirmation-body {
            padding: 40px;
        }
        
        .order-number {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .order-number h3 {
            margin-top: 0;
            color: #333;
        }
        
        .order-number .number {
            font-size: 28px;
            font-weight: bold;
            color: #ff6b35;
        }
        
        .order-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .detail-section h4 {
            color: #333;
            margin-bottom: 12px;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 8px;
        }
        
        .detail-section p {
            margin: 8px 0;
            color: #666;
            font-size: 14px;
        }
        
        .items-list {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .items-list h4 {
            margin-top: 0;
            color: #333;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .item:last-child {
            border-bottom: none;
        }
        
        .total {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-weight: bold;
            font-size: 18px;
            color: #ff6b35;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
            color: white;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo"><i class="fas fa-shopping-bag"></i> Daraz</a>
        <div class="nav-items">
            <a href="index.php">Back to Home</a>
            <a href="orders.php">View All Orders</a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="confirmation-card">
        <div class="confirmation-header">
            <i class="fas fa-check-circle"></i>
            <h1>Order Confirmed!</h1>
            <p>Thank you for your purchase</p>
        </div>
        
        <div class="confirmation-body">
            <div class="order-number">
                <h3>Order Number</h3>
                <div class="number">#<?php echo $order['id']; ?></div>
                <p>Placed on <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
            </div>
            
            <div class="order-details">
                <div class="detail-section">
                    <h4><i class="fas fa-map-marker-alt"></i> Delivery Address</h4>
                    <p><?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?></p>
                </div>
                
                <div class="detail-section">
                    <h4><i class="fas fa-credit-card"></i> Payment Method</h4>
                    <p><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
                </div>
            </div>
            
            <div class="items-list">
                <h4><i class="fas fa-box"></i> Order Items</h4>
                <?php foreach ($order_items as $item): ?>
                    <div class="item">
                        <span><?php echo htmlspecialchars(substr($item['name'], 0, 40)); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span style="color: #ff6b35; font-weight: bold;">৳ <?php echo number_format($item['price'] * $item['quantity'], 0); ?></span>
                    </div>
                <?php endforeach; ?>
                
                <div class="total">
                    <span>Total Amount:</span>
                    <span>৳ <?php echo number_format($order['total_amount'], 0); ?></span>
                </div>
            </div>
            
            <div style="background: #e8f5e9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <p style="margin: 0; color: #2e7d32;">
                    <i class="fas fa-info-circle"></i> Your order will be delivered within 2-3 business days. You can track your order status in "My Orders" section.
                </p>
            </div>
            
            <div class="action-buttons">
                <a href="orders.php" class="btn btn-primary">View My Orders</a>
                <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
