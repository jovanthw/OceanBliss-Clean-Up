<?php
session_start();

// In a real application, you'd handle form submission and database insertion here.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get and sanitize input
    $title = htmlspecialchars(trim($_POST['title']));
    $date = htmlspecialchars(trim($_POST['date']));
    $description = htmlspecialchars(trim($_POST['description']));

    // 2. Basic Validation
    if (empty($title) || empty($date) || empty($description)) {
        header("Location: add_event.php?status=error&message=empty_fields");
        exit();
    }

    // --- SIMULATE DATABASE INSERTION ---
    // In a real scenario, you would connect to your DB and insert this data.
    // E.g., INSERT INTO events (title, date, description) VALUES (:title, :date, :description);

    // After successful insertion:
    header("Location: events.php?status=add_success"); // Redirect back to events page with success message
    exit();
}

// Message handling for the form page itself
$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'error' && $_GET['message'] == 'empty_fields') {
        $message = '<p class="error-message">All fields are required.</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Event - Ocean Bliss</title>
    <link rel="stylesheet" href="events.css"> </head>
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
                    <li><a href="volunteer.php">Volunteer</a></li>
                    <li><a href="login_register.php">Sign In</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="events-page-container">
        <h1 class="page-title">Add New Event</h1>
        <?php echo $message; ?>
        <form action="add_event.php" method="POST" class="event-form">
            <div class="form-group">
                <label for="title">Event Title</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-add-event">Create Event</button>
            <a href="events.php" class="btn btn-cancel">Cancel</a>
        </form>
    </div>

</body>
</html>