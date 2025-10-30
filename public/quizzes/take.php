<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/middleware.php';

// Require authentication and student role
requireAuth();
requireRole(['student']);

$user = getCurrentUser();
$quiz_id = intval($_GET['id'] ?? 0);

// Get quiz details
try {
    $stmt = $pdo->prepare("SELECT q.*, c.title as course_title FROM quizzes q JOIN courses c ON q.course_id = c.id WHERE q.id = ?");
    $stmt->execute([$quiz_id]);
    $quiz = $stmt->fetch();
    
    if (!$quiz) {
        header('Location: list.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: list.php');
    exit;
}

// Placeholder quiz questions (in a real system, these would come from database)
$questions = [
    [
        'id' => 1,
        'question' => 'What is the main topic of this course?',
        'options' => ['Option A', 'Option B', 'Option C', 'Option D'],
        'type' => 'multiple_choice'
    ],
    [
        'id' => 2,
        'question' => 'Explain your understanding of the key concepts.',
        'type' => 'text'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Quiz - <?php echo htmlspecialchars($quiz['title']); ?> - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    <?php include '../partials/nav.php'; ?>
    
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h4><?php echo htmlspecialchars($quiz['title']); ?></h4>
                <p class="mb-0">Course: <?php echo htmlspecialchars($quiz['course_title']); ?></p>
                <p class="mb-0">Duration: <?php echo $quiz['duration']; ?> minutes</p>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Instructions:</strong>
                    <ul>
                        <li>Read each question carefully</li>
                        <li>You have <?php echo $quiz['duration']; ?> minutes to complete this quiz</li>
                        <li>Once submitted, you cannot change your answers</li>
                    </ul>
                </div>
                
                <form method="POST" action="results.php">
                    <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
                    
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="question-block mb-4 p-3 border rounded">
                            <h6>Question <?php echo $index + 1; ?>:</h6>
                            <p><?php echo htmlspecialchars($question['question']); ?></p>
                            
                            <?php if ($question['type'] === 'multiple_choice'): ?>
                                <?php foreach ($question['options'] as $optionIndex => $option): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="question_<?php echo $question['id']; ?>" 
                                               id="q<?php echo $question['id']; ?>_<?php echo $optionIndex; ?>" value="<?php echo $optionIndex; ?>">
                                        <label class="form-check-label" for="q<?php echo $question['id']; ?>_<?php echo $optionIndex; ?>">
                                            <?php echo htmlspecialchars($option); ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            <?php elseif ($question['type'] === 'text'): ?>
                                <textarea class="form-control" name="question_<?php echo $question['id']; ?>" rows="4"></textarea>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="d-flex justify-content-between">
                        <a href="list.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Submit Quiz</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include '../partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Simple timer (optional)
        let timeLeft = <?php echo $quiz['duration'] * 60; ?>; // Convert to seconds
        
        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            document.title = `${minutes}:${seconds.toString().padStart(2, '0')} - Quiz`;
            
            if (timeLeft <= 0) {
                alert('Time is up! Submitting quiz...');
                document.querySelector('form').submit();
            }
            timeLeft--;
        }
        
        setInterval(updateTimer, 1000);
    </script>
</body>
</html>