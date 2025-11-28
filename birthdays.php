<?php
/**
 * Birthdays Listing Page
 * Birthday Reminder CMS
 */

require_once 'config/config.php';
require_once 'includes/User.php';
require_once 'includes/Birthday.php';

// Require login
require_login();

$birthday = new Birthday();
$birthdays = $birthday->getAllByUser($_SESSION['user_id']);

$user = new User();
$current_user = $user->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthdays - <?php echo APP_NAME; ?></title>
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
                <a href="birthdays.php" class="nav-link active">Birthdays</a>
                <a href="profile.php" class="nav-link">Profile</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>My Birthdays</h1>
            <div class="page-actions">
                <a href="add_birthday.php" class="btn btn-primary">Add Birthday</a>
            </div>
        </div>

        <?php display_flash_message(); ?>

        <?php if (empty($birthdays)): ?>
            <div class="empty-state">
                <div class="empty-icon">🎂</div>
                <h3>No birthdays yet</h3>
                <p>Start by adding your first birthday reminder!</p>
                <a href="add_birthday.php" class="btn btn-primary">Add Your First Birthday</a>
            </div>
        <?php else: ?>
            <div class="birthdays-grid">
                <?php foreach ($birthdays as $bday): ?>
                    <div class="birthday-card">
                        <div class="birthday-header">
                            <h3><?php echo htmlspecialchars($bday['name']); ?></h3>
                            <div class="birthday-actions">
                                <a href="edit_birthday.php?id=<?php echo $bday['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <a href="delete_birthday.php?id=<?php echo $bday['id']; ?>" class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this birthday?')">Delete</a>
                            </div>
                        </div>
                        
                        <div class="birthday-info">
                            <div class="info-item">
                                <strong>Birth Date:</strong> 
                                <?php echo format_date($bday['birth_date']); ?>
                                (Age: <?php echo calculate_age($bday['birth_date']); ?>)
                            </div>
                            
                            <div class="info-item">
                                <strong>Next Birthday:</strong> 
                                <?php 
                                $days_until = days_until_birthday($bday['birth_date']);
                                if ($days_until == 0) {
                                    echo '<span class="birthday-today">Today! 🎉</span>';
                                } else {
                                    echo "In {$days_until} days (" . format_date(get_next_birthday($bday['birth_date'])->format('Y-m-d')) . ")";
                                }
                                ?>
                            </div>

                            <?php if (!empty($bday['relationship'])): ?>
                                <div class="info-item">
                                    <strong>Relationship:</strong> <?php echo htmlspecialchars($bday['relationship']); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($bday['email'])): ?>
                                <div class="info-item">
                                    <strong>Email:</strong> 
                                    <a href="mailto:<?php echo htmlspecialchars($bday['email']); ?>">
                                        <?php echo htmlspecialchars($bday['email']); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($bday['phone'])): ?>
                                <div class="info-item">
                                    <strong>Phone:</strong> 
                                    <a href="tel:<?php echo htmlspecialchars($bday['phone']); ?>">
                                        <?php echo htmlspecialchars($bday['phone']); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($bday['notes'])): ?>
                                <div class="info-item">
                                    <strong>Notes:</strong> <?php echo htmlspecialchars($bday['notes']); ?>
                                </div>
                            <?php endif; ?>

                            <div class="info-item">
                                <strong>Reminder:</strong> <?php echo $bday['reminder_days_before']; ?> days before
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

