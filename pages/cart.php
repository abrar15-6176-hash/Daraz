<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

// If not logged in, redirect to login
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_items = [];
$total_price = 0;

// Fetch cart items
$query = "SELECT c.id as cart_id, c.quantity, p.id, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}

$page_title = 'Shopping Cart';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Daraz Bangladesh</title>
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
            sticky: top;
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
        }
        
        .nav-items a {
            color: white;
            text-decoration: none;
            font-weight: 500;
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
        
        .cart-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        .cart-items {
            background: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .cart-item {
            display: flex;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 100px;
            height: 100px;
            background: #f0f0f0;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #ddd;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        
        .item-price {
            color: #ff6b35;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 16px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
        }
        
        .quantity-control button {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 3px;
        }
        
        .quantity-control input {
            width: 40px;
            text-align: center;
            border: 1px solid #ddd;
            padding: 5px;
        }
        
        .remove-btn {
            color: #ff6b35;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .cart-summary {
            background: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: fit-content;
            sticky: top;
        }
        
        .summary-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #666;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #eee;
            font-weight: bold;
            font-size: 18px;
        }
        
        .checkout-btn {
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
        
        .checkout-btn:hover {
            transform: translateY(-2px);
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 5px;
        }
        
        .empty-cart i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-cart p {
            color: #999;
            font-size: 18px;
        }
        
        .continue-shopping {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 30px;
            background: #ff6b35;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
            
            .cart-item {
                flex-direction: column;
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
            <a href="index.php">Home</a>
            <a href="cart.php" style="color: #ffe0cc;">Cart</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container">
    <div class="page-title"><i class="fas fa-shopping-cart"></i> Shopping Cart</div>
    
    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-inbox"></i>
            <p>Your cart is empty</p>
            <a href="index.php" class="continue-shopping">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-content">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="item-image"><i class="fas fa-box"></i></div>
                        <div class="item-details">
                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="item-price">৳ <?php echo number_format($item['price'], 0); ?></div>
                            <div class="quantity-control">
                                <button onclick="updateQuantity(this, -1)">-</button>
                                <input type="number" value="<?php echo $item['quantity']; ?>" min="1" onchange="updateCartQuantity(<?php echo $item['cart_id']; ?>, this.value)">
                                <button onclick="updateQuantity(this, 1)">+</button>
                            </div>
                            <div style="margin-top: 10px;">
                                <a href="#" class="remove-btn" onclick="removeFromCart(<?php echo $item['cart_id']; ?>)">Remove</a>
                            </div>
                        </div>
                        <div style="font-weight: bold; color: #333; white-space: nowrap;">
                            ৳ <?php echo number_format($item['price'] * $item['quantity'], 0); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <div class="summary-title">Price Details</div>
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span>৳ <?php echo number_format($total_price, 0); ?></span>
                </div>
                <div class="summary-item">
                    <span>Shipping:</span>
                    <span style="color: #3c3;">Free</span>
                </div>
                <div class="summary-item">
                    <span>Discount:</span>
                    <span style="color: #3c3;">-৳ 0</span>
                </div>
                <div class="summary-total">
                    <span>Total:</span>
                    <span style="color: #ff6b35;">৳ <?php echo number_format($total_price, 0); ?></span>
                </div>
                <button class="checkout-btn" onclick="checkout()">PROCEED TO CHECKOUT</button>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function updateQuantity(button, change) {
        const input = button.parentElement.querySelector('input');
        let value = parseInt(input.value) + change;
        if (value < 1) value = 1;
        input.value = value;
    }
    
    function updateCartQuantity(cartId, quantity) {
        fetch('update-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'cart_id=' + cartId + '&quantity=' + quantity
        })
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
    
    function removeFromCart(cartId) {
        if (confirm('Remove this item from cart?')) {
            fetch('remove-from-cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'cart_id=' + cartId
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
    }
    
    function checkout() {
        window.location.href = 'checkout.php';
    }
</script>

</body>
</html>
