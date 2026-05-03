<?php
/**
 * Authentication Controller
 * Handles user registration, login, logout, and password reset
 */

class AuthController extends Controller
{
    private $userModel;
    
    public function __construct()
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Load User model
        $this->userModel = $this->model('User');
    }
    
    /**
     * Display Register Page
     */
    public function register()
    {
        // If already logged in, redirect to home
        if ($this->isLoggedIn()) {
            $this->redirect(route_url(''));
        }
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->handleRegister();
            return;
        }
        
        // Get flash message if any
        $flash = $this->getFlash();
        
        // Load register view
        $this->view('auth/register', ['flash' => $flash]);
    }
    
    /**
     * Handle Registration Form Submission
     */
    private function handleRegister()
    {
        // Get form data
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
        
        // Validate input
        $errors = $this->validateRegistration($email, $password, $password_confirm);
        
        if (!empty($errors)) {
            // Set errors and stay on register page
            $_SESSION['register_errors'] = $errors;
            $_SESSION['register_email'] = $email;
            $this->redirect(route_url('auth/register'));
            return;
        }
        
        // Prepare user data
        $userData = [
            'email' => $email,
            'password' => $password
        ];
        
        // Register user
        if ($this->userModel->register($userData)) {
            $this->setFlash('Account created successfully! Please log in.', 'success');
            $this->redirect(route_url('auth/login'));
        } else {
            $this->setFlash('Registration failed. Please try again.', 'danger');
            $this->redirect(route_url('auth/register'));
        }
    }
    
    /**
     * Validate Registration Input
     */
    private function validateRegistration($email, $password, $password_confirm)
    {
        $errors = [];
        
        // Email validation
        if (empty($email)) {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors['email'] = 'This email is already registered.';
        }
        
        // Password validation
        if (empty($password)) {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters long.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors['password'] = 'Password must contain at least one uppercase letter.';
        } elseif (!preg_match('/[a-z]/', $password)) {
            $errors['password'] = 'Password must contain at least one lowercase letter.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Password must contain at least one number.';
        }
        
        // Password confirmation validation
        if (empty($password_confirm)) {
            $errors['password_confirm'] = 'Please confirm your password.';
        } elseif ($password !== $password_confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }
        
        return $errors;
    }
    
    /**
     * Display Login Page
     */
    public function login()
    {
        // If already logged in, redirect to home
        if ($this->isLoggedIn()) {
            $this->redirect(route_url(''));
        }
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->handleLogin();
            return;
        }
        
        // Get flash message if any
        $flash = $this->getFlash();
        
        // Load login view
        $this->view('auth/login', ['flash' => $flash]);
    }
    
    /**
     * Handle Login Form Submission
     */
    private function handleLogin()
    {
        // Get form data
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        
        // Basic validation
        if (empty($email) || empty($password)) {
            $this->setFlash('Email and password are required.', 'danger');
            $this->redirect(route_url('auth/login'));
            return;
        }
        
        // Find user by email
        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            $this->setFlash('Invalid email or password.', 'danger');
            $this->redirect(route_url('auth/login'));
            return;
        }
        
        // Verify password
        if (!$this->userModel->verifyPassword($password, $user['password_hash'])) {
            $this->setFlash('Invalid email or password.', 'danger');
            $this->redirect(route_url('auth/login'));
            return;
        }
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = strtok($user['email'], '@') ?: 'Account';
        
        // Update last login
        $this->userModel->updateLastLogin($user['id']);
        
        // Set success message and redirect
        $this->setFlash('Welcome back, ' . htmlspecialchars($user['email']) . '!', 'success');
        $this->redirect(route_url(''));
    }

    /**
     * Handle Google Sign-In
     */
    public function google()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            return;
        }

        if (GOOGLE_CLIENT_ID === 'YOUR_GOOGLE_CLIENT_ID') {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Google Client ID is not configured.']);
            return;
        }

        $payload = json_decode(file_get_contents('php://input'), true);
        $credential = isset($payload['credential']) ? trim($payload['credential']) : '';

        if ($credential === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Missing Google credential.']);
            return;
        }

        $tokenInfoUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential);
        $tokenInfoRaw = null;
        $tokenInfoStatus = 0;
        $tokenInfoError = '';
        $disableSslVerify = defined('GOOGLE_DISABLE_SSL_VERIFY') && GOOGLE_DISABLE_SSL_VERIFY;

        if (ini_get('allow_url_fopen')) {
            $contextOptions = [
                'http' => [
                    'timeout' => 5,
                    'ignore_errors' => true,
                    'header' => "User-Agent: EduVN/1.0\r\n"
                ]
            ];
            if ($disableSslVerify) {
                $contextOptions['ssl'] = [
                    'verify_peer' => false,
                    'verify_peer_name' => false
                ];
            }
            $context = stream_context_create($contextOptions);
            $tokenInfoRaw = @file_get_contents($tokenInfoUrl, false, $context);
            if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) {
                $tokenInfoStatus = (int)$matches[1];
            }
        }

        if ($tokenInfoRaw === false || $tokenInfoRaw === null) {
            if (function_exists('curl_init')) {
                $ch = curl_init($tokenInfoUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                if ($disableSslVerify) {
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                } else {
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
                }
                curl_setopt($ch, CURLOPT_USERAGENT, 'EduVN/1.0');
                if (!$disableSslVerify && GOOGLE_CA_BUNDLE !== '' && is_file(GOOGLE_CA_BUNDLE)) {
                    curl_setopt($ch, CURLOPT_CAINFO, GOOGLE_CA_BUNDLE);
                }
                $tokenInfoRaw = curl_exec($ch);
                if ($tokenInfoRaw === false) {
                    $tokenInfoError = curl_error($ch);
                }
                $tokenInfoStatus = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
                curl_close($ch);
            } else {
                $tokenInfoError = 'allow_url_fopen disabled and cURL not available.';
            }
        }

        if ($tokenInfoRaw === false || $tokenInfoRaw === null) {
            http_response_code(502);
            $message = 'Unable to verify Google token.';
            if (APP_ENV === 'development' && $tokenInfoError !== '') {
                $message .= ' ' . $tokenInfoError;
            }
            echo json_encode(['success' => false, 'message' => $message]);
            return;
        }

        if ($tokenInfoStatus && $tokenInfoStatus !== 200) {
            $tokenInfo = json_decode($tokenInfoRaw, true);
            $errorMessage = 'Invalid Google token.';
            if (is_array($tokenInfo) && !empty($tokenInfo['error_description'])) {
                $errorMessage = $tokenInfo['error_description'];
            }
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => $errorMessage]);
            return;
        }

        $tokenInfo = json_decode($tokenInfoRaw, true);
        if (!is_array($tokenInfo) || empty($tokenInfo['email']) || empty($tokenInfo['aud'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Invalid Google token.']);
            return;
        }

        if (!hash_equals(GOOGLE_CLIENT_ID, $tokenInfo['aud'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Google token audience mismatch.']);
            return;
        }

        $email = $tokenInfo['email'];
        $displayName = '';
        if (!empty($tokenInfo['name'])) {
            $displayName = (string)$tokenInfo['name'];
        } elseif (!empty($tokenInfo['given_name'])) {
            $displayName = (string)$tokenInfo['given_name'];
        }
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            $generatedPassword = bin2hex(random_bytes(16));
            $this->userModel->register(['email' => $email, 'password' => $generatedPassword]);
            $user = $this->userModel->findByEmail($email);
        }

        if (!$user) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Unable to create user session.']);
            return;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $displayName !== '' ? $displayName : (strtok($user['email'], '@') ?: 'Account');

        $this->userModel->updateLastLogin($user['id']);

        echo json_encode(['success' => true, 'redirect' => route_url('')]);
    }
    
    /**
     * Handle Logout
     */
    public function logout()
    {
        // Destroy session
        session_destroy();
        
        // Redirect to home
        $this->setFlash('You have been logged out.', 'success');
        $this->redirect(route_url(''));
    }
    
    /**
     * Display Forgot Password Page
     */
    public function forgotPassword()
    {
        // If already logged in, redirect to home
        if ($this->isLoggedIn()) {
            $this->redirect(route_url(''));
        }
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->handleForgotPassword();
            return;
        }
        
        // Get flash message if any
        $flash = $this->getFlash();
        
        // Load forgot password view
        $this->view('auth/forgot_password', ['flash' => $flash]);
    }
    
    /**
     * Handle Forgot Password Form Submission
     */
    private function handleForgotPassword()
    {
        // Get form data
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $password_confirm = isset($_POST['password_confirm']) ? trim($_POST['password_confirm']) : '';
        
        // Validate email
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('Please enter a valid email address.', 'danger');
            $this->redirect(route_url('auth/forgot-password'));
            return;
        }
        
        // Check if user exists
        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            $this->setFlash('Email not found in our system.', 'danger');
            $this->redirect(route_url('auth/forgot-password'));
            return;
        }
        
        // Validate passwords
        $errors = $this->validatePasswordReset($password, $password_confirm);
        
        if (!empty($errors)) {
            $_SESSION['reset_errors'] = $errors;
            $_SESSION['reset_email'] = $email;
            $this->redirect(route_url('auth/forgot-password'));
            return;
        }
        
        
        // Update password directly
        if ($this->userModel->resetPassword($user['id'], $password)) {
            $this->setFlash('Password reset successfully! Please log in with your new password.', 'success');
            $this->redirect(route_url('auth/login'));
        } else {
            $this->setFlash('Password reset failed. Please try again.', 'danger');
            $this->redirect(route_url('auth/forgot-password'));
        }
    }
    
    /**
     * Validate Password Reset Input
     */
    private function validatePasswordReset($password, $password_confirm)
    {
        $errors = [];
        
        // Password validation
        if (empty($password)) {
            $errors['password'] = 'New password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters long.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors['password'] = 'Password must contain at least one uppercase letter.';
        } elseif (!preg_match('/[a-z]/', $password)) {
            $errors['password'] = 'Password must contain at least one lowercase letter.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Password must contain at least one number.';
        }
        
        // Password confirmation validation
        if (empty($password_confirm)) {
            $errors['password_confirm'] = 'Please confirm your password.';
        } elseif ($password !== $password_confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }
        
        return $errors;
    }
    
    /**
     * Display Reset Password Page
     */
    public function resetPassword()
    {
        // Get token from URL
        $token = isset($_GET['token']) ? trim($_GET['token']) : '';
        
        if (empty($token)) {
            $this->setFlash('Invalid reset link.', 'danger');
            $this->redirect(route_url('auth/login'));
            return;
        }
        
        // Find user by token
        $user = $this->userModel->findByResetToken($token);
        
        if (!$user) {
            $this->setFlash('This reset link has expired.', 'danger');
            $this->redirect(route_url('auth/forgot-password'));
            return;
        }
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->handleResetPassword($user['id']);
            return;
        }
        
        // Get flash message if any
        $flash = $this->getFlash();
        
        // Load reset password view
        $this->view('auth/reset_password', [
            'flash' => $flash,
            'token' => $token,
            'email' => $user['email']
        ]);
    }
    
    /**
     * Handle Reset Password Form Submission
     */
    private function handleResetPassword($userId)
    {
        // Get password data
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
        
        // Validate passwords
        $errors = [];
        
        if (empty($password)) {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters long.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors['password'] = 'Password must contain at least one uppercase letter.';
        } elseif (!preg_match('/[a-z]/', $password)) {
            $errors['password'] = 'Password must contain at least one lowercase letter.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Password must contain at least one number.';
        }
        
        if (empty($password_confirm)) {
            $errors['password_confirm'] = 'Please confirm your password.';
        } elseif ($password !== $password_confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }
        
        if (!empty($errors)) {
            $_SESSION['reset_errors'] = $errors;
            $this->redirect($_SERVER['REQUEST_URI']);
            return;
        }
        
        // Reset password
        if ($this->userModel->resetPassword($userId, $password)) {
            $this->setFlash('Your password has been reset. Please log in with your new password.', 'success');
            $this->redirect(route_url('auth/login'));
        } else {
            $this->setFlash('An error occurred while resetting your password.', 'danger');
            $this->redirect($_SERVER['REQUEST_URI']);
        }
    }
    
    /**
     * Send Password Reset Email
     * Note: This is a placeholder. Integrate with your email service (PHPMailer, SwiftMailer, etc.)
     */
    private function sendPasswordResetEmail($email, $resetLink)
    {
        // TODO: Implement email sending
        // Example with PHPMailer or similar
        
        error_log('Password reset link for ' . $email . ': ' . $resetLink);
    }
}
?>
