<?php
/**
 * Main Configuration File
 * Birthday Reminder CMS
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Birthday Reminder CMS');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/birthday-reminder-cms');
define('BASE_PATH', '/birthday-reminder-cms');

// Security settings
define('HASH_ALGO', PASSWORD_DEFAULT);
define('SESSION_TIMEOUT', 3600); // 1 hour

// Email settings (for future email notifications)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('FROM_EMAIL', 'noreply@birthdayreminder.com');
define('FROM_NAME', 'Birthday Reminder');

// Timezone
date_default_timezone_set('UTC');

// Include database configuration
require_once __DIR__ . '/database.php';

/**
 * Utility Functions
 */

/**
 * Sanitize input data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Redirect to login if not authenticated
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Redirect function
 */
function redirect($url) {
    // Relative URLs work fine with current directory structure
    // Absolute URLs (http:// or https://) are used as-is
    header('Location: ' . $url);
    exit();
}

/**
 * Format date for display
 */
function format_date($date, $format = 'M j, Y') {
    return date($format, strtotime($date));
}

/**
 * Calculate age from birth date
 */
function calculate_age($birth_date) {
    $today = new DateTime();
    $birth = new DateTime($birth_date);
    return $today->diff($birth)->y;
}

/**
 * Get next birthday date
 */
function get_next_birthday($birth_date) {
    $today = new DateTime();
    $current_year = $today->format('Y');
    $birth_month_day = date('m-d', strtotime($birth_date));
    
    $next_birthday = new DateTime($current_year . '-' . $birth_month_day);
    
    // If birthday has passed this year, get next year's birthday
    if ($next_birthday < $today) {
        $next_birthday->modify('+1 year');
    }
    
    return $next_birthday;
}

/**
 * Calculate days until birthday
 */
function days_until_birthday($birth_date) {
    $today = new DateTime();
    $next_birthday = get_next_birthday($birth_date);
    return $today->diff($next_birthday)->days;
}

/**
 * Display flash messages
 */
function display_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        echo "<div class='alert alert-{$type}'>{$message}</div>";
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }
}

/**
 * Set flash message
 */
function set_flash_message($message, $type = 'info') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}
?>

