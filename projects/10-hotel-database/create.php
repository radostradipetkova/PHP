<?php

$conn = mysqli_connect("localhost", "root", "");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS hotel
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

mysqli_select_db($conn, "hotel");

$sql = "CREATE TABLE IF NOT EXISTS rooms (
    room_number INT PRIMARY KEY,
    room_type VARCHAR(50),
    price DECIMAL(10,2),
    beds INT,
    status VARCHAR(20)
)";

mysqli_query($conn, $sql);

echo "Database and table created.";

mysqli_close($conn);

?>
