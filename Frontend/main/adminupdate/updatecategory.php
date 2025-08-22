<?php
// File: adminupdate/updatecategory.php
header('Content-Type: application/json');

// Database connection
$conn = mysqli_connect("localhost", "root", "", "projectmark1");

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Check if required category_id is provided
if (!isset($_POST['category_id'])) {
    echo json_encode(['success' => false, 'error' => 'Category ID is required']);
    exit;
}

// Capture form data and sanitize it
$category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
$category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
$category_description = mysqli_real_escape_string($conn, $_POST['category_description']);
$category_contains = mysqli_real_escape_string($conn, $_POST['category_contains']);
$category_image = mysqli_real_escape_string($conn, $_POST['category_image']);
$category_menu_image = mysqli_real_escape_string($conn, $_POST['category_menu_image']);
$category_url_name = mysqli_real_escape_string($conn, $_POST['category_url_name']);
$category_meta_title = mysqli_real_escape_string($conn, $_POST['category_meta_title']);
$category_meta_description = mysqli_real_escape_string($conn, $_POST['category_meta_description']);
$category_meta_keywords = mysqli_real_escape_string($conn, $_POST['category_meta_keywords']);
$parent_category_id = mysqli_real_escape_string($conn, $_POST['parent_category_id']);
$category_position = mysqli_real_escape_string($conn, $_POST['category_position']);
$category_status = mysqli_real_escape_string($conn, $_POST['category_status']);
$category_add_time = mysqli_real_escape_string($conn, $_POST['category_add_time']);
$category_update_time = mysqli_real_escape_string($conn, $_POST['category_update_time']);

// Update query
$sql = "UPDATE categories SET 
            category_name = '$category_name', 
            category_description = '$category_description', 
            category_contains = '$category_contains', 
            category_image = '$category_image', 
            category_menu_image = '$category_menu_image', 
            category_url_name = '$category_url_name', 
            category_meta_title = '$category_meta_title', 
            category_meta_description = '$category_meta_description', 
            category_meta_keywords = '$category_meta_keywords', 
            parent_category_id = '$parent_category_id', 
            category_position = '$category_position', 
            category_status = '$category_status', 
            category_add_time = '$category_add_time', 
            category_update_time = '$category_update_time' 
        WHERE category_id = '$category_id'";

// Execute the query
if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'category' => $_POST]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to update category: ' . mysqli_error($conn)]);
}

// Close the connection
mysqli_close($conn);
?>
