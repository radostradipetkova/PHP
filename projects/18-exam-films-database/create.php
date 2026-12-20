<?php
$conn = mysqli_connect("localhost", "root", "");
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS info_films
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, "info_films");
$sql = "CREATE TABLE IF NOT EXISTS films (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    director VARCHAR(100),
    studio VARCHAR(100),
    year INT
)";
mysqli_query($conn, $sql);
echo "Database and table created.";
mysqli_close($conn);
?>
