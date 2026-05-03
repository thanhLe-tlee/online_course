<?php
$page_title = 'Reset Password';
include VIEWS_PATH . '/layouts/header.php';

// Get errors if any
$reset_errors = isset($_SESSION['reset_errors']) ? $_SESSION['reset_errors'] : [];
unset($_SESSION['reset_errors']);
?>

<main class="min-vh-100">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-5">
                <!-- Flash Message -->
                <?php if (isset($flash) && $flash): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($flash['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Reset Password Card -->
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-lock text-primary" style="font-size: 2.5rem;"></i>
                            <h2 class="mt-3 fw-bold">Create New Password</h2>
                            <p class="text-muted">
                                Resetting password for: <strong><?php echo htmlspecialchars($email); ?></strong>
                            </p>
                        </div>

                        <!-- Reset Password Form -->
                        <form method="POST" action="<?php echo route_url('auth/reset-password', ['token' => $token]); ?>" novalidate>
                            <!-- New Password Field -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-bold">New Password</label>
                                <input type="password" 
                                       class="form-control <?php echo isset($reset_errors['password']) ? 'is-invalid' : ''; ?>" 
                                       id="password" 
                                       name="password" 
                                       placeholder="••••••••"
                                       required>
                                <?php if (isset($reset_errors['password'])): ?>
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($reset_errors['password']); ?>
                                    </div>
                                <?php endif; ?>
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="fas fa-info-circle me-1"></i>Password requirements:
                                    <ul class="mt-2 mb-0 ps-3">
                                        <li>At least 8 characters</li>
                                        <li>One uppercase letter (A-Z)</li>
                                        <li>One lowercase letter (a-z)</li>
                                        <li>One number (0-9)</li>
                                    </ul>
                                </small>
                            </div>

                            <!-- Confirm Password Field -->
                            <div class="mb-4">
                                <label for="password_confirm" class="form-label fw-bold">Confirm Password</label>
                                <input type="password" 
                                       class="form-control <?php echo isset($reset_errors['password_confirm']) ? 'is-invalid' : ''; ?>" 
                                       id="password_confirm" 
                                       name="password_confirm" 
                                       placeholder="••••••••"
                                       required>
                                <?php if (isset($reset_errors['password_confirm'])): ?>
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($reset_errors['password_confirm']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Password Strength Indicator -->
                            <div class="mb-4">
                                <small class="text-muted">Password Strength:</small>
                                <div class="progress mt-1" style="height: 5px;">
                                    <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold mb-3">
                                <i class="fas fa-check me-2"></i>Update Password
                            </button>

                            <!-- Back to Login Link -->
                            <div class="text-center">
                                <a href="<?php echo route_url('auth/login'); ?>" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Login
                                </a>
                            </div>
                        </form>

                        <!-- Security Notice -->
                        <div class="alert alert-warning alert-sm mt-3" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <small>
                                <strong>Security reminder:</strong> Never share your password with anyone. 
                                We will never ask you for your password via email.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-4 p-3 bg-light rounded">
                    <p class="text-muted small mb-0">
                        <i class="fas fa-shield-alt text-success me-2"></i>
                        <strong>Your account is secure.</strong> This password reset link expires in 1 hour.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Password Strength JavaScript -->
<script>
document.getElementById('password')?.addEventListener('input', function() {
    const password = this.value;
    let strength = 0;
    
    if (password.length >= 8) strength += 20;
    if (password.length >= 12) strength += 10;
    if (/[a-z]/.test(password)) strength += 15;
    if (/[A-Z]/.test(password)) strength += 15;
    if (/[0-9]/.test(password)) strength += 20;
    if (/[^a-zA-Z0-9]/.test(password)) strength += 20;
    
    const strengthBar = document.getElementById('passwordStrength');
    strengthBar.style.width = strength + '%';
    
    if (strength < 30) {
        strengthBar.className = 'progress-bar bg-danger';
    } else if (strength < 60) {
        strengthBar.className = 'progress-bar bg-warning';
    } else if (strength < 80) {
        strengthBar.className = 'progress-bar bg-info';
    } else {
        strengthBar.className = 'progress-bar bg-success';
    }
});
</script>

<?php
include VIEWS_PATH . '/layouts/footer.php';
?>
