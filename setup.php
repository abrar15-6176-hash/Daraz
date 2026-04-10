<?php
// Auto Setup Script - Creates database and tables

$servername = "localhost";
$username = "root";
$password = "";

// Create connection without selecting database
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Setting up Daraz E-commerce Database...</h2>";
echo "<hr>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS daraz_ecommerce";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database created successfully<br>";
} else {
    echo "❌ Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("daraz_ecommerce");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255),
    address TEXT,
    city VARCHAR(50),
    postal_code VARCHAR(10),
    country VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($sql);
echo "✅ Users table created<br>";

// Create categories table
$sql = "CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql);
echo "✅ Categories table created<br>";

// Create sellers table
$sql = "CREATE TABLE IF NOT EXISTS sellers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    store_name VARCHAR(100) NOT NULL,
    description TEXT,
    logo VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 0,
    total_products INT DEFAULT 0,
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql);
echo "✅ Sellers table created<br>";

// Create products table
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    seller_id INT,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2),
    quantity INT DEFAULT 0,
    image VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 0,
    reviews INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_seller (seller_id)
)";
$conn->query($sql);
echo "✅ Products table created<br>";

// Create cart table
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
)";
$conn->query($sql);
echo "✅ Cart table created<br>";

// Create orders table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    delivery_address TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    tracking_number VARCHAR(100),
    delivery_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status)
)";
$conn->query($sql);
echo "✅ Orders table created<br>";

// Create order_items table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    seller_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE SET NULL
)";
$conn->query($sql);
echo "✅ Order Items table created<br>";

// Create remember_tokens table
$sql = "CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
)";
$conn->query($sql);
echo "✅ Remember Tokens table created<br>";

// Create reviews table
$sql = "CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    title VARCHAR(200),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql);
echo "✅ Reviews table created<br>";

// Create wishlist table
$sql = "CREATE TABLE IF NOT EXISTS wishlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product_wish (user_id, product_id)
)";
$conn->query($sql);
echo "✅ Wishlist table created<br>";

// Insert categories
$sql = "INSERT IGNORE INTO categories (name, description) VALUES
('Electronics', 'Electronic devices and gadgets'),
('Fashion', 'Clothing and fashion items'),
('Home', 'Home and furniture items'),
('Beauty', 'Beauty and personal care'),
('Sports', 'Sports and outdoor equipment'),
('Books', 'Books and magazines')";
$conn->query($sql);
echo "✅ Categories inserted<br>";

// Insert sample products
$sql = "INSERT IGNORE INTO products (name, description, category_id, price, quantity, rating, reviews) VALUES
('Smartphone XYZ Pro', 'Latest flagship smartphone with advanced camera and processor', 1, 25000, 50, 4.5, 120),
('Laptop Pro 15', 'High-performance laptop for professionals and gamers', 1, 75000, 30, 4.7, 85),
('Cotton T-Shirt', 'Comfortable and durable cotton t-shirt for everyday wear', 2, 500, 500, 4.3, 200),
('Professional Running Shoes', 'Lightweight running shoes with superior comfort and support', 5, 3500, 100, 4.6, 150),
('Science Concepts Book', 'Advanced science concepts and theories explained clearly', 6, 250, 200, 4.4, 50),
('Premium Bed Sheet Set', 'Soft and durable premium cotton bed sheet set with pillow covers', 3, 1200, 80, 4.5, 95),
('Anti-Aging Face Cream', 'Luxury face cream with natural ingredients for youthful skin', 4, 800, 150, 4.2, 75),
('Modern Wall Clock', 'Stylish wall clock with silent mechanism and contemporary design', 3, 600, 120, 4.1, 40),
('Wireless Bluetooth Speaker', 'Portable speaker with amazing sound quality and long battery', 1, 2500, 75, 4.4, 110),
('Designer Sunglasses', 'UV protection sunglasses with trendy design', 2, 1800, 200, 4.6, 180),
('Yoga Mat Premium', 'Non-slip yoga mat perfect for all types of exercise', 5, 1200, 150, 4.3, 95),
('Organic Coffee Beans', 'High-quality organic coffee beans from premium farms', 4, 450, 300, 4.7, 200)";
$conn->query($sql);
echo "✅ Sample products inserted<br>";

echo "<hr>";
echo "<h3 style='color: green;'>✅ Setup Complete!</h3>";
echo "<p>Database and tables created successfully.</p>";
echo "<p><a href='pages/home.php' style='display:inline-block; padding:10px 20px; background:#ff6b35; color:white; text-decoration:none; border-radius:5px;'>Go to Home Page</a></p>";

$conn->close();
?>
