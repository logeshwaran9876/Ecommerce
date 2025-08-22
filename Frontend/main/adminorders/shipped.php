<?php
$con = mysqli_connect("localhost", "root", "", "projectmark1");

if (mysqli_connect_errno()) {
    echo "Error connecting to database: " . mysqli_connect_error();
    exit();
}

$sql = "SELECT 
    c.customer_id, 
    CONCAT(c.customer_first_name, ' ', c.customer_last_name) AS customer_name,
    c.customer_mobile,
    c.customer_email,
    p.product_id,
    p.product_name,
    o.order_id, 
    o.order_reference_number, 
    os.order_status
FROM 
    order_statuses os
JOIN 
    orders o ON os.order_id = o.order_id
JOIN 
    order_groups og ON o.order_group_id = og.order_group_id
JOIN 
    customers c ON og.customer_id = c.customer_id
JOIN 
    order_items oi ON o.order_id = oi.order_id
JOIN 
    products p ON oi.product_variant_id = p.product_id
WHERE 
    os.order_status = 2;";


// Updated WHERE clause

$query = mysqli_query($con, $sql);
$data = array();

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row; // Push entire row to $data array
}

echo json_encode($data); // Output all rows as JSON array
?>
