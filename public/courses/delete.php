<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
$course_id = intval($_GET['id'] ?? 0);

// Get course details and check permissions
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();
    
    if (!$course) {
        header('Location: list.php');
        exit;
    }
    
    // Check permissions - only course instructor or admin can delete
    if ($user['role'] !== 'admin' && $course['instructor_id'] != $user['id']) {
        header('Location: list.php');
        exit;
    }
    
    // Delete the course
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    
    // Redirect with success message
    header('Location: list.php?deleted=1');
    exit;
    
} catch (Exception $e) {
    // Redirect with error
    header('Location: list.php?error=delete_failed');
    exit;
}