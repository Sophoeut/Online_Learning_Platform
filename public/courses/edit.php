<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';
require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/validation.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
$course_id = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get course details
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();
    
    if (!$course) {
        header('Location: list.php');
        exit;
    }
    
    // Check permissions
    if ($user['role'] !== 'admin' && $course['instructor_id'] != $user['id']) {
        header('Location: list.php');
        exit;
    }
    
} catch (Exception $e) {
    header('Location: list.php');
    exit;
}

if ($_POST) {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    $level = sanitizeInput($_POST['level'] ?? '');
    
    if (validateCSRF($_POST['csrf_token'] ?? '')) {
        if (!empty($title) && !empty($description)) {
            try {
                $stmt = $pdo->prepare("UPDATE courses SET title = ?, description = ?, category = ?, level = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$title, $description, $category, $level, $course_id]);
                $success = 'Course updated successfully!';
                header('Location: list.php');
                exit;
            } catch (Exception $e) {
                $error = 'Error updating course: ' . $e->getMessage();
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
    <title>Edit Course - <?php echo APP_NAME; ?></title>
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
                        <h4>Edit Course</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <?php echo generateCSRFToken(); ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Course Title *</label>
                                <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($course['title']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($course['description']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-control" id="category" name="category">
                                    <option value="">Select Category</option>
                                    <option value="programming" <?php echo $course['category'] === 'programming' ? 'selected' : ''; ?>>Programming</option>
                                    <option value="design" <?php echo $course['category'] === 'design' ? 'selected' : ''; ?>>Design</option>
                                    <option value="business" <?php echo $course['category'] === 'business' ? 'selected' : ''; ?>>Business</option>
                                    <option value="mathematics" <?php echo $course['category'] === 'mathematics' ? 'selected' : ''; ?>>Mathematics</option>
                                    <option value="science" <?php echo $course['category'] === 'science' ? 'selected' : ''; ?>>Science</option>
                                    <option value="other" <?php echo $course['category'] === 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="level" class="form-label">Level</label>
                                <select class="form-control" id="level" name="level">
                                    <option value="beginner" <?php echo $course['level'] === 'beginner' ? 'selected' : ''; ?>>Beginner</option>
                                    <option value="intermediate" <?php echo $course['level'] === 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                    <option value="advanced" <?php echo $course['level'] === 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="list.php" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Course</button>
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