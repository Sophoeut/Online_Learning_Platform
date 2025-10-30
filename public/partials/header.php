<?php
// Get current user if logged in
$current_user = null;
if (function_exists('isLoggedIn') && isLoggedIn()) {
    $current_user = getCurrentUser();
}
?>
<header class="bg-primary text-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center py-3">
            <div>
                <h4 class="mb-0">
                    <a href="/index.php" class="text-white text-decoration-none"><?php echo APP_NAME; ?></a>
                </h4>
            </div>
            <div>
                <?php if ($current_user): ?>
                    <span class="me-3">Welcome, <?php echo htmlspecialchars($current_user['name']); ?>!</span>
                    <span class="badge bg-light text-primary me-3"><?php echo ucfirst($current_user['role']); ?></span>
                    <a href="/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                <?php else: ?>
                    <a href="/login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                    <a href="/register.php" class="btn btn-light btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>