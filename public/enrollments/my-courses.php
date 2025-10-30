<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication and student role
requireAuth();
requireRole(['student']);

$user = getCurrentUser();

// Get enrolled courses
try {
    $stmt = $pdo->prepare("
        SELECT c.*, u.name as instructor_name, e.enrolled_at, e.progress
        FROM enrollments e 
        JOIN courses c ON e.course_id = c.id 
        JOIN users u ON c.instructor_id = u.id 
        WHERE e.user_id = ? 
        ORDER BY e.enrolled_at DESC
    ");
    $stmt->execute([$user['id']]);
    $enrolled_courses = $stmt->fetchAll();
} catch (Exception $e) {
    $enrolled_courses = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>My Enrolled Courses</h2>
            <a href="../courses/list.php" class="btn btn-primary">Browse More Courses</a>
        </div>
        
        <div class="row">
            <?php if (empty($enrolled_courses)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5>No courses enrolled yet</h5>
                        <p>Start your learning journey by enrolling in a course!</p>
                        <a href="../courses/list.php" class="btn btn-primary">Browse Courses</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($enrolled_courses as $course): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?></p>
                                <p class="text-muted">Instructor: <?php echo htmlspecialchars($course['instructor_name']); ?></p>
                                <p class="text-muted">Enrolled: <?php echo date('M j, Y', strtotime($course['enrolled_at'])); ?></p>
                                
                                <!-- Progress Bar -->
                                <div class="progress mb-3">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo $course['progress'] ?? 0; ?>%" 
                                         aria-valuenow="<?php echo $course['progress'] ?? 0; ?>" aria-valuemin="0" aria-valuemax="100">
                                        <?php echo $course['progress'] ?? 0; ?>%
                                    </div>
                                </div>
                                
                                <div class="btn-group w-100" role="group">
                                    <a href="../lessons/list.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary">Continue Learning</a>
                                    <a href="../progress/track.php?course_id=<?php echo $course['id']; ?>" class="btn btn-outline-info">View Progress</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($enrolled_courses)): ?>
            <div class="mt-5">
                <h4>Quick Stats</h4>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-primary"><?php echo count($enrolled_courses); ?></h3>
                                <p class="card-text">Courses Enrolled</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-success">
                                    <?php 
                                    $completed = array_filter($enrolled_courses, function($course) {
                                        return ($course['progress'] ?? 0) >= 100;
                                    });
                                    echo count($completed);
                                    ?>
                                </h3>
                                <p class="card-text">Completed</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-warning">
                                    <?php 
                                    $inProgress = array_filter($enrolled_courses, function($course) {
                                        $progress = $course['progress'] ?? 0;
                                        return $progress > 0 && $progress < 100;
                                    });
                                    echo count($inProgress);
                                    ?>
                                </h3>
                                <p class="card-text">In Progress</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-info">
                                    <?php 
                                    $avgProgress = array_sum(array_column($enrolled_courses, 'progress')) / count($enrolled_courses);
                                    echo round($avgProgress);
                                    ?>%
                                </h3>
                                <p class="card-text">Avg Progress</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>