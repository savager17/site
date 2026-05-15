<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

AuthController::requireTeacher();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/admin_quiz.php'); exit; }

// FIX: CSRF
AuthController::verifyCsrf();

$quizId = (int) ($_POST['quiz_id'] ?? 0);
$result = (new AdminController())->addQuestion($_POST);

if ($result['success']) {
    if (!empty($_POST['redirect_quiz'])) {
        header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&success=Вопрос+добавлен');
    } else {
        header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&success=Вопрос+добавлен');
    }
} else {
    header('Location: ' . BASE_URL . '/admin_quiz.php?id=' . $quizId . '&error=' . urlencode((string) $result['error']));
}
exit;
