<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Използвайте бутона за изтриване.");
}

require "config.php";

$sql = "DELETE FROM books
        WHERE publisher = 'Просвета'";

mysqli_query($conn, $sql);

require "list.php";

mysqli_close($conn);

?>
