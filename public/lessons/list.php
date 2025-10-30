<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
$course_id = intval($_GET['course_id'] ?? 0);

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

// Get lessons for this course
try {
    $stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY lesson_order ASC");
    $stmt->execute([$course_id]);
    $lessons = $stmt->fetchAll();
} catch (Exception $e) {
    $lessons = [];
}

$canEdit = ($user['role'] === 'admin' || ($user['role'] === 'instructor' && $course['instructor_id'] == $user['id']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lessons - <?php echo htmlspecialchars($course['title']); ?> - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../courses/list.php">Courses</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($course['title']); ?></li>
            </ol>
        </nav>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><?php echo htmlspecialchars($course['title']); ?> - Lessons</h2>
                <p class="text-muted"><?php echo htmlspecialchars($course['description']); ?></p>
            </div>
            <?php if ($canEdit): ?>
                <a href="create.php?course_id=<?php echo $course_id; ?>" class="btn btn-success">Add Lesson</a>
            <?php endif; ?>
        </div>
        
        <div class="row">
            <?php if (empty($lessons)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No lessons found for this course.</div>
                </div>
            <?php else: ?>
                <?php foreach ($lessons as $lesson): ?>
                    <div class="col-12 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="card-title">
                                            Lesson <?php echo $lesson['lesson_order']; ?>: <?php echo htmlspecialchars($lesson['title']); ?>
                                        </h5>
                                        <p class="card-text"><?php echo htmlspecialchars(substr($lesson['content'], 0, 200)) . '...'; ?></p>
                                        <small class="text-muted">Duration: <?php echo $lesson['duration'] ?? 'N/A'; ?> minutes</small>
                                    </div>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#lessonModal<?php echo $lesson['id']; ?>">
                                            View
                                        </button>
                                        <?php if ($canEdit): ?>
                                            <a href="edit.php?id=<?php echo $lesson['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="delete.php?id=<?php echo $lesson['id']; ?>&course_id=<?php echo $course_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Lesson Content Modal -->
                    <div class="modal fade" id="lessonModal<?php echo $lesson['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?php echo htmlspecialchars($lesson['title']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <?php echo nl2br(htmlspecialchars($lesson['content'])); ?>
                                    
                                    <?php if ($lesson['video_url']): ?>
                                        <div class="mt-3">
                                            <h6>Video:</h6>
                                            <a href="<?php echo htmlspecialchars($lesson['video_url']); ?>" target="_blank" class="btn btn-info btn-sm">Watch Video</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>