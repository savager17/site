<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

AuthController::requireAdmin();

// FIX: CSRF для GET-запроса (токен передаётся в URL)
$getToken = $_GET['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $getToken)) {
    http_response_code(403); exit('Forbidden');
}

$id = (int) ($_GET['id'] ?? 0);
if ($id === 0) { header('Location: ' . BASE_URL . '/admin.php?tab=tab-categories&error=Некорректный+ID'); exit; }

(new AdminController())->deleteCategory($id);
header('Location: ' . BASE_URL . '/admin.php?tab=tab-categories&success=Категория+удалена');
exit;
