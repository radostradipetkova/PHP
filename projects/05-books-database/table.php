<table border="1">
    <tr>
        <th>Номер</th>
        <th>Заглавие</th>
        <th>Автор</th>
        <th>Издателство</th>
        <th>Година</th>
    </tr>

<?php

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row["id"] . "</td>";
    echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["author"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["publisher"]) . "</td>";
    echo "<td>" . $row["year"] . "</td>";
    echo "</tr>";
}

?>

</table>
