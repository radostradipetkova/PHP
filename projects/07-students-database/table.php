<table border="1">

    <tr>
    <?php
    foreach (mysqli_fetch_fields($result) as $field) {
        echo "<th>" . $field->name . "</th>";
    }
    ?>
    </tr>

    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";

        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars((string)$value) . "</td>";
        }

        echo "</tr>";
    }
    ?>

</table>
