<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../models/User.php';

AuthController::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin.php');
    exit;
}

// FIX: CSRF
AuthController::verifyCsrf();

$userId = (int) ($_POST['user_id'] ?? 0);
$role   = trim($_POST['role'] ?? '');

if ($userId === 0 || empty($role)) {
    header('Location: ' . BASE_URL . '/admin.php?error=' . urlencode('Неверные данные'));
    exit;
}

(new User())->updateRole($userId, $role);
header('Location: ' . BASE_URL . '/admin.php?tab=tab-users&success=' . urlencode('Роль изменена'));
exit;
