<?php
header('Content-Type: application/json');

// Database connection
$conn = mysqli_connect("localhost", "root", "", "projectmark1");

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Check if customer_id is provided
if (!isset($_POST['customer_id'])) {
    echo json_encode(['success' => false, 'error' => 'Customer ID is required']);
    exit;
}

$customer_id = $_POST['customer_id'];

// Delete customer from the database
$sql = "DELETE FROM customers WHERE customer_id = '$customer_id'";
if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Customer deleted successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to delete customer']);
}

// Close the connection
mysqli_close($conn);
?>
