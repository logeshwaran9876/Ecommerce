<?php
$con = mysqli_connect("localhost", "root", "", "projectmark1");

if (mysqli_connect_errno()) {
    echo "Error connecting to database: " . mysqli_connect_error();
    exit();
}

// Query to count orders for each order status (0, 1, 2, 3, 4)
$sql = "SELECT 
            os.order_status,
            COUNT(*) AS order_count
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
            os.order_status IN (0, 1, 2, 3, 4)
        GROUP BY 
            os.order_status;";

// Execute the query
$query = mysqli_query($con, $sql);

// Initialize an associative array to store counts for each status
$statusCounts = [
    "order_status_0" => 0,
    "order_status_1" => 0,
    "order_status_2" => 0,
    "order_status_3" => 0,
    "order_status_4" => 0
];

// Populate the array with query results
while ($row = mysqli_fetch_assoc($query)) {
    $statusKey = "order_status_" . $row['order_status'];
    $statusCounts[$statusKey] = (int)$row['order_count'];  // Use 'order_count' here instead of 'count'
}

// Output the associative array as a JSON object
echo json_encode($statusCounts);
?>
