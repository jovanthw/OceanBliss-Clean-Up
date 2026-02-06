<?php
session_start();

$action = isset($_GET['action']) ? htmlspecialchars($_GET['action']) : 'unknown';
$opportunity = isset($_GET['opportunity']) ? htmlspecialchars($_GET['opportunity']) : 'unknown';

// In a real application, you would handle:
// 1. User authentication/session check
// 2. Database interaction (e.g., recording volunteer interest, application)
// 3. Email notifications
// 4. More complex forms or processes

// Simulate success based on action type
if ($action == 'signup' || $action == 'apply' || $action == 'volunteer') {
    // You could save $opportunity and user ID to a database here
    header("Location: volunteer.php?status={$action}_success&opportunity={$opportunity}");
    exit();
} else {
    header("Location: volunteer.php?status=error&message=invalid_action");
    exit();
}
?>