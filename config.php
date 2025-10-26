<?php
// Configuration file for Free Fire Account Store

// Database configuration - use environment variables for security
define('DB_HOST', getenv('DB_HOST') ?: 'sql105.byethost15.com');
define('DB_USER', getenv('DB_USER') ?: 'b15_40251191');
define('DB_PASS', getenv('DB_PASS') ?: 'Pangkey2005?');
define('DB_NAME', getenv('DB_NAME') ?: 'b15_40251191_xyra_database');

// Site configuration
define('SITE_NAME', getenv('SITE_NAME') ?: 'Xyra FF Store');
define('SITE_URL', getenv('SITE_URL') ?: 'http://localhost:5000');

// Upload configuration
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security functions
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

function check_admin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
        header('Location: index.php');
        exit();
    }
}

// Format currency to IDR
function format_idr($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// Create upload directory if not exists
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
?>
