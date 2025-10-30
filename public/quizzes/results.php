<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication and student role
requireAuth();
requireRole(['student']);

$user = getCurrentUser();

// Process quiz submission
if ($_POST) {
    $quiz_id = intval($_POST['quiz_id'] ?? 0);
    // Here you would typically save the quiz results to database
    // For demo purposes, we'll just show a results page
}

// Get quiz results (placeholder)
$results = [
    'quiz_title' => 'Sample Quiz',
    'course_title' => 'Sample Course',
    'score' => 85,
    'total_questions' => 10,
    'correct_answers' => 8,
    'completed_at' => date('Y-m-d H:i:s')
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Quiz Results</h4>
                    </div>
                    <div class="card-body text-center">
                        <h5><?php echo htmlspecialchars($results['quiz_title']); ?></h5>
                        <p class="text-muted"><?php echo htmlspecialchars($results['course_title']); ?></p>
                        
                        <div class="score-display mb-4">
                            <div class="display-1 text-primary"><?php echo $results['score']; ?>%</div>
                            <p class="lead">Your Score</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5><?php echo $results['correct_answers']; ?></h5>
                                        <p class="card-text">Correct Answers</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5><?php echo $results['total_questions']; ?></h5>
                                        <p class="card-text">Total Questions</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <?php if ($results['score'] >= 70): ?>
                                <div class="alert alert-success">
                                    <strong>Congratulations!</strong> You passed the quiz!
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <strong>Keep trying!</strong> You can retake the quiz to improve your score.
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <p class="text-muted">Completed on: <?php echo date('M j, Y \a\t g:i A', strtotime($results['completed_at'])); ?></p>
                        
                        <div class="mt-4">
                            <a href="list.php" class="btn btn-primary me-2">Back to Quizzes</a>
                            <a href="../enrollments/my-courses.php" class="btn btn-outline-primary">My Courses</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>