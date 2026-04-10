<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

// If not logged in, redirect to login
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Fetch products
$query = "SELECT p.id, p.name, p.price, p.category, p.image, p.rating, p.reviews, s.store_name FROM products p LEFT JOIN sellers s ON p.seller_id = s.id LIMIT 20";
$result = $conn->query($query);
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$page_title = 'Home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Daraz Bangladesh</title>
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
            position: sticky;
            top: 0;
            z-index: 1000;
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
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-box {
            flex: 1;
            margin: 0 30px;
            display: flex;
            gap: 10px;
        }
        
        .search-box input {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .search-box button {
            padding: 10px 20px;
            background: #004e89;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .search-box button:hover {
            background: #003a62;
        }
        
        .nav-items {
            display: flex;
            gap: 30px;
            align-items: center;
        }
        
        .nav-items a, .nav-items span {
            color: white;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }
        
        .nav-items a:hover {
            color: #ffe0cc;
        }
        
        .banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .banner h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }
        
        .banner p {
            font-size: 20px;
            margin-bottom: 20px;
        }
        
        .categories {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
            background: white;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .category-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 15px;
        }
        
        .category-item {
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-item:hover {
            border-color: #ff6b35;
            background: #fff5f0;
        }
        
        .category-item i {
            font-size: 28px;
            color: #ff6b35;
            margin-bottom: 10px;
        }
        
        .products-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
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
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: #ddd;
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
        
        .product-store {
            color: #999;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .add-to-cart-btn {
            width: 100%;
            padding: 10px;
            background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
        }
        
        .add-to-cart-btn:hover {
            transform: translateY(-2px);
        }
        
        footer {
            background: #222;
            color: white;
            padding: 40px 20px;
            margin-top: 50px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-box {
                margin: 0;
                width: 100%;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo">
            <i class="fas fa-shopping-bag"></i> Daraz
        </a>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search products in Daraz">
            <button onclick="search()"><i class="fas fa-search"></i></button>
        </div>
        
        <div class="nav-items">
            <a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
            <a href="orders.php"><i class="fas fa-box"></i> Orders</a>
            <a href="profile.php"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['fullname']); ?></a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</nav>

<!-- Banner -->
<div class="banner">
    <h1>Welcome to Daraz Bangladesh</h1>
    <p>Shop millions of products at your favorite prices</p>
</div>

<!-- Categories -->
<div class="categories">
    <h3 style="margin-bottom: 20px; color: #333;">Shop by Category</h3>
    <div class="category-list">
        <div class="category-item" onclick="filterByCategory('electronics')">
            <i class="fas fa-laptop"></i>
            <div>Electronics</div>
        </div>
        <div class="category-item" onclick="filterByCategory('fashion')">
            <i class="fas fa-shirt"></i>
            <div>Fashion</div>
        </div>
        <div class="category-item" onclick="filterByCategory('home')">
            <i class="fas fa-home"></i>
            <div>Home</div>
        </div>
        <div class="category-item" onclick="filterByCategory('beauty')">
            <i class="fas fa-heart"></i>
            <div>Beauty</div>
        </div>
        <div class="category-item" onclick="filterByCategory('sports')">
            <i class="fas fa-football"></i>
            <div>Sports</div>
        </div>
        <div class="category-item" onclick="filterByCategory('books')">
            <i class="fas fa-book"></i>
            <div>Books</div>
        </div>
    </div>
</div>

<!-- Products Section -->
<div class="products-section">
    <div class="section-title">Featured Products</div>
    
    <?php if (empty($products)): ?>
        <div style="text-align: center; padding: 50px; background: white; border-radius: 5px;">
            <i class="fas fa-inbox" style="font-size: 50px; color: #ddd; margin-bottom: 20px;"></i>
            <p style="color: #999; font-size: 16px;">No products available yet. Add products to start selling!</p>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card" onclick="viewProduct(<?php echo $product['id']; ?>)">
                    <div class="product-image">
                        <?php 
                        $icons = ['electronics' => '<i class="fas fa-laptop"></i>', 'fashion' => '<i class="fas fa-shirt"></i>', 'home' => '<i class="fas fa-home"></i>', 'beauty' => '<i class="fas fa-spa"></i>', 'sports' => '<i class="fas fa-football"></i>'];
                        echo isset($icons[$product['category']]) ? $icons[$product['category']] : '<i class="fas fa-box"></i>';
                        ?>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars(substr($product['name'], 0, 50)); ?></div>
                        <div class="product-price">৳ <?php echo number_format($product['price'], 0); ?></div>
                        <div class="product-rating">
                            <i class="fas fa-star" style="color: #ffc107;"></i>
                            <?php echo $product['rating'] ?? '0'; ?> (<?php echo $product['reviews'] ?? '0'; ?> reviews)
                        </div>
                        <div class="product-store"><?php echo htmlspecialchars($product['store_name'] ?? 'Daraz Store'); ?></div>
                        <button class="add-to-cart-btn" onclick="addToCart(<?php echo $product['id']; ?>, event)">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; 2024 Daraz.com.bd All Rights Reserved</p>
</footer>

<script>
    function search() {
        const searchTerm = document.getElementById('searchInput').value;
        if (searchTerm.trim()) {
            // Redirect to search results page
            // window.location.href = 'search.php?q=' + encodeURIComponent(searchTerm);
            alert('Search: ' + searchTerm);
        }
    }
    
    function filterByCategory(category) {
        alert('Filtering by: ' + category);
        // window.location.href = 'products.php?category=' + category;
    }
    
    function viewProduct(productId) {
        window.location.href = 'product-detail.php?id=' + productId;
    }
    
    function addToCart(productId, event) {
        event.stopPropagation();
        const quantity = 1;
        
        fetch('add-to-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + productId + '&quantity=' + quantity
        })
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                alert('Product added to cart!');
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
</script>

</body>
</html>
