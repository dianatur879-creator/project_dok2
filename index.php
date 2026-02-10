<?php
require "db.php";
$result = $conn->query("SELECT * FROM clients");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Клиенты салона красоты</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Клиенты салона красоты</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Фамилия</th>
        <th>Телефон</th>
        <th>Email</th>
        <th>Услуга</th>
        <th>Мастер</th>
        <th>Дата визита</th>
        <th>Примечание</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['first_name'] ?></td>
        <td><?= $row['last_name'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['service'] ?></td>
        <td><?= $row['master_name'] ?></td>
        <td><?= $row['visit_date'] ?></td>
        <td><?= $row['notes'] ?></td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
