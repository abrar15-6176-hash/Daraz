<?php
// Home page for unauthenticated users with products
require_once(__DIR__ . '/../config/database.php');

// Fetch products
$products = [];
$query = "SELECT id, name, description, price, rating, reviews FROM products LIMIT 12";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daraz Bangladesh - Online Shopping</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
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
        
        .auth-links {
            display: flex;
            gap: 15px;
        }
        
        .auth-links a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .login-btn {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
        }
        
        .login-btn:hover {
            background: white;
            color: #ff6b35;
        }
        
        .signup-btn {
            background: white;
            color: #ff6b35;
            font-weight: bold;
            border: 2px solid white;
        }
        
        .signup-btn:hover {
            background: #ffe0cc;
            transform: translateY(-2px);
        }
        
        .banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 20px;
            text-align: center;
        }
        
        .banner h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .banner p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 15px 40px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: white;
            color: #667eea;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-secondary {
            background: #ff6b35;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #ff4500;
            transform: translateY(-2px);
        }
        
        .features {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .feature {
            background: white;
            padding: 30px;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .feature i {
            font-size: 40px;
            color: #ff6b35;
            margin-bottom: 15px;
        }
        
        .feature h3 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .feature p {
            color: #666;
            font-size: 14px;
        }
        
        .products-section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }
        
        .section-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .product-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transform: translateY(-5px);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: white;
            overflow: hidden;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
            height: 40px;
            overflow: hidden;
        }
        
        .product-price {
            font-size: 18px;
            color: #ff6b35;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .product-rating {
            color: #999;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .product-rating .stars {
            color: #ffc107;
        }
        
        .view-all-btn {
            display: block;
            text-align: center;
            margin-top: 40px;
            padding: 15px 40px;
            background: #ff6b35;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        
        .view-all-btn:hover {
            background: #ff4500;
        }
        
        .categories {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }
        
        .categories h2 {
            font-size: 28px;
            margin-bottom: 30px;
            color: #333;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
        }
        
        .category-card {
            background: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .category-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transform: translateY(-5px);
        }
        
        .category-card i {
            font-size: 40px;
            color: #ff6b35;
            margin-bottom: 10px;
        }
        
        footer {
            background: #222;
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-top: 60px;
        }
        
        @media (max-width: 768px) {
            .navbar-container {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .auth-links {
                width: 100%;
                gap: 10px;
            }
            
            .auth-links a {
                flex: 1;
                justify-content: center;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="navbar-container">
        <a href="home.php" class="logo"><i class="fas fa-shopping-bag"></i> Daraz</a>
        <div class="auth-links">
            <a href="login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="register.php" class="signup-btn"><i class="fas fa-user-plus"></i> Sign Up</a>
        </div>
    </div>
</nav>

<!-- Banner -->
<div class="banner">
    <h1>Welcome to Daraz Bangladesh</h1>
    <p>Shop Millions of Products at Great Prices</p>
    <div class="cta-buttons">
        <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login Now</a>
        <a href="register.php" class="btn btn-secondary"><i class="fas fa-user-plus"></i> Create Account</a>
    </div>
</div>

<!-- Features -->
<div class="features">
    <div class="feature">
        <i class="fas fa-truck"></i>
        <h3>Fast Delivery</h3>
        <p>Get your products delivered within 2-3 business days to your doorstep</p>
    </div>
    <div class="feature">
        <i class="fas fa-lock"></i>
        <h3>Secure Payment</h3>
        <p>Your payment information is safe and secure with us</p>
    </div>
    <div class="feature">
        <i class="fas fa-undo"></i>
        <h3>Easy Returns</h3>
        <p>30-day hassle-free return policy on most products</p>
    </div>
    <div class="feature">
        <i class="fas fa-headset"></i>
        <h3>24/7 Support</h3>
        <p>Our customer support team is always ready to help</p>
    </div>
</div>

<!-- Featured Products Section -->
<div class="products-section">
    <div class="section-title"><i class="fas fa-star"></i> Featured Products</div>
    <?php if (!empty($products)): ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card" onclick="goToLogin()">
                    <div class="product-image">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars(substr($product['name'], 0, 50)); ?></div>
                        <div class="product-price">৳ <?php echo number_format($product['price'], 0); ?></div>
                        <div class="product-rating">
                            <span class="stars">
                                <i class="fas fa-star"></i>
                            </span>
                            <?php echo $product['rating'] ?? '0'; ?> (<?php echo $product['reviews'] ?? '0'; ?> reviews)
                        </div>
                        <small style="color: #999;">Click to login and view details</small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="register.php" class="view-all-btn"><i class="fas fa-shopping-cart"></i> Sign Up & Start Shopping</a>
    <?php else: ?>
        <div style="text-align: center; padding: 50px; background: white; border-radius: 5px;">
            <p style="color: #999;">Products will appear here. Please set up the database first.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Categories -->
<div class="categories">
    <h2>Shop by Category</h2>
    <div class="category-grid">
        <div class="category-card" onclick="goToLogin()">
            <i class="fas fa-laptop"></i>
            <h4>Electronics</h4>
            <small style="color: #999;">Laptops, Phones, Gadgets</small>
        </div>
        <div class="category-card" onclick="goToLogin()">
            <i class="fas fa-shirt"></i>
            <h4>Fashion</h4>
            <small style="color: #999;">Clothing, Accessories</small>
        </div>
        <div class="category-card" onclick="goToLogin()">
            <i class="fas fa-home"></i>
            <h4>Home</h4>
            <small style="color: #999;">Furniture, Decor</small>
        </div>
        <div class="category-card" onclick="goToLogin()">
            <i class="fas fa-heart"></i>
            <h4>Beauty</h4>
            <small style="color: #999;">Cosmetics, Skincare</small>
        </div>
        <div class="category-card" onclick="goToLogin()">
            <i class="fas fa-football"></i>
            <h4>Sports</h4>
            <small style="color: #999;">Equipment, Gear</small>
        </div>
        <div class="category-card" onclick="goToLogin()">
            <i class="fas fa-book"></i>
            <h4>Books</h4>
            <small style="color: #999;">Novels, Education</small>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2024 Daraz.com.bd All Rights Reserved</p>
    <p style="margin-top: 15px; font-size: 12px; opacity: 0.7;">Protected by user agreements and policies</p>
</footer>

<script>
function goToLogin() {
    const message = "Please login or create an account to view product details and shop!";
    if (confirm(message + "\n\nClick OK to go to login page.")) {
        window.location.href = 'login.php';
    }
}
</script>

</body>
</html>
