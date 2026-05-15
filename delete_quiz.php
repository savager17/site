<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

AuthController::requireTeacher();

// FIX: CSRF для GET-запроса
$getToken = $_GET['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $getToken)) {
    http_response_code(403); exit('Forbidden');
}

$id     = (int) ($_GET['id']      ?? 0);
$quizId = (int) ($_GET['quiz_id'] ?? 0);

if ($id === 0) {
    header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&error=Некорректный+ID');
    exit;
}

(new AdminController())->deleteQuestion($id);
header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&success=Вопрос+удалён');
exit;
