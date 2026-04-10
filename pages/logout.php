<?php
require_once(__DIR__ . '/../config/database.php');
require_once(__DIR__ . '/../config/auth.php');

// Logout
$auth->logout();

// Redirect to login
header('Location: login.php?message=logged_out');
exit;
?>
