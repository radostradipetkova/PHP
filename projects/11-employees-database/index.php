<form method="post">
    Име: <input name="first" required><br>
    Фамилия: <input name="last" required><br>
    Отдел: <input name="department" required><br>
    Заплата: <input type="number" step="0.01" name="salary" required><br>
    Стаж: <input type="number" name="experience" required><br>
    <input type="submit" name="add" value="Добави">
</form>

<form method="post">
    <input type="submit" name="search" value="Търси">
    <input type="submit" name="update" value="Увеличи IT заплатите">
</form>

<form method="post">
    ID: <input type="number" name="id" required>
    <input type="submit" name="delete" value="Изтрий">
</form>

<?php

require "config.php";

$sql = "SELECT * FROM employees";

if (isset($_POST["add"])) {
    $first = $_POST["first"];
    $last = $_POST["last"];
    $department = $_POST["department"];
    $salary = (float) $_POST["salary"];
    $experience = (int) $_POST["experience"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO employees
        (first_name, last_name, department, salary, experience)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sssdi",
        $first, $last, $department, $salary, $experience);

    mysqli_stmt_execute($stmt);

} elseif (isset($_POST["search"])) {

    $sql = "SELECT * FROM employees
        WHERE experience > 5 AND salary > 1500";

} elseif (isset($_POST["update"])) {

    mysqli_query($conn, "UPDATE employees
        SET salary = salary * 1.15 WHERE department = 'IT'");

} elseif (isset($_POST["delete"])) {

    $id = (int) $_POST["id"];

    mysqli_query($conn, "DELETE FROM employees WHERE id = $id");
}

$result = mysqli_query($conn, $sql);
require "table.php";

mysqli_close($conn);

?>
