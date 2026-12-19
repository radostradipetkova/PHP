<?php

$conn = mysqli_connect("localhost", "root", "");

mysqli_select_db($conn, "info_books");

mysqli_set_charset($conn, "utf8mb4");

?>
