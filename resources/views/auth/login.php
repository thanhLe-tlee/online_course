<?php
$page_title = 'Login';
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

                <!-- Login Card -->
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <a class="navbar-brand coursera-brand">EduVN</a>
                            <p class="text-muted">Log in to your account</p>
                        </div>

                        <!-- Login Form -->
                        <form method="POST" action="<?php echo route_url('auth/login'); ?>" novalidate>
                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control border-start-0" 
                                           id="email" 
                                           name="email" 
                                           placeholder="your@email.com"
                                           autocomplete="email"
                                           required>
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control border-start-0" 
                                           id="password" 
                                           name="password" 
                                           placeholder="••••••••"
                                           autocomplete="current-password"
                                           required>
                                </div>
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>
                                <a href="<?php echo route_url('auth/forgot-password'); ?>" class="text-decoration-none">
                                    Forgot password?
                                </a>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold mb-3">
                                Log In
                            </button>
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

                        <!-- Sign Up Link -->
                        <div class="text-center">
                            <p class="text-muted">
                                Don't have an account? 
                                <a href="<?php echo route_url('auth/register'); ?>" class="text-decoration-none fw-bold">
                                    Create new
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

<?php
include VIEWS_PATH . '/layouts/footer.php';
?>
