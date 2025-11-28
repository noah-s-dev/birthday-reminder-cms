<?php
/**
 * Logout Script
 * Birthday Reminder CMS
 */

require_once 'config/config.php';
require_once 'includes/User.php';

// Check if user is logged in
if (is_logged_in()) {
    $user = new User();
    $result = $user->logout();
    
    set_flash_message($result['message'], 'success');
}

// Redirect to login page
redirect('login.php');
?>

