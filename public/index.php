<?php
/**
 * Main Application Entry Point
 * Front Controller - Routes all requests through here
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include configuration
require_once __DIR__ . '/../config/constants.php';

// Include core classes
require_once CORE_PATH . '/Database.php';
require_once CORE_PATH . '/Controller.php';
require_once CORE_PATH . '/Router.php';

// Include shared view helpers
require_once APP_PATH . '/helpers/view_helpers.php';

// Create router instance and dispatch request
$router = new Router();
$router->dispatch();
?>