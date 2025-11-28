<?php
/**
 * Dashboard Page
 * Birthday Reminder CMS
 */

require_once 'config/config.php';
require_once 'includes/User.php';
require_once 'includes/Birthday.php';

// Require login
require_login();

$user = new User();
$current_user = $user->getCurrentUser();

$birthday = new Birthday();
$stats = $birthday->getStats($_SESSION['user_id']);
$upcoming_birthdays = $birthday->getUpcoming($_SESSION['user_id'], 30);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <h2><?php echo APP_NAME; ?></h2>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="birthdays.php" class="nav-link">Birthdays</a>
                <a href="profile.php" class="nav-link">Profile</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Welcome, <?php echo htmlspecialchars($current_user['first_name']); ?>!</h1>
            <p>Manage your birthday reminders and never miss an important date.</p>
        </div>

        <?php display_flash_message(); ?>

        <!-- Birthday Alerts -->
        <?php 
        $today_birthdays = array_filter($upcoming_birthdays, function($bday) {
            return $bday['days_until'] == 0;
        });
        $urgent_birthdays = array_filter($upcoming_birthdays, function($bday) {
            return $bday['days_until'] > 0 && $bday['days_until'] <= 3;
        });
        ?>

        <?php if (!empty($today_birthdays)): ?>
            <div class="alert alert-birthday">
                <h3>🎉 Birthday Today!</h3>
                <?php foreach ($today_birthdays as $bday): ?>
                    <p><strong><?php echo htmlspecialchars($bday['name']); ?></strong> is celebrating their birthday today!</p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($urgent_birthdays)): ?>
            <div class="alert alert-warning">
                <h3>⏰ Upcoming Birthdays</h3>
                <?php foreach ($urgent_birthdays as $bday): ?>
                    <p><strong><?php echo htmlspecialchars($bday['name']); ?></strong>'s birthday is in <?php echo $bday['days_until']; ?> day<?php echo $bday['days_until'] > 1 ? 's' : ''; ?>!</p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Quick Stats</h3>
                </div>
                <div class="card-body">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $stats['total']; ?></span>
                        <span class="stat-label">Total Birthdays</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $stats['this_month']; ?></span>
                        <span class="stat-label">This Month</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $stats['next_7_days']; ?></span>
                        <span class="stat-label">Next 7 Days</span>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Upcoming Birthdays (Next 30 Days)</h3>
                    <a href="birthdays.php" class="btn btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($upcoming_birthdays)): ?>
                        <p class="text-muted">No upcoming birthdays in the next 30 days. <a href="add_birthday.php">Add your first birthday</a>!</p>
                    <?php else: ?>
                        <div class="upcoming-list">
                            <?php foreach (array_slice($upcoming_birthdays, 0, 5) as $bday): ?>
                                <div class="upcoming-item">
                                    <div class="upcoming-info">
                                        <strong><?php echo htmlspecialchars($bday['name']); ?></strong>
                                        <span class="upcoming-date">
                                            <?php 
                                            if ($bday['days_until'] == 0) {
                                                echo 'Today!';
                                            } elseif ($bday['days_until'] == 1) {
                                                echo 'Tomorrow';
                                            } else {
                                                echo 'In ' . $bday['days_until'] . ' days';
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <div class="upcoming-age">
                                        Turning <?php echo calculate_age($bday['birth_date']) + 1; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <?php if (count($upcoming_birthdays) > 5): ?>
                                <div class="upcoming-more">
                                    <a href="birthdays.php">View <?php echo count($upcoming_birthdays) - 5; ?> more...</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="action-buttons">
                        <a href="add_birthday.php" class="btn btn-primary">Add Birthday</a>
                        <a href="birthdays.php" class="btn btn-secondary">View All Birthdays</a>
                        <a href="search.php" class="btn btn-secondary">Search Birthdays</a>
                        <a href="profile.php" class="btn btn-secondary">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Copyright Footer -->
        <div class="copyright-footer">
            <div>
                <span>© 2025 .  </span>
                <span class="text-muted">Developed by </span>
                <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

