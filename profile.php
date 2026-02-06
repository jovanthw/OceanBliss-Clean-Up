<?php
session_start();
require_once 'includes/db_connect.php';

// Check if the user is logged in, if not then redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login_register.php?action=login");
    exit;
}

$pageTitle = "User Profile - Ocean Bliss";
$user_email = $_SESSION["email"];
$user_id = $_SESSION["id"];

// Fetch user details from database (optional, but good practice)
$name = ""; // Assuming you don't have a name field, modify if you do
$sql_user = "SELECT email, created_at FROM users WHERE id = ?";
if ($stmt_user = mysqli_prepare($link, $sql_user)) {
    mysqli_stmt_bind_param($stmt_user, "i", $user_id);
    mysqli_stmt_execute($stmt_user);
    mysqli_stmt_bind_result($stmt_user, $fetched_email, $created_at);
    mysqli_stmt_fetch($stmt_user);
    mysqli_stmt_close($stmt_user);
}

// Fetch events the user has volunteered for
$volunteered_events = [];
$sql_volunteered = "SELECT e.title, e.event_date, e.location FROM events e JOIN event_volunteers ev ON e.id = ev.event_id WHERE ev.user_id = ? ORDER BY e.event_date DESC";
if ($stmt_volunteered = mysqli_prepare($link, $sql_volunteered)) {
    mysqli_stmt_bind_param($stmt_volunteered, "i", $user_id);
    mysqli_stmt_execute($stmt_volunteered);
    mysqli_stmt_store_result($stmt_volunteered);
    mysqli_stmt_bind_result($stmt_volunteered, $event_title, $event_date, $event_location);
    while (mysqli_stmt_fetch($stmt_volunteered)) {
        $volunteered_events[] = ['title' => $event_title, 'date' => $event_date, 'location' => $event_location];
    }
    mysqli_stmt_close($stmt_volunteered);
}
mysqli_close($link);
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
        .profile-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 30px auto;
            text-align: left;
        }
        .profile-card h2 {
            text-align: center;
            color: #007bff;
            margin-bottom: 20px;
        }
        .profile-info p {
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        .profile-info strong {
            color: #333;
        }
        .volunteered-events ul {
            list-style: none;
            padding: 0;
        }
        .volunteered-events li {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            padding: 10px 15px;
            margin-bottom: 8px;
            border-radius: 5px;
        }
        .volunteered-events li span {
            font-weight: bold;
            color: #007bff;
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
                                <li><a href="admin_panel.php">Admin Panel</a></li>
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

    <main>
        <div class="container">
            <div class="profile-card">
                <h2>Your Profile</h2>
                <div class="profile-info">
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
                    <p><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($created_at)); ?></p>
                    <?php if (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] === 1): ?>
                        <p><strong>Role:</strong> Administrator</p>
                    <?php else: ?>
                        <p><strong>Role:</strong> Volunteer</p>
                    <?php endif; ?>
                </div>

                <div class="volunteered-events" style="margin-top: 30px;">
                    <h3>Events You've Volunteered For:</h3>
                    <?php if (!empty($volunteered_events)): ?>
                        <ul>
                            <?php foreach ($volunteered_events as $event): ?>
                                <li>
                                    <span><?php echo htmlspecialchars($event['title']); ?></span> (<?php echo date('F j, Y', strtotime($event['date'])); ?>) - <?php echo htmlspecialchars($event['location']); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>You haven't volunteered for any events yet. Check out our <a href="events.php">upcoming events</a>!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container footer-content">
            <div class="footer-column">
                <h3>About Ocean Bliss</h3>
                <ul>
                    <li><a href="about.php">Our Mission</a></li>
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
                    <li><a href="#">Donate</a></li>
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