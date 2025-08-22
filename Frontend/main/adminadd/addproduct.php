<?php 
$con = mysqli_connect("localhost", "root", "", "projectmark1");

 
if (mysqli_connect_errno()) {
    echo json_encode(['status' => 'Failed', 'message' => 'Database connection error']);
    exit();
}

 
$product_name = mysqli_real_escape_string($con, $_POST['product_name']);
$product_short_description = mysqli_real_escape_string($con, $_POST['product_short_description']);
$product_description = mysqli_real_escape_string($con, $_POST['product_description']);
$product_url_name = mysqli_real_escape_string($con, $_POST['product_url_name']);
$product_reference_no = mysqli_real_escape_string($con, $_POST['product_reference_no']);
$product_meta_title = mysqli_real_escape_string($con, $_POST['product_meta_title']);
$product_meta_description = mysqli_real_escape_string($con, $_POST['product_meta_description']);
$product_meta_keywords = mysqli_real_escape_string($con, $_POST['product_meta_keywords']);
$product_tax_id = mysqli_real_escape_string($con, $_POST['product_tax_id']);
$product_price = mysqli_real_escape_string($con, $_POST['product_price']);
$category_id = mysqli_real_escape_string($con, $_POST['category_id']);
$brand_id = mysqli_real_escape_string($con, $_POST['brand_id']);
$product_status = mysqli_real_escape_string($con, $_POST['product_status']);
$product_add_time = date("Y-m-d H:i:s"); 

 
$sql = "INSERT INTO products (
    product_name, product_short_description, product_description, product_url_name,
    product_reference_no, product_meta_title, product_meta_description, 
    product_meta_keywords, product_tax_id, product_price, category_id, brand_id, 
    product_status, product_add_time
) VALUES (
    '$product_name', '$product_short_description', '$product_description', '$product_url_name', 
    '$product_reference_no', '$product_meta_title', '$product_meta_description', 
    '$product_meta_keywords', '$product_tax_id', '$product_price', '$category_id', 
    '$brand_id', '$product_status', '$product_add_time'
)";

 
if (mysqli_query($con, $sql)) {
    $product_id = mysqli_insert_id($con);   

     
    $data = array(
        'status' => 'New product added successfully',
        'product' => array(
            'product_id' => $product_id,
            'product_name' => $product_name,
            'product_price' => $product_price,
            'product_description' => $product_description,
            'product_url' => $product_url_name,
            'brand_id' => $brand_id,
            'category_id' => $category_id
        )
    );
    echo json_encode($data);
} else {
    echo json_encode(['status' => 'Failed', 'message' => 'Failed to insert product']);
}
 
mysqli_close($con);
?>
