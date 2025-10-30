<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication and student role
requireAuth();
requireRole(['student']);

$user = getCurrentUser();
$course_id = intval($_GET['course_id'] ?? 0);
$error = '';
$success = '';

// Get course details
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();
    
    if (!$course) {
        header('Location: ../courses/list.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: ../courses/list.php');
    exit;
}

// Check if already enrolled
try {
    $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$user['id'], $course_id]);
    $enrollment = $stmt->fetch();
    
    if ($enrollment) {
        $error = 'You are already enrolled in this course.';
    }
} catch (Exception $e) {
    $error = 'Error checking enrollment status.';
}

// Handle enrollment
if ($_POST && !$error) {
    try {
        $stmt = $pdo->prepare("INSERT INTO enrollments (user_id, course_id, enrolled_at) VALUES (?, ?, NOW())");
        $stmt->execute([$user['id'], $course_id]);
        $success = 'Successfully enrolled in the course!';
        header('Location: my-courses.php');
        exit;
    } catch (Exception $e) {
        $error = 'Error enrolling in course: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll in Course - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Enroll in Course</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>
                        
                        <div class="course-details mb-4">
                            <h5><?php echo htmlspecialchars($course['title']); ?></h5>
                            <p><?php echo htmlspecialchars($course['description']); ?></p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Category:</strong> <?php echo htmlspecialchars($course['category'] ?? 'Not specified'); ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Level:</strong> <?php echo htmlspecialchars($course['level'] ?? 'Not specified'); ?>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!$error): ?>
                            <form method="POST">
                                <div class="alert alert-info">
                                    <strong>Confirm Enrollment</strong><br>
                                    By clicking "Enroll Now", you will be enrolled in this course and gain access to all its lessons and materials.
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="../courses/list.php" class="btn btn-secondary">Back to Courses</a>
                                    <button type="submit" class="btn btn-success">Enroll Now</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="d-flex justify-content-between">
                                <a href="../courses/list.php" class="btn btn-secondary">Back to Courses</a>
                                <a href="my-courses.php" class="btn btn-primary">View My Courses</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>