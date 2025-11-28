<?php
/**
 * Add Birthday Page
 * Birthday Reminder CMS
 */

require_once 'config/config.php';
require_once 'includes/User.php';
require_once 'includes/Birthday.php';

// Require login
require_login();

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

    $birthday = new Birthday();
    $result = $birthday->add($_SESSION['user_id'], $name, $birth_date, $email, $phone, $notes, $relationship, $reminder_days_before);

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
    <title>Add Birthday - <?php echo APP_NAME; ?></title>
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
            <h1>Add New Birthday</h1>
            <p>Add a birthday to your reminder list</p>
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
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="birth_date">Birth Date *</label>
                        <input type="date" id="birth_date" name="birth_date" required 
                               value="<?php echo isset($_POST['birth_date']) ? htmlspecialchars($_POST['birth_date']) : ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="relationship">Relationship</label>
                        <select id="relationship" name="relationship">
                            <option value="">Select relationship</option>
                            <option value="Family" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Family') ? 'selected' : ''; ?>>Family</option>
                            <option value="Friend" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Friend') ? 'selected' : ''; ?>>Friend</option>
                            <option value="Colleague" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Colleague') ? 'selected' : ''; ?>>Colleague</option>
                            <option value="Acquaintance" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Acquaintance') ? 'selected' : ''; ?>>Acquaintance</option>
                            <option value="Other" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="reminder_days_before">Remind me (days before)</label>
                        <select id="reminder_days_before" name="reminder_days_before">
                            <option value="1" <?php echo (isset($_POST['reminder_days_before']) && $_POST['reminder_days_before'] == '1') ? 'selected' : ''; ?>>1 day</option>
                            <option value="3" <?php echo (isset($_POST['reminder_days_before']) && $_POST['reminder_days_before'] == '3') ? 'selected' : ''; ?>>3 days</option>
                            <option value="7" <?php echo (isset($_POST['reminder_days_before']) && $_POST['reminder_days_before'] == '7') ? 'selected' : 'selected'; ?>>7 days</option>
                            <option value="14" <?php echo (isset($_POST['reminder_days_before']) && $_POST['reminder_days_before'] == '14') ? 'selected' : ''; ?>>14 days</option>
                            <option value="30" <?php echo (isset($_POST['reminder_days_before']) && $_POST['reminder_days_before'] == '30') ? 'selected' : ''; ?>>30 days</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Any additional notes about this person..."><?php echo isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''; ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Birthday</button>
                    <a href="birthdays.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

