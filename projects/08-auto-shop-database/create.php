<?php

$conn = mysqli_connect("localhost", "root", "");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS auto_shop
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

mysqli_select_db($conn, "auto_shop");

$sql = "CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(50),
    model VARCHAR(50),
    year INT,
    fuel_type VARCHAR(30),
    price DECIMAL(10,2)
)";

mysqli_query($conn, $sql);

echo "Database and table created.";

mysqli_close($conn);

?>
