<h1>Книги</h1>
<a href="input.php">Въвеждане</a><br>
<a href="Update.php">Редактиране</a><br>
<a href="Delete.php">Изтриване</a><br><br>

<?php

require "config.php";

$result = mysqli_query($conn, "SELECT * FROM books");
require "table.php";

mysqli_close($conn);

?>
