<?php
session_start();

// Check if the user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php"); // Redirect to login page if not logged in or not a customer
    exit();
}

// Customer-specific content
echo "Welcome, Customer!". $_SESSION['user_id'];
?>
