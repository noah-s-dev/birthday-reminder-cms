<?php
/**
 * Delete Birthday Script
 * Birthday Reminder CMS
 */

require_once 'config/config.php';
require_once 'includes/User.php';
require_once 'includes/Birthday.php';

// Require login
require_login();

// Get birthday ID from URL
$birthday_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$birthday_id) {
    set_flash_message('Invalid birthday ID.', 'error');
    redirect('birthdays.php');
}

$birthday = new Birthday();

// Verify the birthday belongs to the current user
$birthday_data = $birthday->getById($birthday_id, $_SESSION['user_id']);

if (!$birthday_data) {
    set_flash_message('Birthday not found.', 'error');
    redirect('birthdays.php');
}

// Delete the birthday
$result = $birthday->delete($birthday_id, $_SESSION['user_id']);

if ($result['success']) {
    set_flash_message($result['message'], 'success');
} else {
    set_flash_message($result['message'], 'error');
}

// Redirect back to birthdays page
redirect('birthdays.php');
?>

