<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/login.php'); exit; }

// FIX: проверка CSRF-токена
AuthController::verifyCsrf();

$ctrl   = new AuthController();
$result = $ctrl->login($_POST['login'] ?? '', $_POST['password'] ?? '');

if ($result['success']) {
    header('Location: ' . BASE_URL . '/dashboard.php');
} else {
    header('Location: ' . BASE_URL . '/login.php?error=' . urlencode((string) $result['error']));
}
exit;
