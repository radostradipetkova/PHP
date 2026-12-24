<?php

require "config.php";
mysqli_select_db($conn, "bank_exam_12");

function h($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $number = trim($_POST["account_number"] ?? "");
    $interest = trim($_POST["interest"] ?? "");
    $balance = trim($_POST["balance"] ?? "");

    if (!preg_match('/^[A-Za-z0-9]{1,34}$/', $number)) {
        $error = "Избери или въведи номер на сметка с букви и цифри.";
    } elseif (!preg_match('/^-?[0-9]{1,5}(\.[0-9]{1,2})?$/', $interest)
           || !preg_match('/^-?[0-9]{1,13}(\.[0-9]{1,2})?$/', $balance)) {
        $error = "Въведи валидна лихва и наличност с до два знака след точката.";
    } elseif ($action === "add") {
        $client = trim($_POST["client"] ?? "");
        $currency = strtoupper(trim($_POST["currency"] ?? ""));

        if ($client === "" || !preg_match('/^[A-Z]{3}$/', $currency)) {
            $error = "Въведи клиент и трибуквен код на валутата.";
        } else {
            // 1. Запис на нова сметка
            $sql = "INSERT INTO bank_account
                    (account_number, client, currency, interest, balance)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $number, $client, $currency, $interest, $balance);

            try {
                mysqli_stmt_execute($stmt);
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() != 1062) {
                    throw $e;
                }
                $error = "Вече има сметка с този номер.";
            }
        }
    } elseif ($action === "edit") {
        // 2. Промяна само на избраната сметка
        $sql = "UPDATE bank_account SET interest = ?, balance = ?
                WHERE account_number = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $interest, $balance, $number);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === 0) {
            $error = "Няма промяна. Провери номера или дали стойностите са същите.";
        }
    } else {
        $error = "Непозната операция.";
    }

    if ($error === "") {
        header("Location: index.php");
        exit;
    }
}

// 3. Използваме едни и същи редове за таблицата и падащия списък.
$result = mysqli_query($conn, "SELECT * FROM bank_account ORDER BY account_number");
$accounts = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Вариант 12 — банкови сметки</title>
</head>
<body>
<h1>Банкови сметки</h1>
<?php if ($error !== ""): ?>
    <p role="alert"><?= h($error) ?></p>
<?php endif; ?>

<h2>Нова сметка</h2>
<form method="post">
    <label>Номер <input name="account_number" maxlength="34" required></label>
    <label>Клиент <input name="client" maxlength="100" required></label>
    <label>Валута <input name="currency" placeholder="EUR" pattern="[A-Za-z]{3}" required></label>
    <label>Лихва (%) <input type="number" step="0.01" name="interest" required></label>
    <label>Наличност <input type="number" step="0.01" name="balance" required></label>
    <button name="action" value="add">Запис</button>
</form>

<h2>Всички сметки</h2>
<?php if (!$accounts): ?>
    <p>Няма записани сметки.</p>
<?php else: ?>
    <?php require "table.php"; ?>

    <h2>Промяна на сметка</h2>
    <form method="post">
        <label>Сметка
            <select name="account_number" required>
                <option value="">Избери сметка</option>
                <?php foreach ($accounts as $row): ?>
                    <option value="<?= h($row["account_number"]) ?>">
                        <?= h($row["account_number"] . " — " . $row["client"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Нова лихва (%) <input type="number" step="0.01" name="interest" required></label>
        <label>Нова наличност <input type="number" step="0.01" name="balance" required></label>
        <button name="action" value="edit">Промени</button>
    </form>
<?php endif; ?>
</body>
</html>
