<?php
/**
 * Database Configuration
 * This file contains the PDO-based database connection configuration
 * 
 * For development: Create a .env file in project root for sensitive data
 * For production: Use environment variables instead of hardcoding
 */

// Database credentials (use environment variables in production)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'online_course_db');
define('DB_CHARSET', 'utf8mb4');

/**
 * Note: Database.php in core/ folder handles the actual PDO connection
 * This file is for configuration constants only
 * 
 * Usage in Database.php:
 * $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
 * $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
 */

// Optional: Connection error logging
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', PROJECT_ROOT . '/logs/database_errors.log');
?>
 
