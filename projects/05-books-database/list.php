<?php

$result = mysqli_query($conn, "SELECT * FROM books");

echo "<ul>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>"
        . htmlspecialchars($row["title"]) . ", "
        . htmlspecialchars($row["author"]) . ", "
        . htmlspecialchars($row["publisher"]) . ", "
        . $row["year"] . "</li>";
}

echo "</ul>";

?>

<a href="index.php">Обратно към книгите</a>
