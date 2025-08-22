<?php
$host = "localhost";
$dbname = "projectmark1";  
$user = "root";
$password = "";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $customer_type_id = $_POST['customer_type_id'];
    $first_name = $_POST['customer_first_name'];
    $last_name = $_POST['customer_last_name'];
    $mobile = $_POST['customer_mobile'];
    $email = $_POST['customer_email'];
    $password = $_POST['customer_password'];
    $gender = $_POST['customer_gender'];
    $dob = $_POST['customer_dob'];
    $forgot_password_key = $_POST['customer_forgot_password_key'];
    $billing_address_id = $_POST['customer_default_billing_address_id'];
    $shipping_address_id = $_POST['customer_default_shipping_address_id'];
    $api_key = $_POST['customer_api_key'];
    $last_login_time = $_POST['customer_last_login_time'];
    $last_access_time = $_POST['customer_last_access_time'];
    $add_time = $_POST['customer_add_time'];
    $update_time = $_POST['customer_update_time'];

    // Create the SQL update query
    $sql = "UPDATE customers SET 
        customer_type_id='$customer_type_id', 
        customer_first_name='$first_name', 
        customer_last_name='$last_name', 
        customer_mobile='$mobile', 
        customer_email='$email', 
        customer_password='$password', 
        customer_gender='$gender', 
        customer_dob='$dob', 
        customer_forgot_password_key='$forgot_password_key', 
        customer_default_billing_address_id='$billing_address_id', 
        customer_default_shipping_address_id='$shipping_address_id', 
        customer_api_key='$api_key', 
        customer_last_login_time='$last_login_time', 
        customer_last_access_time='$last_access_time', 
        customer_add_time='$add_time', 
        customer_update_time='$update_time' 
        WHERE customer_id='$customer_id'";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        // Fetch the updated customer details
        $result = $conn->query("SELECT * FROM customers WHERE customer_id='$customer_id'");
        $customer = $result->fetch_assoc();
        
        // Return customer details as JSON
        echo json_encode(['success' => true, 'customer' => $customer]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}

$conn->close();
?>
