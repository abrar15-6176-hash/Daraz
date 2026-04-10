<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$product_id = $_GET['id'] ?? 0;

// Fetch product details
$query = "SELECT p.*, s.store_name FROM products p LEFT JOIN sellers s ON p.seller_id = s.id WHERE p.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('Location: index.php');
    exit;
}

$product = $result->fetch_assoc();

// Fetch related products
$query = "SELECT id, name, price, rating, reviews FROM products WHERE category_id = ? AND id != ? LIMIT 4";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $product['category_id'], $product_id);
$stmt->execute();
$result = $stmt->get_result();
$related_products = [];
while ($row = $result->fetch_assoc()) {
    $related_products[] = $row;
}

$page_title = $product['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Daraz Bangladesh</title>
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
            gap: 20px;
        }
        
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }
        
        .nav-items {
            margin-left: auto;
            display: flex;
            gap: 20px;
            color: white;
        }
        
        .nav-items a {
            color: white;
            text-decoration: none;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .breadcrumb {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .breadcrumb a {
            color: #ff6b35;
            text-decoration: none;
        }
        
        .product-container {
            background: white;
            border-radius: 5px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 30px;
        }
        
        .product-image {
            width: 100%;
            height: 400px;
            background: #f0f0f0;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 120px;
            color: #ddd;
        }
        
        .product-details h1 {
            font-size: 28px;
            color: #333;
            margin: 0 0 15px 0;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .rating-stars {
            color: #ffc107;
        }
        
        .product-price-section {
            margin-bottom: 20px;
            padding: 20px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        
        .price {
            font-size: 32px;
            color: #ff6b35;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .price-original {
            font-size: 18px;
            color: #999;
            text-decoration: line-through;
        }
        
        .discount-badge {
            display: inline-block;
            background: #ff6b35;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            margin-left: 10px;
        }
        
        .stock-status {
            margin: 20px 0;
            font-weight: bold;
        }
        
        .stock-status.in-stock {
            color: #2ecc71;
        }
        
        .stock-status.out-of-stock {
            color: #e74c3c;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }
        
        .quantity-selector button {
            width: 40px;
            height: 40px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 3px;
        }
        
        .quantity-selector input {
            width: 60px;
            text-align: center;
            border: 1px solid #ddd;
            padding: 8px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .add-to-cart-btn,
        .buy-now-btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .add-to-cart-btn {
            background: linear-gradient(135deg, #ff6b35 0%, #ff4500 100%);
            color: white;
        }
        
        .add-to-cart-btn:hover {
            transform: translateY(-2px);
        }
        
        .buy-now-btn {
            background: white;
            color: #ff6b35;
            border: 2px solid #ff6b35;
        }
        
        .wishlist-btn {
            flex: 1;
            padding: 15px;
            background: white;
            color: #ff6b35;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .seller-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        .product-description {
            background: white;
            border-radius: 5px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .product-description h3 {
            color: #333;
            border-bottom: 2px solid #ff6b35;
            padding-bottom: 10px;
        }
        
        .product-description p {
            color: #666;
            line-height: 1.6;
        }
        
        .related-products {
            margin-top: 40px;
        }
        
        .related-products h3 {
            font-size: 24px;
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
        
        .product-image-card {
            width: 100%;
            height: 150px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #ddd;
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
            font-size: 16px;
            color: #ff6b35;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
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
            <a href="cart.php">Cart</a>
            <a href="orders.php">Orders</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<!-- Breadcrumb -->
<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a> / 
        <a href="#">Category</a> / 
        <?php echo htmlspecialchars(substr($product['name'], 0, 50)); ?>
    </div>
</div>

<!-- Product Container -->
<div class="container">
    <div class="product-container">
        <div class="product-image">
            <i class="fas fa-box"></i>
        </div>
        
        <div class="product-details">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <div class="product-rating">
                <span class="rating-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </span>
                <span><?php echo $product['rating'] ?? 0; ?> (<?php echo $product['reviews'] ?? 0; ?> reviews)</span>
            </div>
            
            <div class="product-price-section">
                <div class="price">
                    ৳ <?php echo number_format($product['price'], 0); ?>
                    <?php if ($product['discount_price']): ?>
                        <span class="discount-badge">
                            <?php echo round((($product['price'] - $product['discount_price']) / $product['price']) * 100); ?>% OFF
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($product['discount_price']): ?>
                    <div class="price-original">৳ <?php echo number_format($product['discount_price'], 0); ?></div>
                <?php endif; ?>
            </div>
            
            <div class="stock-status <?php echo $product['quantity'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                <?php echo $product['quantity'] > 0 ? '✓ In Stock (' . $product['quantity'] . ' available)' : '✗ Out of Stock'; ?>
            </div>
            
            <div class="quantity-selector">
                <label>Quantity:</label>
                <button onclick="decreaseQty()">-</button>
                <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>">
                <button onclick="increaseQty()">+</button>
            </div>
            
            <div class="action-buttons">
                <button class="add-to-cart-btn" onclick="addToCart(<?php echo $product['id']; ?>)" <?php echo $product['quantity'] <= 0 ? 'disabled' : ''; ?>>
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
                <button class="buy-now-btn" onclick="buyNow(<?php echo $product['id']; ?>)" <?php echo $product['quantity'] <= 0 ? 'disabled' : ''; ?>>
                    <i class="fas fa-bolt"></i> Buy Now
                </button>
                <button class="wishlist-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                    <i class="fas fa-heart"></i> Wishlist
                </button>
            </div>
            
            <div class="seller-info">
                <strong><i class="fas fa-store"></i> <?php echo htmlspecialchars($product['store_name'] ?? 'Daraz Store'); ?></strong>
                <p style="margin: 5px 0; font-size: 12px; color: #666;">Official Store | Fast Shipping</p>
            </div>
        </div>
    </div>
</div>

<!-- Product Description -->
<div class="container">
    <div class="product-description">
        <h3><i class="fas fa-info-circle"></i> Product Description</h3>
        <p><?php echo nl2br(htmlspecialchars($product['description'] ?? 'No description available')); ?></p>
    </div>
</div>

<!-- Related Products -->
<?php if (!empty($related_products)): ?>
<div class="container related-products">
    <h3>Related Products</h3>
    <div class="products-grid">
        <?php foreach ($related_products as $related): ?>
            <div class="product-card" onclick="viewProduct(<?php echo $related['id']; ?>)">
                <div class="product-image-card"><i class="fas fa-box"></i></div>
                <div class="product-info">
                    <div class="product-name"><?php echo htmlspecialchars(substr($related['name'], 0, 50)); ?></div>
                    <div class="product-price">৳ <?php echo number_format($related['price'], 0); ?></div>
                    <div style="font-size: 12px; color: #999;">
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <?php echo $related['rating'] ?? 0; ?> (<?php echo $related['reviews'] ?? 0; ?>)
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<script>
    function increaseQty() {
        const qty = document.getElementById('quantity');
        qty.value = parseInt(qty.value) + 1;
    }
    
    function decreaseQty() {
        const qty = document.getElementById('quantity');
        if (parseInt(qty.value) > 1) {
            qty.value = parseInt(qty.value) - 1;
        }
    }
    
    function addToCart(productId) {
        const quantity = document.getElementById('quantity').value;
        
        fetch('add-to-cart.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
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
    
    function buyNow(productId) {
        addToCart(productId);
        setTimeout(() => {
            window.location.href = 'cart.php';
        }, 500);
    }
    
    function addToWishlist(productId) {
        alert('Wishlist feature coming soon!');
    }
    
    function viewProduct(productId) {
        window.location.href = 'product-detail.php?id=' + productId;
    }
</script>

</body>
</html>
