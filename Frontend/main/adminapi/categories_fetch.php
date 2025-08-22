<?php
 
$host = "localhost";
$dbname = "projectmark1";   
$user = "root";
$password = "";

try {
    
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    
  
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    $sql = "SELECT * FROM categories order by category_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
     
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

   
    echo json_encode($customers);

} catch(PDOException $e) {
    
    echo "Connection failed: " . $e->getMessage();
}

 
$conn = null;
?>
