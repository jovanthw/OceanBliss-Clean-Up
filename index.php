<?php
session_start();
$pageTitle = "Home - Ocean Bliss"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Ocean Bliss'; ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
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

    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1>Supporting Marine Conservation</h1>
                <p>Join us in protecting ocean-ecosystems through educational content, real-time incident reporting, and engaging clean-up events and volunteer opportunities.</p>
                <a class="btn-hero" href="events.php" >Get Started</a>
            </div>
            <div class="hero-image">
                <img src="images/marine-conservation-illustration.png" alt="Marine life illustration">
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="images/icon-lightbulb.png" alt="Learn Icon">
                </div>
                <h3>Learn About the Issues</h3>
                <p>Read interactive content on marine pollution, overfishing, habitat loss, and more.</p>
            </div>
            <div class="feature-item report-incident-item">
                <div class="feature-icon">
                    <img src="images/icon-warning.png" alt="Report Icon">
                </div>
                <h3>Report Incidents</h3>
                <p>Help document pollution and illegal activities in real-time to aid in marine protection.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="images/icon-handshake.png" alt="Volunteer Icon">
                </div>
                <h3>Volunteer with Us</h3>
                <p>Discover local clean-up events and other ways to contribute to ocean conservation.</p>
            </div>
       </div>
    </section>

    </body>


     <footer>
        <div class="footer-content container">
            <div class="footer-column">
                <h3>About Ocean Bliss</h3>
                <ul>
                    <li><a href="#">Our Mission</a></li>
                    <li><a href="#">Our Team</a></li>
                    <li><a href="#">Newsroom</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Get Involved</h3>
                <ul>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="volunteer.php">Volunteer</a></li>
                    <li><a href="report_issue.php">Report an Issue</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Resources</h3>
                <ul>
                    <li><a href="#">Learn & Explore</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Donate</a></li>
                    <li><a href="#">Partnerships</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom container">
            <p class="copyright">&copy; <?php echo date("Y"); ?> Ocean Bliss. All rights reserved.</p>
            <p class="tagline">Protecting our oceans, one wave at a time.</p>
            </div>
    </footer>

</body>
</html>
