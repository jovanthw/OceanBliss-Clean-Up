<?php
session_start();
require_once 'includes/db_connect.php';

// If already logged in, redirect to index
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}

$email = $password = $confirm_password = "";
$email_err = $password_err = $confirm_password_err = $login_err = "";
$register_success = "";

// Determine if it's a login or registration attempt
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) { // Handle Login
        $action = 'login'; // Ensure action remains 'login' for error display

        // Validate email
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter email.";
        } else {
            $email = trim($_POST["email"]);
        }

        // Validate password
        if (empty(trim($_POST["password"]))) {
            $password_err = "Please enter your password.";
        } else {
            $password = trim($_POST["password"]);
        }

        // Validate credentials
        if (empty($email_err) && empty($password_err)) {
            $sql = "SELECT id, email, password, is_admin FROM users WHERE email = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = $email;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);

                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        mysqli_stmt_bind_result($stmt, $id, $email_db, $hashed_password, $is_admin_db);
                        if (mysqli_stmt_fetch($stmt)) {
                            if (password_verify($password, $hashed_password)) {
                                // Password is correct, start a new session
                                session_regenerate_id();
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["email"] = $email_db;
                                $_SESSION["is_admin"] = $is_admin_db; // Store admin status

                                header("location: index.php");
                                exit;
                            } else {
                                $login_err = "Invalid email or password.";
                            }
                        }
                    } else {
                        $login_err = "Invalid email or password.";
                    }
                } else {
                    echo "Oops! Something went wrong. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    } elseif (isset($_POST['register'])) { // Handle Registration
        $action = 'register'; // Ensure action remains 'register'

        // Validate email
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter an email.";
        } else {
            // Check if email is already taken
            $sql = "SELECT id FROM users WHERE email = ?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = trim($_POST["email"]);
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        $email_err = "This email is already registered.";
                    } else {
                        $email = trim($_POST["email"]);
                    }
                } else {
                    echo "Oops! Something went wrong. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            }
        }

        // Validate password
        if (empty(trim($_POST["password"]))) {
            $password_err = "Please enter a password.";
        } elseif (strlen(trim($_POST["password"])) < 6) {
            $password_err = "Password must have at least 6 characters.";
        } else {
            $password = trim($_POST["password"]);
        }

        // Validate confirm password
        if (empty(trim($_POST["confirm_password"]))) {
            $confirm_password_err = "Please confirm password.";
        } else {
            $confirm_password = trim($_POST["confirm_password"]);
            if (empty($password_err) && ($password != $confirm_password)) {
                $confirm_password_err = "Password did not match.";
            }
        }

        // Check input errors before inserting into database
        if (empty($email_err) && empty($password_err) && empty($confirm_password_err)) {
            $sql = "INSERT INTO users (email, password, is_admin) VALUES (?, ?, 0)"; // Default to 0 (not admin)
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ss", $param_email, $param_password);
                $param_email = $email;
                $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash

                if (mysqli_stmt_execute($stmt)) {
                    $register_success = "Registration successful! You can now log in.";
                    // Clear form fields
                    $email = $password = $confirm_password = "";
                } else {
                    echo "Something went wrong. Please try again later." . mysqli_error($link);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}
mysqli_close($link);
$pageTitle = ($action == 'login' ? 'Login' : 'Register') . ' - Ocean Bliss';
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
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 180px); /* Adjust for header/footer */
            padding: 20px;
            box-sizing: border-box;
        }
        .auth-card {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 450px;
        }
        .auth-card h2 {
            color: #007bff;
            margin-bottom: 25px;
            font-weight: 700;
        }
        .auth-card .tab-buttons {
            margin-bottom: 25px;
            display: flex;
            justify-content: center;
            border-bottom: 2px solid #eee;
        }
        .auth-card .tab-button {
            background: none;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: 600;
            color: #555;
            transition: color 0.3s ease;
            border-bottom: 2px solid transparent;
        }
        .auth-card .tab-button.active {
            color: #007bff;
            border-color: #007bff;
        }
        .auth-card .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .auth-card .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        .auth-card .form-control {
            width: calc(100% - 20px);
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .auth-card .form-control.is-invalid {
            border-color: #dc3545;
        }
        .auth-card .error-message {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 5px;
            display: block;
        }
        .auth-card .btn-submit {
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
        }
        .auth-card .btn-submit:hover {
            background-color: #0056b3;
        }
        .auth-card .alert {
            margin-bottom: 20px;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const action = urlParams.get('action');

            if (action === 'register') {
                showRegisterTab();
            } else {
                showLoginTab();
            }
        });

        function showLoginTab() {
            document.getElementById('login-form').style.display = 'block';
            document.getElementById('register-form').style.display = 'none';
            document.querySelector('.tab-button[data-tab="login"]').classList.add('active');
            document.querySelector('.tab-button[data-tab="register"]').classList.remove('active');
            history.pushState(null, '', 'login_register.php?action=login');
        }

        function showRegisterTab() {
            document.getElementById('login-form').style.display = 'none';
            document.getElementById('register-form').style.display = 'block';
            document.querySelector('.tab-button[data-tab="login"]').classList.remove('active');
            document.querySelector('.tab-button[data-tab="register"]').classList.add('active');
            history.pushState(null, '', 'login_register.php?action=register');
        }
    </script>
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
        <div class="auth-container">
            <div class="auth-card">
                <div class="tab-buttons">
                    <button class="tab-button <?php echo ($action == 'login' ? 'active' : ''); ?>" data-tab="login" onclick="showLoginTab()">Login</button>
                    <button class="tab-button <?php echo ($action == 'register' ? 'active' : ''); ?>" data-tab="register" onclick="showRegisterTab()">Register</button>
                </div>

                <?php if (!empty($register_success)): ?>
                    <div class="alert alert-success"><?php echo $register_success; ?></div>
                <?php endif; ?>

                <div id="login-form" style="display: <?php echo ($action == 'login' ? 'block' : 'none'); ?>;">
                    <h2>User Login</h2>
                    <?php
                    if (!empty($login_err)) {
                        echo '<div class="alert alert-danger">' . $login_err . '</div>';
                    }
                    ?>
                    <form action="login_register.php?action=login" method="post">
                        <div class="form-group">
                            <label for="login_email">Email</label>
                            <input type="email" name="email" id="login_email" class="form-control <?php echo (!empty($email_err) && $action == 'login') ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>" required>
                            <span class="error-message"><?php echo (!empty($email_err) && $action == 'login') ? $email_err : ''; ?></span>
                        </div>
                        <div class="form-group">
                            <label for="login_password">Password</label>
                            <input type="password" name="password" id="login_password" class="form-control <?php echo (!empty($password_err) && $action == 'login') ? 'is-invalid' : ''; ?>" required>
                            <span class="error-message"><?php echo (!empty($password_err) && $action == 'login') ? $password_err : ''; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="submit" name="login" class="btn-submit" value="Login">
                        </div>
                    </form>
                </div>

                <div id="register-form" style="display: <?php echo ($action == 'register' ? 'block' : 'none'); ?>;">
                    <h2>User Register</h2>
                    <form action="login_register.php?action=register" method="post">
                        <div class="form-group">
                            <label for="register_email">Email</label>
                            <input type="email" name="email" id="register_email" class="form-control <?php echo (!empty($email_err) && $action == 'register') ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>" required>
                            <span class="error-message"><?php echo (!empty($email_err) && $action == 'register') ? $email_err : ''; ?></span>
                        </div>
                        <div class="form-group">
                            <label for="register_password">Password</label>
                            <input type="password" name="password" id="register_password" class="form-control <?php echo (!empty($password_err) && $action == 'register') ? 'is-invalid' : ''; ?>" required>
                            <span class="error-message"><?php echo (!empty($password_err) && $action == 'register') ? $password_err : ''; ?></span>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control <?php echo (!empty($confirm_password_err) && $action == 'register') ? 'is-invalid' : ''; ?>" required>
                            <span class="error-message"><?php echo (!empty($confirm_password_err) && $action == 'register') ? $confirm_password_err : ''; ?></span>
                        </div>
                        <div class="form-group">
                            <input type="submit" name="register" class="btn-submit" value="Register">
                        </div>
                    </form>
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