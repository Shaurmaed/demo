<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];

    if ($login === 'Admin' && $password === 'KorokNET') {
        $_SESSION['user_id'] = 0;          // можно любое число, т.к. админ не из таблицы
        $_SESSION['login'] = 'Admin';
        $_SESSION['is_admin'] = true;
        header('Location: admin.php');
        exit;
    }

    $sql = "SELECT id, login, password FROM users WHERE login = '$login' AND password = '$password'";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        // обычный пользователь, админский флаг не ставим
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль.';
    }
}
?>
<h2>Авторизация</h2>
<?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    Логин: <input type="text" name="login" required><br><br>
    Пароль: <input type="password" name="password" required><br><br>
    <button type="submit">Войти</button>
</form>
<p>Еще не зарегистрированы? <a href="register.php">Регистрация</a></p>