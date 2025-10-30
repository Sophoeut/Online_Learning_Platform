<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
$lesson_id = intval($_GET['id'] ?? 0);
$course_id = intval($_GET['course_id'] ?? 0);

// Get lesson details and check permissions
try {
    $stmt = $pdo->prepare("SELECT l.*, c.instructor_id FROM lessons l JOIN courses c ON l.course_id = c.id WHERE l.id = ?");
    $stmt->execute([$lesson_id]);
    $lesson = $stmt->fetch();
    
    if (!$lesson) {
        header('Location: list.php?course_id=' . $course_id);
        exit;
    }
    
    // Check permissions - only course instructor or admin can delete
    if ($user['role'] !== 'admin' && $lesson['instructor_id'] != $user['id']) {
        header('Location: list.php?course_id=' . $lesson['course_id']);
        exit;
    }
    
    // Delete the lesson
    $stmt = $pdo->prepare("DELETE FROM lessons WHERE id = ?");
    $stmt->execute([$lesson_id]);
    
    // Redirect with success message
    header('Location: list.php?course_id=' . $lesson['course_id'] . '&deleted=1');
    exit;
    
} catch (Exception $e) {
    // Redirect with error
    header('Location: list.php?course_id=' . $course_id . '&error=delete_failed');
    exit;
}