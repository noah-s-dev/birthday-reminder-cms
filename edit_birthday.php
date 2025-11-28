<?php
/**
 * Edit Birthday Page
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
$birthday_data = $birthday->getById($birthday_id, $_SESSION['user_id']);

if (!$birthday_data) {
    set_flash_message('Birthday not found.', 'error');
    redirect('birthdays.php');
}

$error_message = '';
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize_input($_POST['name']);
    $birth_date = sanitize_input($_POST['birth_date']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $relationship = sanitize_input($_POST['relationship']);
    $notes = sanitize_input($_POST['notes']);
    $reminder_days_before = (int)$_POST['reminder_days_before'];

    $result = $birthday->update($birthday_id, $_SESSION['user_id'], $name, $birth_date, $email, $phone, $notes, $relationship, $reminder_days_before);

    if ($result['success']) {
        set_flash_message($result['message'], 'success');
        redirect('birthdays.php');
    } else {
        $error_message = $result['message'];
    }
}

$user = new User();
$current_user = $user->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Birthday - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2><?php echo APP_NAME; ?></h2>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="birthdays.php" class="nav-link">Birthdays</a>
                <a href="profile.php" class="nav-link">Profile</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Edit Birthday</h1>
            <p>Update birthday information for <?php echo htmlspecialchars($birthday_data['name']); ?></p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="" class="birthday-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($birthday_data['name']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="birth_date">Birth Date *</label>
                        <input type="date" id="birth_date" name="birth_date" required 
                               value="<?php echo isset($_POST['birth_date']) ? htmlspecialchars($_POST['birth_date']) : htmlspecialchars($birthday_data['birth_date']); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($birthday_data['email']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : htmlspecialchars($birthday_data['phone']); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="relationship">Relationship</label>
                        <select id="relationship" name="relationship">
                            <option value="">Select relationship</option>
                            <?php 
                            $current_relationship = isset($_POST['relationship']) ? $_POST['relationship'] : $birthday_data['relationship'];
                            $relationships = ['Family', 'Friend', 'Colleague', 'Acquaintance', 'Other'];
                            foreach ($relationships as $rel): 
                            ?>
                                <option value="<?php echo $rel; ?>" <?php echo ($current_relationship == $rel) ? 'selected' : ''; ?>>
                                    <?php echo $rel; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="reminder_days_before">Remind me (days before)</label>
                        <select id="reminder_days_before" name="reminder_days_before">
                            <?php 
                            $current_reminder = isset($_POST['reminder_days_before']) ? $_POST['reminder_days_before'] : $birthday_data['reminder_days_before'];
                            $reminder_options = [1 => '1 day', 3 => '3 days', 7 => '7 days', 14 => '14 days', 30 => '30 days'];
                            foreach ($reminder_options as $value => $label): 
                            ?>
                                <option value="<?php echo $value; ?>" <?php echo ($current_reminder == $value) ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Any additional notes about this person..."><?php echo isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : htmlspecialchars($birthday_data['notes']); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Birthday</button>
                    <a href="birthdays.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

