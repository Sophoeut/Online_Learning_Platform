<footer class="bg-dark text-white mt-5">
    <div class="container py-4">
        <div class="row">
            <div class="col-md-4">
                <h5><?php echo APP_NAME; ?></h5>
                <p class="text-muted">Your gateway to online learning and knowledge sharing.</p>
            </div>
            <div class="col-md-2">
                <h6>Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="/index.php" class="text-muted text-decoration-none">Home</a></li>
                    <li><a href="/courses/list.php" class="text-muted text-decoration-none">Courses</a></li>
                    <?php if (function_exists('isLoggedIn') && !isLoggedIn()): ?>
                        <li><a href="/login.php" class="text-muted text-decoration-none">Login</a></li>
                        <li><a href="/register.php" class="text-muted text-decoration-none">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Support</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-muted text-decoration-none">Help Center</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Contact Us</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">FAQ</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Legal</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-muted text-decoration-none">Privacy Policy</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Terms of Service</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
        
        <hr class="my-4">
        
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="text-muted mb-0">&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-end">
                <small class="text-muted">
                    <?php if (defined('APP_ENV') && APP_ENV === 'development'): ?>
                        <span class="badge bg-warning">Development Mode</span>
                    <?php endif; ?>
                </small>
            </div>
        </div>
    </div>
</footer>