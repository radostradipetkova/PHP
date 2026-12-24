<?php

require "config.php";

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS bank_exam_12
                     CHARACTER SET utf8mb4");
mysqli_select_db($conn, "bank_exam_12");

$sql = "CREATE TABLE IF NOT EXISTS bank_account (
    account_number VARCHAR(34) PRIMARY KEY,
    client VARCHAR(100) NOT NULL,
    currency CHAR(3) NOT NULL,
    interest DECIMAL(7,2) NOT NULL,
    balance DECIMAL(15,2) NOT NULL
)";

mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="bg">
<meta charset="UTF-8">
<title>Вариант 12 — създаване на базата</title>
<p>Базата bank_exam_12 и таблицата bank_account са готови.</p>
<a href="index.php">Към банковите сметки</a>
</html>
