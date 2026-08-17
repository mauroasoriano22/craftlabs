<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password, 'craftlabs');

$stmt = $conn->prepare("SELECT * FROM products");
// $stmt = $con->prepare("SELECT * FROM `officedb` WHERE name = ?");
// $stmt->bind_param('s', $name);
$stmt->execute();

$data = $stmt->get_result();

$products = [];

while($row=mysqli_fetch_array($data)){
    $products[] = htmlspecialchars($row['name']);
}
echo json_encode($products)
?>
