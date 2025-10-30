<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';
require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/validation.php';
require_once __DIR__ . '/../../src/uploads.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
$lesson_id = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get lesson and course details
try {
    $stmt = $pdo->prepare("SELECT l.*, c.title as course_title, c.instructor_id FROM lessons l JOIN courses c ON l.course_id = c.id WHERE l.id = ?");
    $stmt->execute([$lesson_id]);
    $lesson = $stmt->fetch();
    
    if (!$lesson) {
        header('Location: ../courses/list.php');
        exit;
    }
    
    // Check permissions
    if ($user['role'] !== 'admin' && $lesson['instructor_id'] != $user['id']) {
        header('Location: list.php?course_id=' . $lesson['course_id']);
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
    $video_url = $lesson['video_url']; // Keep existing video by default
    $delete_video = isset($_POST['delete_video']) && $_POST['delete_video'] == '1';
    
    if (validateCSRF($_POST['csrf_token'] ?? '')) {
        if (!empty($title) && !empty($content)) {
            // Handle video deletion
            if ($delete_video && !empty($lesson['video_url'])) {
                deleteUploadedFile($lesson['video_url']);
                $video_url = '';
            }
            
            // Handle new video file upload
            if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                // Delete old video if exists
                if (!empty($lesson['video_url'])) {
                    deleteUploadedFile($lesson['video_url']);
                }
                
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
                    $stmt = $pdo->prepare("UPDATE lessons SET title = ?, content = ?, video_url = ?, duration = ?, lesson_order = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$title, $content, $video_url, $duration, $lesson_order, $lesson_id]);
                    $success = 'Lesson updated successfully!';
                    header('Location: list.php?course_id=' . $lesson['course_id']);
                    exit;
                } catch (Exception $e) {
                    $error = 'Error updating lesson: ' . $e->getMessage();
                }
            }
        } else {
            $error = 'Please fill in all required fields.';
        }
    } else {
        $error = 'Invalid form submission.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lesson - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../courses/list.php">Courses</a></li>
                <li class="breadcrumb-item"><a href="list.php?course_id=<?php echo $lesson['course_id']; ?>"><?php echo htmlspecialchars($lesson['course_title']); ?></a></li>
                <li class="breadcrumb-item active">Edit Lesson</li>
            </ol>
        </nav>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Edit Lesson</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <?php echo generateCSRFToken(); ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Lesson Title *</label>
                                <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($lesson['title']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Content *</label>
                                <textarea class="form-control" id="content" name="content" rows="8" required><?php echo htmlspecialchars($lesson['content']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="video_file" class="form-label">Video File (Optional)</label>
                                
                                <?php if (!empty($lesson['video_url'])): ?>
                                    <div class="alert alert-info mb-2">
                                        <i class="bi bi-film"></i> Current video: <strong><?php echo basename($lesson['video_url']); ?></strong>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="delete_video" name="delete_video" value="1">
                                            <label class="form-check-label" for="delete_video">
                                                Delete current video
                                            </label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <input type="file" class="form-control" id="video_file" name="video_file" accept="video/mp4,video/webm,video/ogg,video/avi,video/quicktime">
                                <div class="form-text">Supported formats: MP4, WebM, OGG, AVI, MOV. Max size: 500MB</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="duration" class="form-label">Duration (minutes)</label>
                                        <input type="number" class="form-control" id="duration" name="duration" value="<?php echo $lesson['duration']; ?>" min="1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lesson_order" class="form-label">Lesson Order</label>
                                        <input type="number" class="form-control" id="lesson_order" name="lesson_order" value="<?php echo $lesson['lesson_order']; ?>" min="1">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="list.php?course_id=<?php echo $lesson['course_id']; ?>" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Lesson</button>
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