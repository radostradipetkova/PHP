<?php

require "config.php";

$sql = "SELECT * FROM books WHERE publisher = 'Просвета'";

$result = mysqli_query($conn, $sql);
require "table.php";

mysqli_close($conn);

?>

<form action="Delete1.php" method="post">
    <input type="submit" value="Изтриване">
</form>
<a href="index.php">Обратно</a>
