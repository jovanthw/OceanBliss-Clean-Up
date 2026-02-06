<?php
// admin_panel.php
session_start();
require_once 'includes/db_connect.php'; // Adjust path if necessary

// Check if user is logged in AND is an admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] !== 1) {
    header("location: admin_login.php"); // Redirect non-admins or not-logged-in users
    exit;
}

$pageTitle = "Admin Dashboard - Ocean Bliss";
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
        .admin-dashboard-widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .widget-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
                                <li class="active"><a href="admin_panel.php">Admin Panel</a></li> <?php endif; ?>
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
                <li class="active"><a href="admin_panel.php">Dashboard</a></li>
                <li><a href="admin_events.php">Manage Events</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <h2>Welcome to the Admin Dashboard, <?php echo htmlspecialchars($_SESSION["email"]); ?>!</h2>
            <p>Use the navigation on the left to manage the website content.</p>

            <div class="admin-dashboard-widgets">
                <div class="widget-card">
                    <h3>Total Users</h3>
                    <?php
                    $sql_users = "SELECT COUNT(id) AS total_users FROM users";
                    $result_users = mysqli_query($link, $sql_users);
                    $row_users = mysqli_fetch_assoc($result_users);
                    echo "<p style='font-size: 2em; font-weight: bold;'>" . $row_users['total_users'] . "</p>";
                    ?>
                </div>
                               <div class="widget-card">
                    <h3>New Issues Reported</h3>
                    <p style='font-size: 2em; font-weight: bold;'>0</p> </div>
                </div>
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