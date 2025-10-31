<?php
// Start the session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, send them to the login page
    header("Location: login.php");
    exit;
}

// If logged in, redirect to Welcome Page
header("Location: welcome.php");
exit;
?>
