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

// If specific course is selected, show detailed progress
if ($course_id > 0) {
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, u.name as instructor_name, e.progress, e.enrolled_at
            FROM courses c 
            JOIN users u ON c.instructor_id = u.id 
            JOIN enrollments e ON e.course_id = c.id 
            WHERE c.id = ? AND e.user_id = ?
        ");
        $stmt->execute([$course_id, $user['id']]);
        $course = $stmt->fetch();
        
        if (!$course) {
            header('Location: ../enrollments/my-courses.php');
            exit;
        }
        
        // Get lessons progress (placeholder)
        $lessons_progress = [
            ['lesson_id' => 1, 'title' => 'Introduction', 'completed' => true, 'completed_at' => '2024-01-15'],
            ['lesson_id' => 2, 'title' => 'Basic Concepts', 'completed' => true, 'completed_at' => '2024-01-16'],
            ['lesson_id' => 3, 'title' => 'Advanced Topics', 'completed' => false, 'completed_at' => null],
            ['lesson_id' => 4, 'title' => 'Final Project', 'completed' => false, 'completed_at' => null]
        ];
        
    } catch (Exception $e) {
        header('Location: ../enrollments/my-courses.php');
        exit;
    }
} else {
    // Show overall progress for all courses
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, u.name as instructor_name, e.progress, e.enrolled_at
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
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress Tracking - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <?php if ($course_id > 0): ?>
            <!-- Detailed Course Progress -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="track.php">Progress</a></li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars($course['title']); ?></li>
                </ol>
            </nav>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h4><?php echo htmlspecialchars($course['title']); ?> - Progress</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p><?php echo htmlspecialchars($course['description']); ?></p>
                            <p><strong>Instructor:</strong> <?php echo htmlspecialchars($course['instructor_name']); ?></p>
                            <p><strong>Enrolled:</strong> <?php echo date('M j, Y', strtotime($course['enrolled_at'])); ?></p>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <div class="display-4 text-primary"><?php echo $course['progress'] ?? 0; ?>%</div>
                                <p>Complete</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar" style="width: <?php echo $course['progress'] ?? 0; ?>%" 
                             aria-valuenow="<?php echo $course['progress'] ?? 0; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
            
            <!-- Lessons Progress -->
            <div class="card">
                <div class="card-header">
                    <h5>Lessons Progress</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($lessons_progress as $lesson): ?>
                        <div class="d-flex align-items-center mb-3 p-3 border rounded">
                            <div class="me-3">
                                <?php if ($lesson['completed']): ?>
                                    <i class="text-success">✓</i>
                                <?php else: ?>
                                    <i class="text-muted">○</i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?php echo htmlspecialchars($lesson['title']); ?></h6>
                                <?php if ($lesson['completed']): ?>
                                    <small class="text-success">Completed on <?php echo date('M j, Y', strtotime($lesson['completed_at'])); ?></small>
                                <?php else: ?>
                                    <small class="text-muted">Not completed</small>
                                <?php endif; ?>
                            </div>
                            <div>
                                <a href="../lessons/list.php?course_id=<?php echo $course_id; ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Overall Progress -->
            <h2>My Learning Progress</h2>
            
            <?php if (empty($enrolled_courses)): ?>
                <div class="alert alert-info text-center">
                    <h5>No courses enrolled yet</h5>
                    <p>Start your learning journey by enrolling in a course!</p>
                    <a href="../courses/list.php" class="btn btn-primary">Browse Courses</a>
                </div>
            <?php else: ?>
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-primary"><?php echo count($enrolled_courses); ?></h3>
                                <p>Total Courses</p>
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
                                <p>Completed</p>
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
                                <p>In Progress</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-info">
                                    <?php 
                                    $avgProgress = count($enrolled_courses) > 0 ? 
                                        array_sum(array_column($enrolled_courses, 'progress')) / count($enrolled_courses) : 0;
                                    echo round($avgProgress);
                                    ?>%
                                </h3>
                                <p>Average Progress</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Course Progress</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($enrolled_courses as $course): ?>
                            <div class="mb-4 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6><?php echo htmlspecialchars($course['title']); ?></h6>
                                        <p class="text-muted mb-1"><?php echo htmlspecialchars($course['instructor_name']); ?></p>
                                        <small class="text-muted">Enrolled: <?php echo date('M j, Y', strtotime($course['enrolled_at'])); ?></small>
                                    </div>
                                    <div class="text-end">
                                        <div class="h5 text-primary"><?php echo $course['progress'] ?? 0; ?>%</div>
                                        <a href="track.php?course_id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-primary">Details</a>
                                    </div>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo $course['progress'] ?? 0; ?>%" 
                                         aria-valuenow="<?php echo $course['progress'] ?? 0; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>