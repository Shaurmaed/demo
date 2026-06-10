<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
include 'db.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM applications WHERE user_id = $user_id";
$result = $mysqli->query($sql);
?>
<h2>Мои заявки</h2>
<p>Добро пожаловать, <?= $_SESSION['login'] ?>! <a href="logout.php">Выйти</a></p>
<a href="create_application.php">Создать новую заявку</a><br><br>
<?php
if ($result && $result->num_rows > 0) {
    echo '<table border="1" cellpadding="5">';
    echo '<tr><th>Курс</th><th>Дата начала</th><th>Оплата</th><th>Статус</th></tr>';
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $row['course_name'] . '</td>';
        echo '<td>' . $row['start_date'] . '</td>';
        echo '<td>' . $row['payment_method'] . '</td>';
        echo '<td>' . $row['status'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
} else {
    echo '<p>У вас ещё нет заявок.</p>';
}
?>
<br>
<?php if (isset($_SESSION['is_admin'])): ?>
    <a href="admin.php">Панель администратора</a>
<?php endif; ?>