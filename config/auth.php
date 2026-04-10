<?php
require_once 'database.php';

class Auth {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Register new user
    public function register($email, $phone, $fullname, $password, $confirm_password) {
        // Validation
        if ($password !== $confirm_password) {
            return ['status' => false, 'message' => 'Passwords do not match'];
        }
        
        if (strlen($password) < 6) {
            return ['status' => false, 'message' => 'Password must be at least 6 characters'];
        }
        
        // Check if user already exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
        $stmt->bind_param("ss", $email, $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return ['status' => false, 'message' => 'Email or phone already registered'];
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Insert user
        $stmt = $this->conn->prepare("INSERT INTO users (email, phone, fullname, password, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $email, $phone, $fullname, $hashed_password);
        
        if ($stmt->execute()) {
            return ['status' => true, 'message' => 'Registration successful! Please login'];
        } else {
            return ['status' => false, 'message' => 'Registration failed'];
        }
    }
    
    // Login user
    public function login($loginValue, $password, $rememberMe = false) {
        // Check if user exists by email or phone
        $stmt = $this->conn->prepare("SELECT id, email, phone, fullname, password FROM users WHERE email = ? OR phone = ?");
        $stmt->bind_param("ss", $loginValue, $loginValue);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            return ['status' => false, 'message' => 'Invalid email/phone or password'];
        }
        
        $user = $result->fetch_assoc();
        
        // Verify password
        if (!password_verify($password, $user['password'])) {
            return ['status' => false, 'message' => 'Invalid email/phone or password'];
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone'] = $user['phone'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['logged_in'] = true;
        
        // Handle remember me
        if ($rememberMe) {
            $token = bin2hex(random_bytes(32));
            $expires = time() + (30 * 24 * 60 * 60); // 30 days
            
            // Store token in database
            $stmt = $this->conn->prepare("INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, FROM_UNIXTIME(?))");
            $stmt->bind_param("isi", $user['id'], $token, $expires);
            $stmt->execute();
            
            // Set cookie
            setcookie('remember_token', $token, $expires, '/', '', false, true);
            setcookie('remember_email', $user['email'], $expires, '/', '', false, true);
        }
        
        return ['status' => true, 'message' => 'Login successful'];
    }
    
    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    // Logout user
    public function logout() {
        // Clear session
        session_destroy();
        
        // Clear cookies
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
            setcookie('remember_email', '', time() - 3600, '/');
        }
    }
    
    // Get saved login credentials for remember me
    public function getSavedCredentials() {
        if (isset($_COOKIE['remember_email']) && isset($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            $email = $_COOKIE['remember_email'];
            
            // Verify token in database
            $stmt = $this->conn->prepare("SELECT user_id FROM remember_tokens WHERE token = ? AND expires_at > NOW()");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                return ['email' => $email, 'token' => $token];
            } else {
                // Token expired, clear cookies
                setcookie('remember_token', '', time() - 3600, '/');
                setcookie('remember_email', '', time() - 3600, '/');
            }
        }
        
        return null;
    }
    
    // Auto login with remember token
    public function autoLogin() {
        if (isset($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            
            $stmt = $this->conn->prepare("SELECT u.id, u.email, u.phone, u.fullname FROM remember_tokens rt JOIN users u ON rt.user_id = u.id WHERE rt.token = ? AND rt.expires_at > NOW()");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['phone'] = $user['phone'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['logged_in'] = true;
                return true;
            }
        }
        
        return false;
    }
}

$auth = new Auth($conn);
?>
