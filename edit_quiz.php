<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

AuthController::requireTeacher();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/admin.php?tab=tab-quizzes'); exit; }

// FIX: CSRF
AuthController::verifyCsrf();

$id     = (int) ($_POST['id']      ?? 0);
$quizId = (int) ($_POST['quiz_id'] ?? 0);

if ($id === 0) {
    header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&error=Некорректный+ID');
    exit;
}

$result = (new AdminController())->updateQuestion($id, $_POST);

if ($result['success']) {
    header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&success=Вопрос+обновлён');
} else {
    header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&error=' . urlencode((string) $result['error']));
}
exit;
