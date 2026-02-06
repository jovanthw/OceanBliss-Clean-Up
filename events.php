<?php
session_start();

$events = [
    [
        'id' => 1, 
        'title' => 'Beach Clean-Up',
        'date' => 'April 20, 2024',
        'description' => 'A clean-up at the local beach to help remove plastic waste and debris.'
    ],
    [
        'id' => 2, 
        'title' => 'Marine Conservation Campaign',
        'date' => 'May 5, 2024',
        'description' => 'A campaign aimed at raising awareness about marine conservation and protect ocean ecosystems.'
    ],
    [
        'id' => 3, 
        'title' => 'Coastal Restoration Project',
        'date' => 'June 15, 2024',
        'description' => 'Project planting native vegetation along the coast to restore habitats.'
    ],
];

// Basic Server-side Search (Example)
// This logic would filter the $events array based on the 'search' query
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = htmlspecialchars(trim($_GET['search']));
    $filtered_events = [];
    foreach ($events as $event) {
        // Search in title or description
        if (stripos($event['title'], $search_query) !== false || stripos($event['description'], $search_query) !== false) {
            $filtered_events[] = $event;
        }
    }
    $events = $filtered_events; // Use filtered events
}


// Initialize a message variable for success/error notifications
$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'add_success') {
        $message = '<p class="success-message">Event added successfully!</p>';
    } elseif ($_GET['status'] == 'edit_success') {
        $message = '<p class="success-message">Event updated successfully!</p>';
    } elseif ($_GET['status'] == 'delete_success') {
        $message = '<p class="success-message">Event deleted successfully!</p>';
    } elseif ($_GET['status'] == 'error') {
        $message = '<p class="error-message">An error occurred. Please try again.</p>';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Ocean Bliss</title>
    <link rel="stylesheet" href="events.css">
   </head>
<body>

    <header class="navbar">
        <div class="container">
            <div class="logo">
                <img src="images/ocean-bliss-logo.png" alt="Ocean Bliss Logo">
                <span>OCEAN BLISS</span>
            </div>
            <nav class="nav-links">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="report_issue.php">Report Issue</a></li>
<?php if (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] === 1): ?>
    <li class="active"><a href="admin_panel.php">Admin Panel</a></li>
<?php endif; ?>
                    <li><a href="volunteer.php">Volunteer</a></li>
                    <li><a href="login_register.php">Sign In</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-icon">
                </div>
        </div>
    </header>

    <div class="events-page-container">
        <div class="events-header">
            <form action="events.php" method="GET" class="filter-search-row">
                <div class="filter-search-group">
                    <button type="button" class="filter-button">FiiQ ≡</button>
                    <input type="text" name="search" class="search-input" placeholder="Search events..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="search-icon-button">
                        <img src="images/search-icon.png" alt="Search">
                    </button>
                </div>
            </form>
            <h1 class="page-title">Events</h1>
            <a href="add_event.php" class="btn-add-event">Add Event</a> </div>

        <?php echo $message; // Display success/error messages ?>

        <div class="events-list">
            <?php if (!empty($events)): ?>
                <?php foreach ($events as $event): ?>
                    <div class="event-card">
                        <div class="event-details">
                            <h2><?php echo htmlspecialchars($event['title']); ?></h2>
                            <p class="event-date"><?php echo htmlspecialchars($event['date']); ?></p>
                            <p class="event-description"><?php echo htmlspecialchars($event['description']); ?></p>
                        </div>
                                         </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No events found.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>