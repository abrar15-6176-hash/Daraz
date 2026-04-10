<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

// If not logged in, redirect to login
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];

// Fetch cart items for checkout
$query = "SELECT c.id as cart_id, c.quantity, p.id, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}

$page_title = 'Checkout';

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    $delivery_address = $_POST['delivery_address'] ?? '';
    
    if (empty($cart_items)) {
        $error = "Your cart is empty!";
    } elseif (empty($payment_method) || empty($delivery_address)) {
        $error = "Please fill in all fields!";
    } else {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Create order
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, delivery_address, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
            $stmt->bind_param("idss", $user_id, $total_price, $payment_method, $delivery_address);
            $stmt->execute();
            $order_id = $conn->insert_id;
            
            // Add order items
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cart_items as $item) {
                $stmt->bind_param("iiii", $order_id, $item['id'], $item['quantity'], $item['price']);
                $stmt->execute();
            }
            
            // Clear cart
            $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            
            $conn->commit();
            
            // Redirect to order confirmation
            header('Location: order-confirmation.php?order_id=' . $order_id);
            exit;
            
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Error placing order: " . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Daraz Bangladesh</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .page-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
        }
        
        .checkout-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        .checkout-form {
            background: white;
            border-radius: 5px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .order-summary {
            background: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: fit-content;
        }
        
        .summary-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        
        .order-item-name {
            flex: 1;
        }
        
        .order-item-price {
            text-align: right;
            color: #ff6b35;
            font-weight: bold;
        }
        
        .order-total {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ff6b35;
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: bold;
        }
        
        .place-order-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: transform 0.2s;
        }
        
        .place-order-btn:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #c33;
            background: #fee;
            border: 1px solid #fcc;
        }
        
        @media (max-width: 768px) {
            .checkout-content {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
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
            <span><i class="fas fa-home"></i> Home</span>
            <span><i class="fas fa-truck"></i> Delivery</span>
            <span><i class="fas fa-credit-card"></i> Payment</span>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="page-title"><i class="fas fa-credit-card"></i> Checkout</div>
    
    <?php if (isset($error)): ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if (empty($cart_items)): ?>
        <div style="background: white; padding: 50px; text-align: center; border-radius: 5px;">
            <i class="fas fa-inbox" style="font-size: 50px; color: #ddd; margin-bottom: 20px;"></i>
            <p style="color: #999;">Your cart is empty. Please add items before checkout.</p>
            <a href="index.php" style="display: inline-block; margin-top: 20px; padding: 10px 30px; background: #ff6b35; color: white; text-decoration: none; border-radius: 5px;">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="checkout-content">
            <form method="POST" class="checkout-form">
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Delivery Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" value="<?php echo htmlspecialchars($fullname); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" value="<?php echo htmlspecialchars($phone); ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
                    <div class="form-group">
                        <label>Delivery Address *</label>
                        <textarea name="delivery_address" placeholder="Enter your complete delivery address including street, area, city" required></textarea>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                    <div class="form-group">
                        <label>Select Payment Method *</label>
                        <select name="payment_method" required>
                            <option value="">-- Select Payment Method --</option>
                            <option value="cash_on_delivery">Cash on Delivery</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="debit_card">Debit Card</option>
                            <option value="bkash">bKash</option>
                            <option value="nagad">Nagad</option>
                            <option value="rocket">Rocket</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="place-order-btn">
                    <i class="fas fa-check"></i> PLACE ORDER
                </button>
            </form>
            
            <div class="order-summary">
                <div class="summary-title">Order Summary</div>
                
                <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <div class="order-item-name">
                            <?php echo htmlspecialchars(substr($item['name'], 0, 30)); ?><br>
                            <small style="color: #999;">x<?php echo $item['quantity']; ?></small>
                        </div>
                        <div class="order-item-price">
                            ৳ <?php echo number_format($item['price'] * $item['quantity'], 0); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="order-total">
                    <span>Total Amount:</span>
                    <span style="color: #ff6b35;">৳ <?php echo number_format($total_price, 0); ?></span>
                </div>
                
                <div style="margin-top: 15px; padding: 15px; background: #f0f0f0; border-radius: 5px; font-size: 12px; color: #666;">
                    <p><i class="fas fa-info-circle"></i> Free delivery on all orders</p>
                    <p style="margin-top: 10px;">Estimated delivery in 2-3 business days</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
