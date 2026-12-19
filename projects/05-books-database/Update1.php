<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Използвайте бутона за редактиране.");
}

require "config.php";

$sql = "UPDATE books
        SET publisher = 'Просвета'
        WHERE publisher = 'Анубис'";

mysqli_query($conn, $sql);

require "list.php";

mysqli_close($conn);

?>
