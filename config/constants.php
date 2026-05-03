<?php
/**
 * Application Configuration and Constants
 */

// Define Base URL (update this according to your environment)
define('BASE_URL', 'http://localhost:8000');

// Load .env for local development (php -S does not load it automatically)
$projectRoot = dirname(__FILE__, 2);
$envPath = $projectRoot . '/.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }

        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $name = trim($parts[0]);
        $value = trim($parts[1]);

        if ($value !== '' && (
            ($value[0] === '"' && substr($value, -1) === '"') ||
            ($value[0] === "'" && substr($value, -1) === "'")
        )) {
            $value = substr($value, 1, -1);
        }

        if ($name !== '') {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }
    }
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'online_course_db');
define('DB_CHARSET', 'utf8mb4');

// Google OAuth (Sandbox/Test client ID)
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: 'YOUR_GOOGLE_CLIENT_ID');
define('GOOGLE_CA_BUNDLE', getenv('GOOGLE_CA_BUNDLE') ?: '');
define('GOOGLE_DISABLE_SSL_VERIFY', filter_var(getenv('GOOGLE_DISABLE_SSL_VERIFY'), FILTER_VALIDATE_BOOLEAN));

// Application Settings
define('APP_NAME', 'EduVN');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // 'development', 'production', 'staging'

// Paths
define('PROJECT_ROOT', $projectRoot);
define('APP_PATH', PROJECT_ROOT . '/app');
define('CONFIG_PATH', PROJECT_ROOT . '/config');
define('VIEWS_PATH', PROJECT_ROOT . '/resources/views');
define('MODELS_PATH', APP_PATH . '/models');
define('CONTROLLERS_PATH', APP_PATH . '/controllers');
define('CORE_PATH', PROJECT_ROOT . '/core');
define('PUBLIC_PATH', PROJECT_ROOT . '/public');
define('RESOURCES_PATH', PROJECT_ROOT . '/resources');
define('COMPONENTS_PATH', PROJECT_ROOT . '/components/');
define('STORAGE_PATH', PROJECT_ROOT . '/storage');

function route_url($path = '', array $params = [])
{
    $normalized = ltrim($path, '/');
    $query = $params ? http_build_query($params) : '';
    $base = rtrim(BASE_URL, '/');

    $encodedPath = '';
    if ($normalized !== '') {
        $segments = explode('/', $normalized);
        $segments = array_map('rawurlencode', $segments);
        $encodedPath = implode('/', $segments);
    }

    if ($normalized === '') {
        $url = $base . '/';
        if ($query !== '') {
            $url .= '?' . $query;
        }
        return $url;
    }

    if (php_sapi_name() === 'cli-server') {
        $url = $base . '/index.php?url=' . $encodedPath;
        if ($query !== '') {
            $url .= '&' . $query;
        }
        return $url;
    }

    $url = $base . '/' . $normalized;
    if ($query !== '') {
        $url .= '?' . $query;
    }
    return $url;
}

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);

// Pagination
define('ITEMS_PER_PAGE', 12);

// Error Reporting (set to 0 in production)
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}

// Enable Output Buffering
ob_start();
?>
