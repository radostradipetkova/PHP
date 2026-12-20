<form method="post">
    Номер: <input type="number" name="room" required><br>

    Тип:
    <select name="type">
        <option value="Single">Единична</option>
        <option value="Double">Двойна</option>
        <option value="Apartment">Апартамент</option>
    </select><br>

    Цена: <input type="number" step="0.01" name="price" required><br>
    Легла: <input type="number" name="beds" required><br>

    Статус:
    <select name="status">
        <option value="Free">Свободна</option>
        <option value="Occupied">Заета</option>
    </select><br>

    <input type="submit" name="add" value="Добави">
</form>

<form method="post">
    <input type="submit" name="search" value="Свободни стаи">
</form>

<form method="post">
    Номер: <input type="number" name="number" required>
    <input type="submit" name="update" value="Заеми">
    <input type="submit" name="delete" value="Изтрий">
</form>

<?php

require "config.php";

$sql = "SELECT * FROM rooms";

if (isset($_POST["add"])) {
    $room = (int) $_POST["room"];
    $type = $_POST["type"];
    $price = (float) $_POST["price"];
    $beds = (int) $_POST["beds"];
    $status = $_POST["status"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO rooms VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "isdis",
        $room, $type, $price, $beds, $status);

    mysqli_stmt_execute($stmt);

} elseif (isset($_POST["search"])) {

    $sql = "SELECT * FROM rooms
        WHERE status = 'Free' ORDER BY price ASC";

} elseif (isset($_POST["update"])) {

    $number = (int) $_POST["number"];

    mysqli_query($conn, "UPDATE rooms SET status = 'Occupied'
        WHERE room_number = $number");

} elseif (isset($_POST["delete"])) {

    $number = (int) $_POST["number"];

    mysqli_query($conn,
        "DELETE FROM rooms WHERE room_number = $number");
}

$result = mysqli_query($conn, $sql);
require "table.php";

mysqli_close($conn);

?>
