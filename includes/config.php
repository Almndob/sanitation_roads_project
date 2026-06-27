<?php
/**
 * Database Configuration and Connection
 * Sanitation and Roads Reporting System
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sanitation_roads_db');

// Site Configuration
define('SITE_NAME', 'Sanitation and Roads Reporting System');
define('SITE_URL', 'http://localhost:82/sanitation_roads_project');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Helper function to check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

/**
 * Helper function to check if user is admin
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Helper function to get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Helper function to get current user role
 */
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? 'guest';
}

/**
 * Helper function to sanitize input
 */
function sanitizeInput($input) {
    global $conn;
    return $conn->real_escape_string(trim($input));
}

/**
 * Helper function to redirect
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Helper function to set flash message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type, // 'success', 'error', 'warning', 'info'
        'message' => $message
    ];
}

/**
 * Helper function to get and clear flash message
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Helper function to format date
 */
function formatDate($date) {
    return date('M d, Y H:i', strtotime($date));
}

/**
 * Helper function to get status badge color
 */
function getStatusColor($status) {
    switch ($status) {
        case 'Under Review':
            return 'warning'; // Yellow
        case 'In Progress':
            return 'info'; // Blue
        case 'Resolved':
            return 'success'; // Green
        case 'Rejected':
            return 'danger'; // Red
        default:
            return 'secondary';
    }
}

/**
 * Helper function to get issue type icon
 */
function getIssueTypeIcon($type) {
    switch ($type) {
        case 'Sanitation':
            return '🧹';
        case 'Lighting':
            return '💡';
        case 'Roads':
            return '🛣️';
        case 'Other':
            return '📋';
        default:
            return '📌';
    }
}
?>
