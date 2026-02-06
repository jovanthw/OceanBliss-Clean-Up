<?php
// Include database connection file
require_once 'includes/db_connect.php'; 

// For debugging: display all errors (REMOVE THESE LINES IN PRODUCTION!) 🚨
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$event = null; 

// --- PART 1: Handle GET request (display form with existing data) ---
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $event_id = $_GET['id'];

    // Prepare a SELECT statement to fetch the event details
    // **CHANGE**: 'event_date' changed to 'date' here
    $sql = "SELECT id, title, date, location FROM events WHERE id = ?";
    
    if ($link && $stmt = $link->prepare($sql)) {
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $event = $result->fetch_assoc(); 
        } else {
            echo "Event not found with ID: " . htmlspecialchars($event_id);
            echo '<p><a href="admin_events.php">Back to Events List</a></p>'; // Changed redirect target if this is admin edit
            exit(); 
        }
        $stmt->close(); 
    } else {
        echo "Error preparing select statement: " . ($link ? $link->error : "Database connection object is null/false.");
        exit(); 
    }
} 
// --- PART 2: Handle POST request (update event data in the database) ---
else if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $event_id = $_POST['id'] ?? null; 
    $title = $_POST['title'] ?? '';
    $date = $_POST['date'] ?? ''; // This is now the 'date' column
    $location = $_POST['location'] ?? '';

    if (!empty($event_id) && is_numeric($event_id) && !empty($title) && !empty($date) && !empty($location)) {
        // Prepare an UPDATE statement
        // **CHANGE**: 'event_date = ?' changed to 'date = ?' here
        $sql = "UPDATE events SET title = ?, date = ?, location = ? WHERE id = ?";
        
        if ($link && $stmt = $link->prepare($sql)) {
            $stmt->bind_param("sssi", $title, $date, $location, $event_id); 

            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    header("Location: admin_events.php?message=updated"); // Changed redirect target if this is admin edit
                    exit(); 
                } else {
                    header("Location: admin_events.php?message=no_change"); // Changed redirect target
                    exit();
                }
            } else {
                echo "Error executing update: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error preparing update statement: " . ($link ? $link->error : "Connection object is null/false.");
        }
    } else {
        echo "Invalid input. Please ensure all required fields are filled and ID is valid.";
        echo '<p><a href="admin_events.php">Back to Events List</a></p>'; // Changed redirect target
        exit();
    }
} 
else {
    echo "No event ID specified for editing or invalid request method.";
    echo '<p><a href="admin_events.php">Back to Events List</a></p>'; // Changed redirect target
    exit();
}

// Close database connection
if (isset($link) && $link instanceof mysqli) { 
    $link->close();
}

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { max-width: 600px; width: 100%; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input[type="text"], 
        input[type="date"] {
            width: calc(100% - 22px); 
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
        .error-message, .info-message {
            color: red;
            background-color: #ffe0e0;
            border: 1px solid #ffb3b3;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .info-message {
            color: #007bff;
            background-color: #e6f7ff;
            border: 1px solid #99e6ff;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Event</h2>

        <?php if ($event): ?>
            <form action="edit_event.php" method="POST">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($event['id']); ?>">
                
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>

                <label for="date">Date:</label>
                <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($event['date']); ?>" required>

                <label for="location">Location:</label>
                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($event['location']); ?>" required>

                <button type="submit">Update Event</button>
            </form>
        <?php else: ?>
            <div class="error-message">
                <p>Could not load event data. Please ensure a valid Event ID is provided.</p>
                <p><a href="admin_events.php">Go back to Events List</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>