<?php

$conn = mysqli_connect("localhost", "root", "");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS info_books
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

mysqli_select_db($conn, "info_books");

$sql = "CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    author VARCHAR(100),
    publisher VARCHAR(100),
    year INT
)";

mysqli_query($conn, $sql);

echo "Database and table created!";

// Local XAMPP exercise; run this file before opening index.php.
mysqli_close($conn);

?>
