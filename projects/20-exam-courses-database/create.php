<?php
$conn = mysqli_connect("localhost", "root", "");
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS info_courses
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, "info_courses");
$sql = "CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    teacher VARCHAR(100),
    hours INT,
    price DECIMAL(10,2)
)";
mysqli_query($conn, $sql);
echo "Database and table created.";
mysqli_close($conn);
?>
