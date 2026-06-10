<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}
include 'db.php';

$id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? '';

if ($id && in_array($status, ['Идет обучение', 'Обучение завершено'])) {
    $mysqli->query("UPDATE applications SET status = '$status' WHERE id = $id");
}
header('Location: admin.php');
exit;