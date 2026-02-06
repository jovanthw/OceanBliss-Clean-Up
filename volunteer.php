<?php
session_start();

// Initialize message variable for success/error notifications
$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'signup_success') {
        $message = '<p class="success-message">Thank you for signing up! We\'ll be in touch.</p>';
    } elseif ($_GET['status'] == 'apply_success') {
        $message = '<p class="success-message">Your application has been received!</p>';
    } elseif ($_GET['status'] == 'volunteer_success') {
        $message = '<p class="success-message">Thanks for volunteering! Details sent to your email.</p>';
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
    <title>Volunteer With Ocean Bliss</title>
    <link rel="stylesheet" href="volunteer.css"> 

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

    <div class="volunteer-page-container">
        <h1>Volunteer With Ocean Bliss</h1>
        <p class="intro-text">Be the change. Join others to protect and restore our oceans.</p>

        <?php echo $message; // Display success/error messages ?>

        <div class="opportunity-cards-container">

            <div class="opportunity-card">
                <h2>Reef Monitoring Team</h2>
                <p class="description">Help document coral reef health. Great for divers and marine enthusiasts.</p>
                <p class="details">
                    <strong>Date:</strong> September 14, 2025<br>
                    <strong>Location:</strong> Pulau Redang
                </p>
                <a href="volunteer_action.php?action=signup&opportunity=reef" class="btn btn-primary">Sign Up</a>
            </div>

            <div class="opportunity-card">
                <h2>Eco Ambassador Program</h2>
                <p class="description">Lead school talks and online campaigns about ocean awareness.</p>
                <p class="details">
                    <strong>Date:</strong> Ongoing<br>
                    <strong>Location:</strong> Oncal Schools
                </p>
                <a href="volunteer_action.php?action=apply&opportunity=ambassador" class="btn btn-primary">Apply</a>
            </div>

            <div class="opportunity-card">
                <h2>Event Helper: KL Cleanup Drive</h2>
                <p class="description">Help with setup, registration, and logistics at major beach events.</p>
                <p class="details">
                    <strong>Date:</strong> October 5, 2025<br>
                    <strong>Location:</strong> Bagan Lalangb
                </p>
                <a href="volunteer_action.php?action=volunteer&opportunity=cleanup" class="btn btn-primary">Volunteer</a>
            </div>

        </div>

        <div class="back-to-home-section">
            <a href="index.php" class="back-to-home-link">&leftarrow; Back to Home</a>
        </div>
    </div>

</body>
</html>