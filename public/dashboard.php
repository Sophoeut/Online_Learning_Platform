<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/middleware.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
if (!$user) {
    // If user not found, logout and redirect to login
    logout();
    header('Location: login.php');
    exit;
}
$role = $user['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .dashboard-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .dashboard-card .card-body {
            padding: 2rem;
        }
        .dashboard-card .icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .role-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: inline-block;
            margin-top: 0.5rem;
        }
        .quick-stats {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .stat-item {
            text-align: center;
            padding: 1rem;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .welcome-section {
                padding: 1.5rem;
            }
            .dashboard-card .card-body {
                padding: 1.5rem;
            }
            .stat-number {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'partials/header.php'; ?>
    <?php include 'partials/nav.php'; ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">Welcome back, <?php echo htmlspecialchars($user['name']); ?>! 👋</h1>
                    <p class="mb-0 opacity-75">Here's what's happening with your learning today</p>
                    <span class="role-badge">
                        <i class="bi bi-person-badge"></i> <?php echo ucfirst($role); ?>
                    </span>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <p class="mb-1"><i class="bi bi-calendar3"></i> <?php echo date('l, F j, Y'); ?></p>
                    <p class="mb-0"><i class="bi bi-clock"></i> <?php echo date('g:i A'); ?></p>
                </div>
            </div>
        </div>

        <?php if ($role === 'admin'): ?>
            <!-- Admin Dashboard -->
            <div class="quick-stats mb-4">
                <h5 class="mb-3"><i class="bi bi-bar-chart-fill"></i> System Overview</h5>
                <div class="row">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Total Courses</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Active Students</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Enrollments</div>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="mb-3">Quick Actions</h5>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-primary bg-opacity-10 text-primary mx-auto">
                                <i class="bi bi-people"></i>
                            </div>
                            <h5 class="card-title">Users</h5>
                            <p class="card-text text-muted small">Manage system users</p>
                            <a href="#" class="btn btn-primary btn-sm">Manage Users</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-success bg-opacity-10 text-success mx-auto">
                                <i class="bi bi-book"></i>
                            </div>
                            <h5 class="card-title">All Courses</h5>
                            <p class="card-text text-muted small">Manage all courses</p>
                            <a href="courses/list.php" class="btn btn-success btn-sm">View Courses</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-info bg-opacity-10 text-info mx-auto">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <h5 class="card-title">Reports</h5>
                            <p class="card-text text-muted small">View system reports</p>
                            <a href="#" class="btn btn-info btn-sm">View Reports</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-warning bg-opacity-10 text-warning mx-auto">
                                <i class="bi bi-gear"></i>
                            </div>
                            <h5 class="card-title">Settings</h5>
                            <p class="card-text text-muted small">System configuration</p>
                            <a href="#" class="btn btn-warning btn-sm">Settings</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($role === 'instructor'): ?>
            <!-- Instructor Dashboard -->
            <div class="quick-stats mb-4">
                <h5 class="mb-3"><i class="bi bi-graph-up"></i> Your Teaching Stats</h5>
                <div class="row">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">My Courses</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Total Students</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Active Quizzes</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Avg Rating</div>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="mb-3">Quick Actions</h5>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-primary bg-opacity-10 text-primary mx-auto">
                                <i class="bi bi-book"></i>
                            </div>
                            <h5 class="card-title">My Courses</h5>
                            <p class="card-text text-muted small">Manage your courses</p>
                            <a href="courses/list.php" class="btn btn-primary btn-sm">View Courses</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-success bg-opacity-10 text-success mx-auto">
                                <i class="bi bi-plus-circle"></i>
                            </div>
                            <h5 class="card-title">Create Course</h5>
                            <p class="card-text text-muted small">Add new course</p>
                            <a href="courses/create.php" class="btn btn-success btn-sm">Create</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-info bg-opacity-10 text-info mx-auto">
                                <i class="bi bi-question-circle"></i>
                            </div>
                            <h5 class="card-title">Quizzes</h5>
                            <p class="card-text text-muted small">Manage quizzes</p>
                            <a href="quizzes/list.php" class="btn btn-info btn-sm">View Quizzes</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-warning bg-opacity-10 text-warning mx-auto">
                                <i class="bi bi-people"></i>
                            </div>
                            <h5 class="card-title">Students</h5>
                            <p class="card-text text-muted small">View student progress</p>
                            <a href="#" class="btn btn-warning btn-sm">View Students</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($role === 'student'): ?>
            <!-- Student Dashboard -->
            <div class="quick-stats mb-4">
                <h5 class="mb-3"><i class="bi bi-mortarboard"></i> Your Learning Progress</h5>
                <div class="row">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Enrolled Courses</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Completed</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0%</div>
                            <div class="stat-label">Avg Progress</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Certificates</div>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="mb-3">Quick Actions</h5>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-primary bg-opacity-10 text-primary mx-auto">
                                <i class="bi bi-search"></i>
                            </div>
                            <h5 class="card-title">Browse Courses</h5>
                            <p class="card-text text-muted small">Find new courses</p>
                            <a href="courses/list.php" class="btn btn-primary btn-sm">Browse</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-success bg-opacity-10 text-success mx-auto">
                                <i class="bi bi-book"></i>
                            </div>
                            <h5 class="card-title">My Courses</h5>
                            <p class="card-text text-muted small">Continue learning</p>
                            <a href="enrollments/my-courses.php" class="btn btn-success btn-sm">My Courses</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-info bg-opacity-10 text-info mx-auto">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h5 class="card-title">Progress</h5>
                            <p class="card-text text-muted small">Track your progress</p>
                            <a href="progress/track.php" class="btn btn-info btn-sm">View Progress</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <div class="icon-wrapper bg-warning bg-opacity-10 text-warning mx-auto">
                                <i class="bi bi-award"></i>
                            </div>
                            <h5 class="card-title">Quiz Results</h5>
                            <p class="card-text text-muted small">View your results</p>
                            <a href="quizzes/results.php" class="btn btn-warning btn-sm">Results</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>