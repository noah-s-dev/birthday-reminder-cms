<?php
/**
 * Search and Filter Page
 * Birthday Reminder CMS
 */

require_once 'config/config.php';
require_once 'includes/User.php';
require_once 'includes/Birthday.php';

// Require login
require_login();

$birthday = new Birthday();
$search_results = [];
$search_performed = false;

// Handle search
if ($_SERVER['REQUEST_METHOD'] == 'GET' && (isset($_GET['search']) || isset($_GET['month']))) {
    $search_term = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
    $month = isset($_GET['month']) ? (int)$_GET['month'] : null;
    
    if (!empty($search_term) || $month) {
        $search_results = $birthday->search($_SESSION['user_id'], $search_term, $month);
        $search_performed = true;
    }
}

$user = new User();
$current_user = $user->getCurrentUser();

// Get months for filter dropdown
$months = [
    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Birthdays - <?php echo APP_NAME; ?></title>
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
            <h1>Search Birthdays</h1>
            <p>Find birthdays by name or filter by month</p>
        </div>

        <!-- Search Form -->
        <div class="search-container">
            <form method="GET" action="" class="search-form">
                <div class="search-row">
                    <div class="search-group">
                        <label for="search">Search by Name</label>
                        <input type="text" id="search" name="search" placeholder="Enter name, relationship, or notes..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>

                    <div class="search-group">
                        <label for="month">Filter by Month</label>
                        <select id="month" name="month">
                            <option value="">All Months</option>
                            <?php foreach ($months as $num => $name): ?>
                                <option value="<?php echo $num; ?>" 
                                        <?php echo (isset($_GET['month']) && $_GET['month'] == $num) ? 'selected' : ''; ?>>
                                    <?php echo $name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="search-actions">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="search.php" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Search Results -->
        <?php if ($search_performed): ?>
            <div class="search-results">
                <div class="results-header">
                    <h3>Search Results</h3>
                    <span class="results-count"><?php echo count($search_results); ?> result(s) found</span>
                </div>

                <?php if (empty($search_results)): ?>
                    <div class="no-results">
                        <div class="no-results-icon">🔍</div>
                        <h4>No birthdays found</h4>
                        <p>Try adjusting your search criteria or <a href="add_birthday.php">add a new birthday</a>.</p>
                    </div>
                <?php else: ?>
                    <div class="results-grid">
                        <?php foreach ($search_results as $bday): ?>
                            <div class="result-card">
                                <div class="result-header">
                                    <h4><?php echo htmlspecialchars($bday['name']); ?></h4>
                                    <div class="result-actions">
                                        <a href="edit_birthday.php?id=<?php echo $bday['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                    </div>
                                </div>
                                
                                <div class="result-info">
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
                                            echo "In {$days_until} days";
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
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Quick Filters -->
            <div class="quick-filters">
                <h3>Quick Filters</h3>
                <div class="filter-buttons">
                    <?php foreach ($months as $num => $name): ?>
                        <a href="search.php?month=<?php echo $num; ?>" class="filter-btn">
                            <?php echo $name; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Search Tips -->
            <div class="search-tips">
                <h3>Search Tips</h3>
                <ul>
                    <li>Search by name to find specific people</li>
                    <li>Use relationship terms like "family", "friend", or "colleague"</li>
                    <li>Filter by month to see all birthdays in a specific month</li>
                    <li>Combine search terms and month filters for more precise results</li>
                    <li>Search in notes to find people by additional information you've added</li>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

