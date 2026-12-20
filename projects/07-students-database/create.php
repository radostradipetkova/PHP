<?php

$conn = mysqli_connect("localhost", "root", "");

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS university
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

mysqli_select_db($conn, "university");

$sql = "CREATE TABLE IF NOT EXISTS students (
    faculty_number VARCHAR(20) PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    specialty VARCHAR(100),
    grade DECIMAL(3,2)
)";

mysqli_query($conn, $sql);

echo "Database and table created.";

mysqli_close($conn);

?>
