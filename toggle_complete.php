<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/register.php');
    exit;
}

// FIX: проверка CSRF-токена
AuthController::verifyCsrf();

$login    = trim($_POST['login']    ?? '');
$password = $_POST['password']      ?? '';
$confirm  = $_POST['password_confirm'] ?? '';

$result = (new AuthController())->register($login, $password, $confirm);

if ($result['success']) {
    header('Location: ' . BASE_URL . '/dashboard.php');
} else {
    header('Location: ' . BASE_URL . '/register.php?error=' . urlencode($result['error']));
}
exit;
