<?php
session_start();

// Initialize message variable
$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $message = '<p class="success-message">Your report has been submitted successfully!</p>';
    } elseif ($_GET['status'] == 'error') {
        $error_type = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : 'unknown_error';
        if ($error_type == 'empty_fields') {
            $message = '<p class="error-message">All fields are required. Please fill them out.</p>';
        } elseif ($error_type == 'invalid_access') {
            $message = '<p class="error-message">Invalid access to the report processing page.</p>';
        } else {
            $message = '<p class="error-message">An error occurred while submitting your report. Please try again.</p>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report an Issue - Ocean Bliss</title>
    <link rel="stylesheet" href="report_issue.css"> </head>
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
        </div>
    </header>

    <div class="report-page-container">
        <h1>Report an Issue</h1>
        <p class="intro-text">Use the form below to report ocean-related environmental issues you have encountered.</p>

        <?php echo $message; // Display success/error messages ?>

        <form action="process_report.php" method="POST" class="report-form">
            <div class="form-group">
                <label for="issue-type">Issue Type</label>
                <select id="issue-type" name="issue_type" required>
                    <option value="">Select type</option>
                    <option value="pollution">Pollution (Plastic, Oil Spill, Chemical)</option>
                    <option value="illegal_fishing">Illegal Fishing/Poaching</option>
                    <option value="habitat_destruction">Habitat Destruction (Coral, Mangrove)</option>
                    <option value="wildlife_distress">Wildlife in Distress (Injured, Stranded)</option>
                    <option value="other">Other Environmental Concern</option>
                </select>
            </div>
            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" placeholder="e.g., Beach name, Coordinates" required>
            </div>
            <div class="form-group date-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>
                </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="7" placeholder="Provide details about the issue..." required></textarea>
            </div>
            <button type="submit" class="btn btn-submit">Submit</button>
        </form>
    </div>

</body>
</html>