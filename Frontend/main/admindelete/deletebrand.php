<?php
header('Content-Type: application/json');

// Database connection
$conn = mysqli_connect("localhost", "root", "", "projectmark1");

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Check if brand_id is provided
if (!isset($_POST['brand_id'])) {
    echo json_encode(['success' => false, 'error' => 'Brand ID is required']);
    exit;
}

$brand_id = $_POST['brand_id'];

// Delete query
$sql = "DELETE FROM brands WHERE brand_id = '$brand_id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Brand deleted successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to delete brand']);
}

// Close the connection
mysqli_close($conn);
?>
