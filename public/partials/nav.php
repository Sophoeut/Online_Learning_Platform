<?php
// Get current user if logged in
$current_user = null;
if (function_exists('isLoggedIn') && isLoggedIn()) {
    $current_user = getCurrentUser();
}

// Get current page for active nav highlighting
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'index') ? 'active' : ''; ?>" href="/index.php">Home</a>
                </li>
                
                <?php if ($current_user): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'dashboard') ? 'active' : ''; ?>" href="/dashboard.php">Dashboard</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_dir === 'courses') ? 'active' : ''; ?>" href="/courses/list.php">Courses</a>
                    </li>
                    
                    <?php if ($current_user['role'] === 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page === 'my-courses') ? 'active' : ''; ?>" href="/enrollments/my-courses.php">My Courses</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_dir === 'quizzes') ? 'active' : ''; ?>" href="/quizzes/list.php">Quizzes</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_dir === 'progress') ? 'active' : ''; ?>" href="/progress/track.php">Progress</a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($current_user['role'] === 'instructor' || $current_user['role'] === 'admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="instructorDropdown" role="button" data-bs-toggle="dropdown">
                                Instructor
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/courses/create.php">Create Course</a></li>
                                <li><a class="dropdown-item" href="/quizzes/create.php">Create Quiz</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/courses/list.php">My Courses</a></li>
                                <li><a class="dropdown-item" href="/quizzes/list.php">My Quizzes</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($current_user['role'] === 'admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                                Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Manage Users</a></li>
                                <li><a class="dropdown-item" href="#">System Settings</a></li>
                                <li><a class="dropdown-item" href="#">Reports</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            
            <?php if ($current_user): ?>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <?php echo htmlspecialchars($current_user['name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>