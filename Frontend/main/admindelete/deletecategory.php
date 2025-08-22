<?php
header('Content-Type: application/json');
$conn = mysqli_connect("localhost", "root", "", "projectmark1");

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

if (!isset($_POST['category_id'])) {
    echo json_encode(['success' => false, 'error' => 'Category ID is required']);
    exit;
}

$category_id = $_POST['category_id'];
$sql = "DELETE FROM categories WHERE category_id = '$category_id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Category deleted successfully']);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to delete category']);
}

mysqli_close($conn);
?>
