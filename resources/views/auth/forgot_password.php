<?php
$page_title = 'Reset Password';
include VIEWS_PATH . '/layouts/header.php';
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
                            <i class="fas fa-key text-primary" style="font-size: 2.5rem;"></i>
                            <h2 class="mt-3 fw-bold">Reset Your Password</h2>
                            <p class="text-muted">Enter your email and new password to reset it immediately</p>
                        </div>

                        <!-- Reset Password Form -->
                        <form method="POST" action="<?php echo route_url('auth/forgot-password'); ?>" novalidate>
                            <!-- Email Field -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control border-start-0 <?php echo isset($_SESSION['reset_errors']['email']) ? 'is-invalid' : ''; ?>" 
                                           id="email" 
                                           name="email" 
                                           placeholder="your@email.com"
                                           value="<?php echo isset($_SESSION['reset_email']) ? htmlspecialchars($_SESSION['reset_email']) : ''; ?>"
                                           autocomplete="email"
                                           required>
                                </div>
                                <?php if (isset($_SESSION['reset_errors']['email'])): ?>
                                    <small class="form-text text-danger d-block mt-2">
                                        <?php echo htmlspecialchars($_SESSION['reset_errors']['email']); ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- New Password Field -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control border-start-0 <?php echo isset($_SESSION['reset_errors']['password']) ? 'is-invalid' : ''; ?>" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Enter new password"
                                           required>
                                </div>
                                <?php if (isset($_SESSION['reset_errors']['password'])): ?>
                                    <small class="form-text text-danger d-block mt-2">
                                        <?php echo htmlspecialchars($_SESSION['reset_errors']['password']); ?>
                                    </small>
                                <?php else: ?>
                                    <small class="form-text text-muted d-block mt-2">
                                        Minimum 8 characters with uppercase, lowercase, and number.
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- Confirm Password Field -->
                            <div class="mb-4">
                                <label for="password_confirm" class="form-label fw-bold">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control border-start-0 <?php echo isset($_SESSION['reset_errors']['password_confirm']) ? 'is-invalid' : ''; ?>" 
                                           id="password_confirm" 
                                           name="password_confirm" 
                                           placeholder="Confirm new password"
                                           required>
                                </div>
                                <?php if (isset($_SESSION['reset_errors']['password_confirm'])): ?>
                                    <small class="form-text text-danger d-block mt-2">
                                        <?php echo htmlspecialchars($_SESSION['reset_errors']['password_confirm']); ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold mb-3">
                                <i class="fas fa-check me-2"></i>Reset Password
                            </button>

                            <!-- Back to Login Link -->
                            <div class="text-center">
                                <a href="<?php echo route_url('auth/login'); ?>" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-4 p-3 bg-light rounded">
                    <p class="text-muted small mb-0">
                        <i class="fas fa-shield-alt text-success me-2"></i>
                        <strong>Your account is secure.</strong> Reset your password immediately without email verification.
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
// Clear session errors after displaying
if (isset($_SESSION['reset_errors'])) {
    unset($_SESSION['reset_errors']);
}
if (isset($_SESSION['reset_email'])) {
    unset($_SESSION['reset_email']);
}
include VIEWS_PATH . '/layouts/footer.php';
?>
