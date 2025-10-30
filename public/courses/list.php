<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';
require_once __DIR__ . '/../../src/helpers.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
$role = $user['role'];

// Get courses based on role
$query = "SELECT c.*, u.name as instructor_name FROM courses c 
          LEFT JOIN users u ON c.instructor_id = u.id";

if ($role === 'instructor') {
    $query .= " WHERE c.instructor_id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$user['id']]);
} else {
    $stmt = $pdo->query($query);
}

$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Courses</h2>
            <?php if ($role === 'instructor' || $role === 'admin'): ?>
                <a href="create.php" class="btn btn-success">Create Course</a>
            <?php endif; ?>
        </div>
        
        <div class="row">
            <?php foreach ($courses as $course): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?></p>
                            <p class="text-muted">Instructor: <?php echo htmlspecialchars($course['instructor_name']); ?></p>
                            
                            <div class="btn-group" role="group">
                                <?php if ($role === 'student'): ?>
                                    <a href="../enrollments/enroll.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">Enroll</a>
                                <?php endif; ?>
                                
                                <?php if (($role === 'instructor' && $course['instructor_id'] == $user['id']) || $role === 'admin'): ?>
                                    <a href="edit.php?id=<?php echo $course['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete.php?id=<?php echo $course['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                <?php endif; ?>
                                
                                <a href="../lessons/list.php?course_id=<?php echo $course['id']; ?>" class="btn btn-info btn-sm">View Lessons</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($courses)): ?>
            <div class="alert alert-info">No courses found.</div>
        <?php endif; ?>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>