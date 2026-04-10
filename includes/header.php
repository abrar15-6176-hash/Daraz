<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

// Auto login if remember token exists
$auth->autoLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Daraz Bangladesh' : 'Daraz Bangladesh'; ?></title>
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['PHP_SELF']) == '/' ? '/' : dirname($_SERVER['PHP_SELF']) . '/'; ?>assets/css/style.css">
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
        }
        
        .nav-items a:hover {
            color: #ffe0cc;
        }
        
        .auth-section {
            display: flex;
            gap: 15px;
        }
        
        .cart-icon {
            font-size: 20px;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="navbar-container">
        <a href="<?php echo isset($_SESSION['logged_in']) && $_SESSION['logged_in'] ? '/Daraz/pages/index.php' : '/Daraz/pages/home.php'; ?>" class="logo">
            <i class="fas fa-shopping-bag"></i> Daraz
        </a>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search in Daraz">
            <button onclick="search()"><i class="fas fa-search"></i> Search</button>
        </div>
        
        <div class="nav-items">
            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                <a href="/Daraz/pages/index.php"><i class="fas fa-home"></i> Home</a>
                <a href="/Daraz/pages/cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
                <a href="/Daraz/pages/orders.php"><i class="fas fa-box"></i> Orders</a>
                <div style="border-left: 1px solid white; height: 20px;"></div>
                <a href="/Daraz/pages/profile.php"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['fullname']); ?></a>
                <a href="/Daraz/pages/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="/Daraz/pages/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="/Daraz/pages/register.php"><i class="fas fa-user-plus"></i> Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
