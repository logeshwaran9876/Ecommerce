<?php
header('Content-Type: application/json');

 
$con = mysqli_connect("localhost", "root", "", "projectmark1");

 
if (mysqli_connect_errno()) {
    echo json_encode(['status' => 'Failed', 'message' => 'Database connection error']);
    exit();
}

 
$brand_name = mysqli_real_escape_string($con, $_POST['brand_name']);
$brand_logo = mysqli_real_escape_string($con, $_POST['brand_logo']);  
$brand_description = mysqli_real_escape_string($con, $_POST['brand_description']);
$brand_url_name = mysqli_real_escape_string($con, $_POST['brand_url_name']);
$brand_position = mysqli_real_escape_string($con, $_POST['brand_position']);
$brand_status = mysqli_real_escape_string($con, $_POST['brand_status']);
$brand_add_time = date("Y-m-d H:i:s");   
$brand_update_time = $brand_add_time;   

// Insert query
$sql = "INSERT INTO brands (
    brand_name, brand_logo, brand_description, brand_url_name, 
    brand_position, brand_status, brand_add_time, brand_update_time
) VALUES (
    '$brand_name', '$brand_logo', '$brand_description', '$brand_url_name',
    '$brand_position', '$brand_status', '$brand_add_time', '$brand_update_time'
)";


if (mysqli_query($con, $sql)) {
    $brand_id = mysqli_insert_id($con);  

   
    $data = array(
        'status' => 'New brand added successfully',
        'brand' => array(
            'brand_id' => $brand_id,
            'brand_name' => $brand_name,
            'brand_logo' => $brand_logo,
            'brand_description' => $brand_description,
            'brand_url_name' => $brand_url_name,
            'brand_position' => $brand_position,
            'brand_status' => $brand_status,
            'brand_add_time' => $brand_add_time,
            'brand_update_time' => $brand_update_time
        )
    );
    echo json_encode($data);
} else {
    echo json_encode(['status' => 'Failed', 'message' => 'Failed to insert brand']);
}

 
mysqli_close($con);
?>
