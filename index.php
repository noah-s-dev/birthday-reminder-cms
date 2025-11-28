<?php
/**
 * Index Page
 * Birthday Reminder CMS
 */

require_once 'config/config.php';

// Redirect based on login status
if (is_logged_in()) {
    redirect('dashboard.php');
} else {
    redirect('login.php');
}
?>

