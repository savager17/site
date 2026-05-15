<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

AuthController::requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/admin.php'); exit; }

// FIX: CSRF
AuthController::verifyCsrf();

$result = (new AdminController())->createCategory($_POST['name'] ?? '');

if ($result['success']) {
    header('Location: ' . BASE_URL . '/admin.php?tab=tab-categories&success=Категория+добавлена');
} else {
    header('Location: ' . BASE_URL . '/admin.php?tab=tab-categories&error=' . urlencode((string) $result['error']));
}
exit;
