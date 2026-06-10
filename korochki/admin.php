<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}
include 'db.php';

$sql = "SELECT a.id, a.course_name, a.start_date, a.payment_method, a.status, u.fio, u.email 
        FROM applications a 
        JOIN users u ON a.user_id = u.id";
$result = $mysqli->query($sql);
?>
<h2>Панель администратора (все заявки)</h2>
<a href="index.php">К моим заявкам</a> | <a href="logout.php">Выйти</a><br><br>
<table border="1" cellpadding="5">
    <tr>
        <th>ФИО</th><th>Email</th><th>Курс</th><th>Дата</th><th>Оплата</th><th>Статус</th><th>Действие</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['fio'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['course_name'] ?></td>
            <td><?= $row['start_date'] ?></td>
            <td><?= $row['payment_method'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if ($row['status'] == 'Новая'): ?>
                    <a href="change_status.php?id=<?= $row['id'] ?>&status=Идет обучение">Начать обучение</a>
                <?php elseif ($row['status'] == 'Идет обучение'): ?>
                    <a href="change_status.php?id=<?= $row['id'] ?>&status=Обучение завершено">Завершить</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>