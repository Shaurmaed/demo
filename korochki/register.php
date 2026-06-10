<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    // Простейшая проверка на пустоту
    if ($login && $password && $fio && $phone && $email) {
        $sql = "INSERT INTO users (login, password, fio, phone, email) 
                VALUES ('$login', '$password', '$fio', '$phone', '$email')";
        if ($mysqli->query($sql)) {
            echo 'Пользователь создан. <a href="login.php">Войти</a>';
            exit;
        } else {
            $error = 'Ошибка: возможно, логин уже занят.';
        }
    } else {
        $error = 'Все поля обязательны для заполнения.';
    }
}
?>
<h2>Регистрация</h2>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    Логин: <input type="text" name="login" required><br><br>
    Пароль: <input type="password" name="password" required><br><br>
    ФИО: <input type="text" name="fio" required><br><br>
    Телефон: <input type="text" name="phone" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <button type="submit">Создать пользователя</button>
</form>
<p>Уже зарегистрированы? <a href="login.php">Войти</a></p>