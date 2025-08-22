<?php
session_start();

// Check if the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) && $_SESSION['role'] !== 'admin') {
    // If no valid session for admin, redirect to login page
    header("Location: ../login.php");
    exit();
}
?>