<?php
/**
 * Middleware Functions for Role-based Access Control
 */

require_once __DIR__ . '/auth.php';

/**
 * Require user to be authenticated
 */
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Require user to have specific role(s)
 */
function requireRole($roles) {
    requireAuth();
    
    if (!hasRole($roles)) {
        // Redirect based on user role
        $user = getCurrentUser();
        if ($user) {
            switch ($user['role']) {
                case 'student':
                    header('Location: /dashboard.php');
                    break;
                case 'instructor':
                    header('Location: /dashboard.php');
                    break;
                case 'admin':
                    header('Location: /dashboard.php');
                    break;
                default:
                    header('Location: /index.php');
            }
        } else {
            header('Location: /login.php');
        }
        exit;
    }
}

/**
 * Require admin role
 */
function requireAdmin() {
    requireRole(['admin']);
}

/**
 * Require instructor or admin role
 */
function requireInstructor() {
    requireRole(['instructor', 'admin']);
}

/**
 * Require student role (or admin for testing)
 */
function requireStudent() {
    requireRole(['student', 'admin']);
}

/**
 * Check if current user owns the resource
 */
function requireOwnership($resourceUserId) {
    requireAuth();
    
    $user = getCurrentUser();
    if (!$user || ($user['id'] != $resourceUserId && $user['role'] !== 'admin')) {
        header('Location: /dashboard.php');
        exit;
    }
}

/**
 * Check course instructor ownership
 */
function requireCourseInstructor($courseId) {
    requireAuth();
    
    global $pdo;
    $user = getCurrentUser();
    
    if ($user['role'] === 'admin') {
        return true; // Admins have access to all courses
    }
    
    try {
        $stmt = $pdo->prepare("SELECT instructor_id FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch();
        
        if (!$course || $course['instructor_id'] != $user['id']) {
            header('Location: /courses/list.php');
            exit;
        }
    } catch (Exception $e) {
        header('Location: /courses/list.php');
        exit;
    }
}

/**
 * Check if user is enrolled in course (for students)
 */
function requireCourseEnrollment($courseId) {
    requireAuth();
    
    global $pdo;
    $user = getCurrentUser();
    
    if ($user['role'] !== 'student') {
        return true; // Non-students (instructors, admins) have access
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$user['id'], $courseId]);
        $enrollment = $stmt->fetch();
        
        if (!$enrollment) {
            header('Location: /courses/list.php');
            exit;
        }
    } catch (Exception $e) {
        header('Location: /courses/list.php');
        exit;
    }
}

/**
 * API Authentication middleware
 */
function requireApiAuth() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';
    
    if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
        http_response_code(401);
        echo json_encode(['error' => 'Authentication required']);
        exit;
    }
    
    $token = substr($authHeader, 7); // Remove "Bearer " prefix
    
    // Validate token (implement your token validation logic here)
    if (!validateApiToken($token)) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid token']);
        exit;
    }
}

/**
 * Validate API token (placeholder implementation)
 */
function validateApiToken($token) {
    // Implement JWT validation or database token lookup
    // For now, just a placeholder
    return !empty($token);
}

/**
 * Rate limiting middleware
 */
function rateLimit($identifier, $maxRequests = 100, $timeWindow = 3600) {
    $key = 'rate_limit_' . md5($identifier);
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 0, 'reset_time' => time() + $timeWindow];
    }
    
    $rateData = $_SESSION[$key];
    
    if (time() > $rateData['reset_time']) {
        // Reset the counter
        $_SESSION[$key] = ['count' => 1, 'reset_time' => time() + $timeWindow];
    } else {
        $rateData['count']++;
        $_SESSION[$key] = $rateData;
        
        if ($rateData['count'] > $maxRequests) {
            http_response_code(429);
            echo json_encode(['error' => 'Rate limit exceeded']);
            exit;
        }
    }
}