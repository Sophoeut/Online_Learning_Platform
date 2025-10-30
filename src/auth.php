<?php
/**
 * Authentication Functions
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user data
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Login user
 */
function login($email, $password) {
    global $pdo;
    
    try {
        // Check login attempts (basic rate limiting)
        if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
            if (time() - ($_SESSION['last_attempt'] ?? 0) < LOGIN_LOCKOUT_TIME) {
                return ['success' => false, 'message' => 'Too many login attempts. Please try again later.'];
            } else {
                unset($_SESSION['login_attempts']);
                unset($_SESSION['last_attempt']);
            }
        }
        
        $stmt = $pdo->prepare("SELECT id, name, email, password, role, is_active FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            if (!$user['is_active']) {
                return ['success' => false, 'message' => 'Your account is deactivated.'];
            }
            
            // Successful login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            unset($_SESSION['login_attempts']);
            unset($_SESSION['last_attempt']);
            
            // Update last login
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            return ['success' => true, 'message' => 'Login successful'];
        } else {
            // Failed login
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            $_SESSION['last_attempt'] = time();
            
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Login error occurred'];
    }
}

/**
 * Register new user
 */
function register($name, $email, $password, $role = 'student') {
    global $pdo;
    
    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already exists'];
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active, created_at) VALUES (?, ?, ?, ?, 1, NOW())");
        $stmt->execute([$name, $email, $hashedPassword, $role]);
        
        return ['success' => true, 'message' => 'Registration successful'];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Registration error occurred'];
    }
}

/**
 * Logout user
 */
function logout() {
    session_unset();
    session_destroy();
    session_start();
}

/**
 * Check if user has specific role
 */
function hasRole($roles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $user = getCurrentUser();
    if (!$user) {
        return false;
    }
    
    if (is_string($roles)) {
        $roles = [$roles];
    }
    
    return in_array($user['role'], $roles);
}

/**
 * Get user by ID
 */
function getUserById($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id, name, email, role, is_active, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}