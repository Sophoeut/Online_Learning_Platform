<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
$role = $user['role'];

// Get quizzes based on role
$query = "SELECT q.*, c.title as course_title, u.name as instructor_name 
          FROM quizzes q 
          JOIN courses c ON q.course_id = c.id 
          JOIN users u ON c.instructor_id = u.id";

if ($role === 'instructor') {
    $query .= " WHERE c.instructor_id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$user['id']]);
} elseif ($role === 'student') {
    // Show only quizzes from enrolled courses
    $query .= " JOIN enrollments e ON e.course_id = c.id WHERE e.user_id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$user['id']]);
} else {
    $stmt = $pdo->query($query);
}

$quizzes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizzes - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Quizzes</h2>
            <?php if ($role === 'instructor' || $role === 'admin'): ?>
                <a href="create.php" class="btn btn-success">Create Quiz</a>
            <?php endif; ?>
        </div>
        
        <div class="row">
            <?php foreach ($quizzes as $quiz): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($quiz['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($quiz['description']); ?></p>
                            <p class="text-muted">Course: <?php echo htmlspecialchars($quiz['course_title']); ?></p>
                            <p class="text-muted">Duration: <?php echo $quiz['duration']; ?> minutes</p>
                            
                            <div class="btn-group" role="group">
                                <?php if ($role === 'student'): ?>
                                    <a href="take.php?id=<?php echo $quiz['id']; ?>" class="btn btn-primary btn-sm">Take Quiz</a>
                                <?php endif; ?>
                                
                                <?php if ($role === 'instructor' || $role === 'admin'): ?>
                                    <a href="edit.php?id=<?php echo $quiz['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete.php?id=<?php echo $quiz['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($quizzes)): ?>
            <div class="alert alert-info">No quizzes found.</div>
        <?php endif; ?>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>