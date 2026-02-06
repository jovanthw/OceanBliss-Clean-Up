<?php
// Database server with default setting (user 'root' with no password) */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');   // Your database username
define('DB_PASSWORD', '');       // Your database password (empty for XAMPP default root)
define('DB_NAME', 'oceanbliss_db'); // The name of the database you created

// Create connection
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($link === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>