<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['id'] ?? 0;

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

$page_title = 'Order Details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Daraz Bangladesh</title>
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
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            padding: 0 20px;
            gap: 20px;
        }
        
        .logo {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        }
        
        .nav-items {
            margin-left: auto;
        }
        
        .nav-items a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .back-link {
            color: #ff6b35;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        
        .order-header {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-info h2 {
            margin: 0 0 10px 0;
            color: #333;
        }
        
        .order-info p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        
        .order-status {
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-shipped {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-delivered {
            background: #d4edda;
            color: #155724;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        
        .order-items {
            background: white;
            padding: 20px;
            border-radius: 5px;
        }
        
        .order-items h3 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 10px;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .item:last-child {
            border-bottom: none;
        }
        
        .summary {
            background: white;
            padding: 20px;
            border-radius: 5px;
            height: fit-content;
        }
        
        .summary h3 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 10px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: #666;
            font-size: 14px;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            margin-top: 10px;
            border-top: 2px solid #eee;
            font-weight: bold;
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
            
            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo"><i class="fas fa-shopping-bag"></i> Daraz</a>
        <div class="nav-items">
            <a href="orders.php">← Back to Orders</a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <a href="orders.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Orders</a>
    
    <div class="order-header">
        <div class="order-info">
            <h2>Order #<?php echo $order['id']; ?></h2>
            <p><i class="fas fa-calendar"></i> Placed on <?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></p>
            <p><i class="fas fa-credit-card"></i> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
        </div>
        <span class="order-status status-<?php echo strtolower($order['status']); ?>">
            <?php echo ucfirst($order['status']); ?>
        </span>
    </div>
    
    <div class="details-grid">
        <div class="order-items">
            <h3><i class="fas fa-box"></i> Order Items</h3>
            <?php foreach ($order_items as $item): ?>
                <div class="item">
                    <div>
                        <div style="color: #333; font-weight: 500;"><?php echo htmlspecialchars(substr($item['name'], 0, 50)); ?></div>
                        <div style="color: #999; font-size: 12px;">Quantity: <?php echo $item['quantity']; ?></div>
                    </div>
                    <div style="color: #ff6b35; font-weight: bold;">
                        ৳ <?php echo number_format($item['price'] * $item['quantity'], 0); ?>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 20px; padding: 20px; background: #f5f5f5; border-radius: 5px;">
                <h4 style="margin-top: 0; color: #333;">Delivery Address</h4>
                <p style="margin: 0; color: #666;">
                    <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?>
                </p>
            </div>
        </div>
        
        <div class="summary">
            <h3><i class="fas fa-receipt"></i> Price Summary</h3>
            <div class="summary-item">
                <span>Subtotal:</span>
                <span>৳ <?php echo number_format($order['total_amount'], 0); ?></span>
            </div>
            <div class="summary-item">
                <span>Shipping:</span>
                <span style="color: #2ecc71;">Free</span>
            </div>
            <div class="summary-item">
                <span>Discount:</span>
                <span>- ৳ 0</span>
            </div>
            <div class="summary-total">
                <span>Total Amount:</span>
                <span style="color: #ff6b35;">৳ <?php echo number_format($order['total_amount'], 0); ?></span>
            </div>
        </div>
    </div>
</div>

</body>
</html>
