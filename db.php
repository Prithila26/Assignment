<?php
// db connection
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "product_db";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection Error: " . $conn->connect_error);
}

// setup table
$create_table = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    buying_price DECIMAL(10, 2) NOT NULL,
    selling_price DECIMAL(10, 2) NOT NULL,
    display ENUM('Yes', 'No') DEFAULT 'No'
)";

$conn->query($create_table);
?>
