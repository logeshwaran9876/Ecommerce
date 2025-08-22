<?php
// File: adminupdate/deleteproduct.php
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

$product_id = $_POST['product_id'];

// Delete query
$sql = "DELETE FROM products WHERE product_id = ?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Product not found']);
    }

    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to prepare delete statement']);
}

// Close the connection
mysqli_close($conn);
?>
