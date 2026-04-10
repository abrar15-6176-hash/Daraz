<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$page_title = 'My Orders';

// Fetch user orders
$query = "SELECT o.id, o.total_amount, o.status, o.payment_method, o.created_at FROM orders o WHERE o.user_id = ? ORDER BY o.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Daraz Bangladesh</title>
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
            font-size: 28px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        
        .nav-items {
            display: flex;
            gap: 20px;
            color: white;
        }
        
        .nav-items a {
            color: white;
            text-decoration: none;
        }
        
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .page-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
        }
        
        .orders-list {
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .order-card {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s;
        }
        
        .order-card:hover {
            background: #f9f9f9;
        }
        
        .order-card:last-child {
            border-bottom: none;
        }
        
        .order-info h4 {
            margin: 0 0 8px 0;
            color: #333;
        }
        
        .order-info p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        
        .order-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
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
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .order-actions {
            display: flex;
            gap: 10px;
        }
        
        .order-actions a {
            padding: 8px 15px;
            background: #ff6b35;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }
        
        .empty-orders {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-orders i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-orders p {
            color: #999;
            font-size: 18px;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo"><i class="fas fa-shopping-bag"></i> Daraz</a>
        <div class="nav-items">
            <a href="index.php">Home</a>
            <a href="cart.php">Cart</a>
            <a href="orders.php" style="color: #ffe0cc;">My Orders</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="page-title"><i class="fas fa-box"></i> My Orders</div>
    
    <?php if (empty($orders)): ?>
        <div class="orders-list">
            <div class="empty-orders">
                <i class="fas fa-inbox"></i>
                <p>You haven't placed any orders yet</p>
                <a href="index.php" style="display: inline-block; margin-top: 20px; padding: 10px 30px; background: #ff6b35; color: white; text-decoration: none; border-radius: 5px;">Start Shopping</a>
            </div>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-info">
                        <h4>Order #<?php echo $order['id']; ?></h4>
                        <p><i class="fas fa-calendar"></i> <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
                        <p><i class="fas fa-money-bill"></i> Amount: <strong>৳ <?php echo number_format($order['total_amount'], 0); ?></strong></p>
                        <p><i class="fas fa-credit-card"></i> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
                    </div>
                    <div style="display: flex; gap: 20px; align-items: center;">
                        <span class="order-status status-<?php echo strtolower($order['status']); ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="order-actions" style="margin: 0;">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
