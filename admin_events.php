<?php
// admin_events.php
session_start();
require_once 'includes/db_connect.php'; 

// Check if user is logged in AND is an admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] !== 1) {
    header("location: admin_login.php"); // Redirect non-admins or not-logged-in users
    exit;
}

$pageTitle = "Manage Events - Admin Panel";

// Initialize variables for add form
$title = $description = $date = $location = "";
$title_err = $date_err = $location_err = "";
$success_message = "";

// Handle Add Event Submission (only add, as edit/delete are separate files)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_event'])) {
    // Validate title
    if (empty(trim($_POST["title"]))) {
        $title_err = "Please enter an event title.";
    } else {
        $title = trim($_POST["title"]);
    }

    // Validate event date
    if (empty(trim($_POST["date"]))) {
        $date_err = "Please enter an event date.";
    } else {
        $date = trim($_POST["date"]);
    }

    // Validate location
    if (empty(trim($_POST["location"]))) {
        $location_err = "Please enter an event location.";
    } else {
        $location = trim($_POST["location"]);
    }

    $description = trim($_POST["description"]); // Description can be empty

    // Check input errors before inserting into database
    if (empty($title_err) && empty($date_err) && empty($location_err)) {
        // Insert new event
        $sql = "INSERT INTO events (title, description, date, location) VALUES (?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssss", $param_title, $param_description, $param_date, $param_location);
            $param_title = $title;
            $param_description = $description;
            $param_date = $date;
            $param_location = $location;
            if (mysqli_stmt_execute($stmt)) {
                $success_message = "Event added successfully.";
                // Clear form after successful insertion
                $title = $description = $date = $location = "";
            } else {
                echo "Error adding event: " . mysqli_error($link);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Fetch all events for listing
$events = [];
$sql_fetch_events = "SELECT id, title, description, date, location FROM events ORDER BY date DESC";
if ($result = mysqli_query($link, $sql_fetch_events)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $events[] = $row;
    }
    mysqli_free_result($result);
} else {
    echo "Error fetching events: " . mysqli_error($link);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .admin-sidebar {
            width: 250px;
            float: left;
            padding: 20px;
            background-color: #f4f4f4;
            min-height: calc(100vh - 150px);
        }
        .admin-sidebar ul {
            list-style: none;
            padding: 0;
        }
        .admin-sidebar ul li a {
            display: block;
            padding: 10px 0;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #eee;
        }
        .admin-sidebar ul li a:hover,
        .admin-sidebar ul li.active a {
            color: #007bff;
        }
        .admin-content {
            margin-left: 270px;
            padding: 20px;
        }
        .admin-content h2 {
            margin-top: 0;
        }
        .event-management-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .event-management-table th,
        .event-management-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .event-management-table th {
            background-color: #f2f2f2;
        }
        .event-management-table .actions a {
            margin-right: 5px;
            text-decoration: none;
            color: #007bff;
        }
        .event-management-table .actions a:hover {
            text-decoration: underline;
        }
        .add-edit-form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .add-edit-form .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .add-edit-form .form-control {
            width: calc(100% - 10px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .add-edit-form textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }
        .add-edit-form .btn-submit {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .add-edit-form .btn-submit:hover {
            background-color: #0056b3;
        }
        .error-message {
            color: red;
            margin-top: 5px;
            font-size: 0.9em;
        }
        .success-message {
            color: green;
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo">
                    <img src="images/ocean-bliss-logo.png" alt="Ocean Bliss Logo">
                    <span>Ocean Bliss</span>
                </a>
                <div class="nav-links">
                    <ul>
                        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>"><a href="index.php">Home</a></li>
                        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'events.php') ? 'active' : ''; ?>"><a href="events.php">Events</a></li>
                        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'volunteer.php') ? 'active' : ''; ?>"><a href="volunteer.php">Volunteer</a></li>
                        <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'report_issue.php') ? 'active' : ''; ?>"><a href="report_issue.php">Report Issue</a></li>
                        
                        <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                            <?php if (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] === 1): ?>
                                <li class="active"><a href="admin_panel.php">Admin Panel</a></li>
                            <?php endif; ?>
                            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'profile.php') ? 'active' : ''; ?>"><a href="profile.php">Profile</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'login_register.php' && (!isset($_GET['action']) || $_GET['action'] == 'login')) ? 'active' : ''; ?>"><a href="login_register.php?action=login">Login</a></li>
                            <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'login_register.php' && isset($_GET['action']) && $_GET['action'] == 'register') ? 'active' : ''; ?>"><a href="login_register.php?action=register">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="mobile-menu-icon">
                    <span>&#9776;</span>
                </div>
            </div>
        </nav>
    </header>

    <div class="container" style="display: flow-root;">
        <aside class="admin-sidebar">
            <h3>Admin Navigation</h3>
            <ul>
                <li><a href="admin_panel.php">Dashboard</a></li>
                <li class="active"><a href="admin_events.php">Manage Events</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <h2>Add New Event</h2>
            <?php if (!empty($success_message)): ?>
                <div class="success-message"><?php echo $success_message; ?></div>
            <?php endif; ?>
            <div class="add-edit-form">
                <form action="admin_events.php" method="post">
                    <div class="form-group">
                        <label for="title">Event Title</label>
                        <input type="text" name="title" id="title" class="form-control <?php echo (!empty($title_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($title); ?>" required>
                        <span class="error-message"><?php echo $title_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control"><?php echo htmlspecialchars($description); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" name="date" id="date" class="form-control <?php echo (!empty($date_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($date); ?>" required>
                        <span class="error-message"><?php echo $date_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" name="location" id="location" class="form-control <?php echo (!empty($location_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($location); ?>" required>
                        <span class="error-message"><?php echo $location_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" name="submit_event" class="btn-submit" value="Add Event">
                    </div>
                </form>
            </div>

            <h2>All Events</h2>
            <?php if (!empty($events)): ?>
            <table class="event-management-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($event['id']); ?></td>
                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                        <td><?php echo htmlspecialchars($event['date']); ?></td>
                        <td><?php echo htmlspecialchars($event['location']); ?></td>
                        <td class="actions">
                            <a href="edit_event.php?id=<?php echo $event['id']; ?>">Edit</a> |
                            <a href="delete_event.php?id=<?php echo $event['id']; ?>" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>No events found. Add a new event above!</p>
            <?php endif; ?>
        </main>
    </div>

    <footer>
        <div class="container footer-content">
            <div class="footer-column">
                <h3>About Ocean Bliss</h3>
                <ul>
                    <li><a href="#">Our Mission</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Partners</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Get Involved</h3>
                <ul>
                    <li><a href="volunteer.php">Volunteer</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="report_issue.php">Report an Issue</a></li>
                    
                </ul>
            </div>
            <div class="footer-column">
                <h3>Resources</h3>
                <ul>
                    <li><a href="#">Educational Materials</a></li>
                    <li><a href="#">Marine Life Guide</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Us</h3>
                <ul>
                    <li>Email: info@oceanbliss.org</li>
                    <li>Phone: +123 456 7890</li>
                    <li>Address: 123 Ocean Drive, Coastal City</li>
                </ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <p class="copyright">&copy; <?php echo date("Y"); ?> Ocean Bliss. All rights reserved.</p>
            <p class="tagline">Protecting our oceans, one wave at a time.</p>
        </div>
    </footer>
</body>
</html>
<?php mysqli_close($link); ?>