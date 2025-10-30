<?php
// Placeholder for delete quiz functionality
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

requireAuth();
requireRole(['instructor', 'admin']);

$quiz_id = intval($_GET['id'] ?? 0);

// In a real implementation, you would delete the quiz from database
// For now, just redirect back
header('Location: list.php');
exit;
?>