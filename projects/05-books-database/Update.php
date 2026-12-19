<?php

require "config.php";

$sql = "SELECT * FROM books WHERE publisher = 'Анубис'";

$result = mysqli_query($conn, $sql);
require "table.php";

mysqli_close($conn);

?>

<form action="Update1.php" method="post">
    <input type="submit" value="Редактиране">
</form>
<a href="index.php">Обратно</a>
