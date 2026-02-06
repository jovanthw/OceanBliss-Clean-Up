<?php
session_start();

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get and sanitize input
    $issue_type = htmlspecialchars(trim($_POST['issue_type']));
    $location = htmlspecialchars(trim($_POST['location']));
    $date = htmlspecialchars(trim($_POST['date']));
    $description = htmlspecialchars(trim($_POST['description']));

    // 2. Basic Server-Side Validation
    if (empty($issue_type) || empty($location) || empty($date) || empty($description)) {
        header("Location: report_issue.php?status=error&message=empty_fields");
        exit();
    }

    // --- SIMULATE DATABASE INTERACTION ---
    // In a real application, this is where you would:
    // 1. Connect to your database.
    // 2. Prepare and execute a SQL query to insert the report data.
    //    Example (pseudo-code): INSERT INTO reports (issue_type, location, date, description, submission_time) VALUES (:issue_type, :location, :date, :description, NOW());
    // 3. Handle potential database errors.

    // For this example, we'll just simulate success
    // In a real scenario, after successfully inserting into the DB:
    header("Location: report_issue.php?status=success"); // Redirect back to report page with success message
    exit();

} else {
    // If someone tries to access this script directly without a POST request
    header("Location: report_issue.php?status=error&message=invalid_access");
    exit();
}
?>