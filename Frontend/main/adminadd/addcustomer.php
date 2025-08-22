<?php
header('Content-Type: application/json');

 
$con = mysqli_connect("localhost", "root", "", "projectmark1");

 
if (mysqli_connect_errno()) {
    echo json_encode(['status' => 'Failed', 'message' => 'Database connection error']);
    exit();
}

 
$customer_type_id = mysqli_real_escape_string($con, $_POST['customer_type_id']);
$customer_first_name = mysqli_real_escape_string($con, $_POST['customer_first_name']);
$customer_last_name = mysqli_real_escape_string($con, $_POST['customer_last_name']);
$customer_mobile = mysqli_real_escape_string($con, $_POST['customer_mobile']);
$customer_email = mysqli_real_escape_string($con, $_POST['customer_email']);
$customer_password = mysqli_real_escape_string($con, $_POST['customer_password']);
$customer_gender = mysqli_real_escape_string($con, $_POST['customer_gender']);
$customer_dob = mysqli_real_escape_string($con, $_POST['customer_dob']);
$customer_forgot_password_key = mysqli_real_escape_string($con, $_POST['customer_forgot_password_key']);
$customer_default_billing_address_id = mysqli_real_escape_string($con, $_POST['customer_default_billing_address_id']);
$customer_default_shipping_address_id = mysqli_real_escape_string($con, $_POST['customer_default_shipping_address_id']);
$customer_api_key = mysqli_real_escape_string($con, $_POST['customer_api_key']);
$customer_last_login_time = mysqli_real_escape_string($con, $_POST['customer_last_login_time']);
$customer_last_access_time = mysqli_real_escape_string($con, $_POST['customer_last_access_time']);
$customer_add_time = date("Y-m-d H:i:s");  
 
$sql = "INSERT INTO customers (
    customer_type_id, customer_first_name, customer_last_name, customer_mobile,
    customer_email, customer_password, customer_gender, customer_dob, 
    customer_forgot_password_key, customer_default_billing_address_id,
    customer_default_shipping_address_id, customer_api_key, 
    customer_last_login_time, customer_last_access_time, customer_add_time
) VALUES (
    '$customer_type_id', '$customer_first_name', '$customer_last_name', '$customer_mobile',
    '$customer_email', '$customer_password', '$customer_gender', '$customer_dob',
    '$customer_forgot_password_key', '$customer_default_billing_address_id', 
    '$customer_default_shipping_address_id', '$customer_api_key', 
    '$customer_last_login_time', '$customer_last_access_time', '$customer_add_time'
)";

 
if (mysqli_query($con, $sql)) {
    $customer_id = mysqli_insert_id($con);  
    
    $data = array(
        'status' => 'New customer added successfully',
        'customer' => array(
            'customer_id' => $customer_id,
            'customer_first_name' => $customer_first_name,
            'customer_last_name' => $customer_last_name,
            'customer_mobile' => $customer_mobile,
            'customer_email' => $customer_email,
            'customer_gender' => $customer_gender,
            'customer_dob' => $customer_dob
        )
    );
    echo json_encode($data);
} else {
    echo json_encode(['status' => 'Failed', 'message' => 'Failed to insert customer']);
}

 
mysqli_close($con);
?>
