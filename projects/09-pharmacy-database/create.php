<?php

$conn = mysqli_connect("localhost", "root", "");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS pharmacy
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

mysqli_select_db($conn, "pharmacy");

$sql = "CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    manufacturer VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT
)";

mysqli_query($conn, $sql);

echo "Database and table created.";

mysqli_close($conn);

?>
