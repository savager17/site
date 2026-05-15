<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

AuthController::requireTeacher();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/admin.php'); exit; }

// FIX: CSRF
AuthController::verifyCsrf();

$id = (int) ($_POST['id'] ?? 0);
if ($id === 0) { header('Location: ' . BASE_URL . '/admin.php?tab=tab-lessons&error=Некорректный+ID'); exit; }

$result = (new AdminController())->updateLesson($id, $_POST);

if ($result['success']) {
    header('Location: ' . BASE_URL . '/admin.php?tab=tab-lessons&success=Урок+обновлён');
} else {
    header('Location: ' . BASE_URL . '/admin.php?tab=tab-lessons&error=' . urlencode((string) $result['error']));
}
exit;
