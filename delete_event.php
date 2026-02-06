<?php
// 1. Include database connection file
require_once 'includes/db_connect.php'; 

// For debugging: display all errors (REMOVE THESE LINES IN PRODUCTION!) 🚨
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Check if the 'id' parameter is present in the URL and is a valid number
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $event_id = $_GET['id'];

    // 3. Prepare the DELETE statement
    // No change needed here as 'id' column name isn't affected.
    $sql = "DELETE FROM events WHERE id = ?";

    if ($link && $stmt = $link->prepare($sql)) {
        $stmt->bind_param("i", $event_id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                // Event deleted successfully
                // You might not want to echo directly if redirecting immediately
            } else {
                // No event found with the given ID
            }
            // Redirect back to the events list page after deletion
            header("Location: events.php?message=deleted"); // Or admin_events.php if that's the source
            exit(); 
        } else {
            echo "Error executing statement: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement or database connection invalid: " . ($link ? $link->error : "Connection object is null/false");
    }
} else {
    echo "Invalid or missing event ID.";
}

// 7. Close database connection
if (isset($link) && $link instanceof mysqli) {
    $link->close();
}
?>