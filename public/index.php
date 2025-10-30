<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../src/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        body {
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
        }
        
        .hero-section {
            background: var(--primary-gradient);
            color: white;
            padding: 5rem 2rem;
            border-radius: 20px;
            margin-bottom: 3rem;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.5); opacity: 0.8; }
        }
        
        .hero-section h1 {
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .hero-section .lead {
            font-size: 1.25rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        .hero-buttons {
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }
        
        .btn-hero {
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .btn-hero-primary {
            background: white;
            color: #667eea;
            border: none;
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            color: #667eea;
        }
        
        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-hero-outline:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .feature-card {
            border: none;
            border-radius: 15px;
            padding: 2rem;
            height: 100%;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1.5rem;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .icon-learn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .icon-practice {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .icon-progress {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        
        .feature-card h5 {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1rem;
        }
        
        .feature-card p {
            color: #718096;
            line-height: 1.6;
        }
        
        .stats-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin: 3rem 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-label {
            color: #718096;
            font-size: 0.95rem;
            margin-top: 0.5rem;
        }
        
        .cta-section {
            background: var(--secondary-gradient);
            color: white;
            padding: 3rem 2rem;
            border-radius: 15px;
            margin: 3rem 0;
            text-align: center;
            box-shadow: 0 10px 30px rgba(245, 87, 108, 0.3);
        }
        
        .cta-section h3 {
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 3rem 1.5rem;
            }
            
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .hero-section .lead {
                font-size: 1rem;
            }
            
            .btn-hero {
                padding: 0.6rem 1.5rem;
                font-size: 1rem;
                margin: 0.5rem;
            }
            
            .feature-card {
                margin-bottom: 1.5rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'partials/header.php'; ?>
    <?php include 'partials/nav.php'; ?>
    
    <main class="container-fluid px-4 py-4">
        <!-- Hero Section -->
        <div class="hero-section text-center">
            <h1 class="display-3">Welcome to <?php echo APP_NAME; ?></h1>
            <p class="lead">Your gateway to online learning and knowledge sharing</p>
            <p class="mb-0">Discover, learn, and grow with our comprehensive learning platform</p>
            
            <div class="hero-buttons">
                <?php if (!isLoggedIn()): ?>
                    <a href="login.php" class="btn btn-hero btn-hero-primary me-2 mb-2">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                    <a href="register.php" class="btn btn-hero btn-hero-outline mb-2">
                        <i class="bi bi-person-plus"></i> Register
                    </a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn btn-hero btn-hero-primary me-2 mb-2">
                        <i class="bi bi-speedometer2"></i> Go to Dashboard
                    </a>
                    <a href="courses/list.php" class="btn btn-hero btn-hero-outline mb-2">
                        <i class="bi bi-search"></i> Browse Courses
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="row">
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Courses Available</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Expert Instructors</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Active Students</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Satisfaction Rate</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row g-4 mb-5">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <div class="feature-icon icon-learn">
                            <i class="bi bi-book"></i>
                        </div>
                        <h5 class="card-title">Learn at Your Pace</h5>
                        <p class="card-text">Access high-quality courses and lessons from expert instructors. Study anytime, anywhere, and learn at your own speed.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <div class="feature-icon icon-practice">
                            <i class="bi bi-question-circle"></i>
                        </div>
                        <h5 class="card-title">Practice & Test</h5>
                        <p class="card-text">Test your knowledge with interactive quizzes and assessments. Get instant feedback and improve your skills.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card feature-card">
                    <div class="card-body text-center">
                        <div class="feature-icon icon-progress">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h5 class="card-title">Track Progress</h5>
                        <p class="card-text">Monitor your learning journey with detailed progress tracking and achievements. Stay motivated and reach your goals.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <?php if (!isLoggedIn()): ?>
        <div class="cta-section">
            <h3>Ready to Start Your Learning Journey?</h3>
            <p class="mb-4">Join thousands of students already learning with us!</p>
            <a href="register.php" class="btn btn-light btn-lg px-5">
                <i class="bi bi-rocket-takeoff"></i> Get Started Now
            </a>
        </div>
        <?php endif; ?>
    </main>

    <?php include 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>