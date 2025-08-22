<?php
session_start();

// Assume $username and $password are inputs from the login form
$username = $_POST['username'];
$password = $_POST['password'];


echo $username.$password;
// Check if the user is admin or customer
$adminQuery = "SELECT * FROM admin_users WHERE  admin_user_login = ? AND admin_user_password = ?";
$customerQuery = "SELECT * FROM customers WHERE customer_email = ? AND customer_password = ?";

$conn = new PDO("mysql:host=localhost;dbname=projectmark1", "root", ""); 
$stmt = $conn->prepare($adminQuery);
$stmt->execute([$username, $password]);
$admin = $stmt->fetch();

if ($admin) {
    $_SESSION['user_id'] = $admin['admin_user_id'];
    $_SESSION['role'] = 'admin';
    header("Location: main/index.php"); // Redirect to the admin home page
    exit();
} else {
    $stmt = $conn->prepare($customerQuery);
    $stmt->execute([$username, $password]);
    $customer = $stmt->fetch();

    if ($customer) {
        $_SESSION['user_id'] = $customer['customer_id'];
        $_SESSION['role'] = 'customer';
        header("Location: user/index.php"); // Redirect to the customer home page
        exit();
    } else {
        // If login fails, redirect back to login page with error
        $_SESSION['error'] = "Invalid username or password";
        header("Location: login.php");
        exit();
    }
}
?>
