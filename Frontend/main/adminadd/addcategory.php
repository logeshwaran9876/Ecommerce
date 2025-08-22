<?php
header('Content-Type: application/json');

 
$con = mysqli_connect("localhost", "root", "", "projectmark1");

 
if (mysqli_connect_errno()) {
    echo json_encode(['status' => 'Failed', 'message' => 'Database connection error']);
    exit();
}

 
$category_name = mysqli_real_escape_string($con, $_POST['category_name']);
$category_description = mysqli_real_escape_string($con, $_POST['category_description']);
$category_contains = mysqli_real_escape_string($con, $_POST['category_contains']);
$category_image = mysqli_real_escape_string($con, $_POST['category_image']);
$category_menu_image = mysqli_real_escape_string($con, $_POST['category_menu_image']);
$category_url_name = mysqli_real_escape_string($con, $_POST['category_url_name']);
$category_meta_title = mysqli_real_escape_string($con, $_POST['category_meta_title']);
$category_meta_description = mysqli_real_escape_string($con, $_POST['category_meta_description']);
$category_meta_keywords = mysqli_real_escape_string($con, $_POST['category_meta_keywords']);
$parent_category_id = mysqli_real_escape_string($con, $_POST['parent_category_id']);
$category_position = mysqli_real_escape_string($con, $_POST['category_position']);
$category_status = mysqli_real_escape_string($con, $_POST['category_status']);
$category_add_time = date("Y-m-d H:i:s");   
$category_update_time = $category_add_time;  

// Insert query
$sql = "INSERT INTO categories (
    category_name, category_description, category_contains, category_image, 
    category_menu_image, category_url_name, category_meta_title, 
    category_meta_description, category_meta_keywords, 
    parent_category_id, category_position, category_status, 
    category_add_time, category_update_time
) VALUES (
    '$category_name', '$category_description', '$category_contains', '$category_image', 
    '$category_menu_image', '$category_url_name', '$category_meta_title', 
    '$category_meta_description', '$category_meta_keywords', 
    '$parent_category_id', '$category_position', '$category_status', 
    '$category_add_time', '$category_update_time'
)";

 
if (mysqli_query($con, $sql)) {
    $category_id = mysqli_insert_id($con);  
    
    $data = array(
        'status' => 'New category added successfully',
        'category' => array(
            'category_id' => $category_id,
            'category_name' => $category_name,
            'category_description' => $category_description,
            'category_contains' => $category_contains,
            'category_image' => $category_image,
            'category_menu_image' => $category_menu_image,
            'category_url_name' => $category_url_name,
            'category_meta_title' => $category_meta_title,
            'category_meta_description' => $category_meta_description,
            'category_meta_keywords' => $category_meta_keywords,
            'parent_category_id' => $parent_category_id,
            'category_position' => $category_position,
            'category_status' => $category_status,
            'category_add_time' => $category_add_time,
            'category_update_time' => $category_update_time
        )
    );
    echo json_encode($data);
} else {
    echo json_encode(['status' => 'Failed', 'message' => 'Failed to insert category']);
}
 
mysqli_close($con);
?>
