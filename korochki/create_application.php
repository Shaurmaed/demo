<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = $_POST['course_name'];
    $date = $_POST['start_date'];
    $payment = $_POST['payment_method'];
    $user_id = $_SESSION['user_id'];

    if ($course && $date && $payment) {
        $sql = "INSERT INTO applications (user_id, course_name, start_date, payment_method) 
                VALUES ($user_id, '$course', '$date', '$payment')";
        $mysqli->query($sql);
        echo 'Заявка отправлена! <a href="index.php">Вернуться к списку</a>';
        exit;
    } else {
        $error = 'Все поля обязательны.';
    }
}
?>
<h2>Новая заявка на обучение</h2>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    Наименование курса: <input type="text" name="course_name" required><br><br>
    Желаемая дата начала: <input type="date" name="start_date" required><br><br>
    Способ оплаты:
    <select name="payment_method" required>
        <option value="">Выберите...</option>
        <option value="Наличные">Наличные</option>
        <option value="Перевод по номеру телефона">Перевод по номеру телефона</option>
    </select><br><br>
    <button type="submit">Отправить</button>
</form>
<p><a href="index.php">Назад к заявкам</a></p>