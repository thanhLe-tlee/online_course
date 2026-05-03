<?php
$page_title = 'Register';
include VIEWS_PATH . '/layouts/header.php';

// Get errors and previous email if any
$register_errors = isset($_SESSION['register_errors']) ? $_SESSION['register_errors'] : [];
$register_email = isset($_SESSION['register_email']) ? $_SESSION['register_email'] : '';

// Clear session data
unset($_SESSION['register_errors']);
unset($_SESSION['register_email']);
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

                <!-- Registration Card -->
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <a class="navbar-brand coursera-brand">EduVN</a>
                            <p class="text-muted">Join our learning community today</p>
                        </div>

                        <!-- Registration Form -->
                        <form method="POST" action="<?php echo route_url('auth/register'); ?>" novalidate>
                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <input type="email" 
                                       class="form-control <?php echo isset($register_errors['email']) ? 'is-invalid' : ''; ?>" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo htmlspecialchars($register_email); ?>"
                                       placeholder="your@email.com"
                                       required>
                                <?php if (isset($register_errors['email'])): ?>
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($register_errors['email']); ?>
                                    </div>
                                <?php endif; ?>
                                <small class="form-text text-muted">We'll never share your email with anyone else.</small>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <input type="password" 
                                       class="form-control <?php echo isset($register_errors['password']) ? 'is-invalid' : ''; ?>" 
                                       id="password" 
                                       name="password" 
                                       placeholder="••••••••"
                                       required>
                                <?php if (isset($register_errors['password'])): ?>
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($register_errors['password']); ?>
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
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label fw-bold">Confirm Password</label>
                                <input type="password" 
                                       class="form-control <?php echo isset($register_errors['password_confirm']) ? 'is-invalid' : ''; ?>" 
                                       id="password_confirm" 
                                       name="password_confirm" 
                                       placeholder="••••••••"
                                       required>
                                <?php if (isset($register_errors['password_confirm'])): ?>
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($register_errors['password_confirm']); ?>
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
                                Sign Up
                            </button>

                            <!-- Terms Agreement -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and 
                                    <a href="#" class="text-decoration-none">Privacy Policy</a>
                                </label>
                            </div>
                        </form>

                        <!-- Divider -->
                        <div class="text-center my-3">
                            <small class="text-muted">OR</small>
                        </div>

                        <!-- Google Sign-In -->
                        <div id="g_id_onload"
                             data-client_id="<?php echo htmlspecialchars(GOOGLE_CLIENT_ID); ?>"
                             data-callback="handleGoogleCredential"
                             data-auto_prompt="false">
                        </div>
                        <div class="d-flex justify-content-center mb-3">
                            <div class="g_id_signin"
                                 data-type="standard"
                                 data-size="large"
                                 data-theme="outline"
                                 data-text="continue_with"
                                 data-shape="pill"
                                 data-width="360">
                            </div>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center mt-4">
                            <p class="text-muted">
                                Already have an account? 
                                <a href="<?php echo route_url('auth/login'); ?>" class="text-decoration-none fw-bold">
                                    Log in here
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://accounts.google.com/gsi/client" async defer></script>
<script>
function handleGoogleCredential(response) {
    fetch('<?php echo route_url('auth/google'); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ credential: response.credential })
    })
        .then(function (res) {
            return res.json();
        })
        .then(function (data) {
            if (data && data.success && data.redirect) {
                window.location.href = data.redirect;
                return;
            }
            if (data && data.message) {
                alert(data.message);
            }
        })
        .catch(function () {
            alert('Google sign-in failed. Please try again.');
        });
}
</script>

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
