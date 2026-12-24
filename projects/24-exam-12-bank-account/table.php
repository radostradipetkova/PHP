<table border="1">
    <thead>
        <tr>
            <th>Номер</th>
            <th>Клиент</th>
            <th>Валута</th>
            <th>Лихва (%)</th>
            <th>Наличност</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($accounts as $row): ?>
            <tr>
                <td><?= h($row["account_number"]) ?></td>
                <td><?= h($row["client"]) ?></td>
                <td><?= h($row["currency"]) ?></td>
                <td><?= h($row["interest"]) ?></td>
                <td><?= h($row["balance"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
