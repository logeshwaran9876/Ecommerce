<?php
// File: adminupdate/updatebrand.php
header('Content-Type: application/json');

// Database connection
$conn = new mysqli("localhost", "root", "", "projectmark1");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Check if required brand_id is provided
if (!isset($_POST['brand_id'])) {
    echo json_encode(['success' => false, 'error' => 'Brand ID is required']);
    exit;
}

// Capture form data
$brand_id = $_POST['brand_id'];
$brand_name = $_POST['brand_name'];
$brand_logo = $_POST['brand_logo'];
$brand_description = $_POST['brand_description'];
$brand_url_name = $_POST['brand_url_name'];
$brand_position = $_POST['brand_position'];
$brand_status = $_POST['brand_status'];
$brand_add_time = $_POST['brand_add_time'];
$brand_update_time = $_POST['brand_update_time'];

// Prepare update query
$sql = "UPDATE brands SET 
            brand_name = ?, 
            brand_logo = ?, 
            brand_description = ?, 
            brand_url_name = ?, 
            brand_position = ?, 
            brand_status = ?, 
            brand_add_time = ?, 
            brand_update_time = ? 
        WHERE brand_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssiissi", $brand_name, $brand_logo, $brand_description, $brand_url_name, $brand_position, $brand_status, $brand_add_time, $brand_update_time, $brand_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'brand' => $_POST]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to update brand']);
}

// Close the connection
$stmt->close();
$conn->close();
?>
