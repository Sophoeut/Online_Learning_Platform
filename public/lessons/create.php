<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';
require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/validation.php';
require_once __DIR__ . '/../../src/uploads.php';

// Require authentication and instructor/admin role
requireAuth();
requireRole(['instructor', 'admin']);

$user = getCurrentUser();
$course_id = intval($_GET['course_id'] ?? 0);
$error = '';
$success = '';

// Verify course exists and user has permission
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();
    
    if (!$course) {
        header('Location: ../courses/list.php');
        exit;
    }
    
    if ($user['role'] !== 'admin' && $course['instructor_id'] != $user['id']) {
        header('Location: ../courses/list.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: ../courses/list.php');
    exit;
}

if ($_POST) {
    $title = sanitizeInput($_POST['title'] ?? '');
    $content = sanitizeInput($_POST['content'] ?? '');
    $duration = intval($_POST['duration'] ?? 0);
    $lesson_order = intval($_POST['lesson_order'] ?? 1);
    $video_url = '';
    
    if (validateCSRF($_POST['csrf_token'] ?? '')) {
        if (!empty($title) && !empty($content)) {
            // Handle video file upload
            if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = handleFileUpload($_FILES['video_file'], [
                    'allowed_types' => ['video/mp4', 'video/webm', 'video/ogg', 'video/avi', 'video/quicktime'],
                    'max_size' => 500 * 1024 * 1024, // 500MB
                    'upload_path' => 'videos'
                ]);
                
                if ($uploadResult['success']) {
                    $video_url = $uploadResult['file_path'];
                } else {
                    $error = 'Video upload error: ' . $uploadResult['message'];
                }
            }
            
            if (empty($error)) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO lessons (course_id, title, content, video_url, duration, lesson_order, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                    $stmt->execute([$course_id, $title, $content, $video_url, $duration, $lesson_order]);
                    $success = 'Lesson created successfully!';
                    header('Location: list.php?course_id=' . $course_id);
                    exit;
                } catch (Exception $e) {
                    $error = 'Error creating lesson: ' . $e->getMessage();
                    // Delete uploaded video if database insert fails
                    if (!empty($video_url)) {
                        deleteUploadedFile($video_url);
                    }
                }
            }
        } else {
            $error = 'Please fill in all required fields.';
        }
    } else {
        $error = 'Invalid form submission.';
    }
}

// Get next lesson order
try {
    $stmt = $pdo->prepare("SELECT MAX(lesson_order) as max_order FROM lessons WHERE course_id = ?");
    $stmt->execute([$course_id]);
    $result = $stmt->fetch();
    $next_order = ($result['max_order'] ?? 0) + 1;
} catch (Exception $e) {
    $next_order = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Lesson - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../courses/list.php">Courses</a></li>
                <li class="breadcrumb-item"><a href="list.php?course_id=<?php echo $course_id; ?>"><?php echo htmlspecialchars($course['title']); ?></a></li>
                <li class="breadcrumb-item active">Create Lesson</li>
            </ol>
        </nav>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Create New Lesson for "<?php echo htmlspecialchars($course['title']); ?>"</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <?php echo generateCSRFToken(); ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Lesson Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Content *</label>
                                <textarea class="form-control" id="content" name="content" rows="8" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="video_file" class="form-label">Video File (Optional)</label>
                                <input type="file" class="form-control" id="video_file" name="video_file" accept="video/mp4,video/webm,video/ogg,video/avi,video/quicktime">
                                <div class="form-text">Supported formats: MP4, WebM, OGG, AVI, MOV. Max size: 500MB</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="duration" class="form-label">Duration (minutes)</label>
                                        <input type="number" class="form-control" id="duration" name="duration" min="1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lesson_order" class="form-label">Lesson Order</label>
                                        <input type="number" class="form-control" id="lesson_order" name="lesson_order" value="<?php echo $next_order; ?>" min="1">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="list.php?course_id=<?php echo $course_id; ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-success">Create Lesson</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>