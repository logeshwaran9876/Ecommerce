<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Optional: Redirect the user to the login page or homepage after logging out
header("Location: ../login.php"); // Change 'login.php' to your login page
exit();
?>
