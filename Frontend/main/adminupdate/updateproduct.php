<?php
// File: adminupdate/updateproduct.php
header('Content-Type: application/json');

// Database connection
$conn = mysqli_connect("localhost", "root", "", "projectmark1");

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Check if required product_id is provided
if (!isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'error' => 'Product ID is required']);
    exit;
}

// Capture form data
$product_id = $_POST['product_id'];
$product_name = $_POST['product_name'];
$product_short_description = $_POST['product_short_description'];
$product_description = $_POST['product_description'];
$product_price = $_POST['product_price'];
$product_status = $_POST['product_status'];

// Prepare update query
$sql = "UPDATE products SET 
            product_name = '$product_name', 
            product_short_description = '$product_short_description', 
            product_description = '$product_description', 
            product_price = '$product_price', 
            product_status = '$product_status', 
            product_update_time = NOW() 
        WHERE product_id = '$product_id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'product' => $_POST]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to update product']);
}

// Close the connection
mysqli_close($conn);
?>
