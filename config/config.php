<?php
// General configuration settings for the House Brokerage System

// Prevent direct access to this file
if (!defined('ACCESS')) {
    define('ACCESS', true);
} else {
    die('Direct access not allowed');
}

// Session configuration (must come before any session_start())
session_set_cookie_params([
    'lifetime' => 3600, // 1 hour session
    'path' => '/',
    'httponly' => true,
]);

// Site-wide constants
define('SITE_NAME', 'House Brokerage System');
define('BASE_URL', 'http://localhost/house-brokerage-system'); // Adjust based on your server
define('DEBUG_MODE', true); // Set to false in production

// File paths
define('ASSETS_PATH', BASE_URL . '/assets');
define('IMAGES_PATH', ASSETS_PATH . '/images');

// Error reporting based on debug mode
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone setting
date_default_timezone_set('UTC');
?>