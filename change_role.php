<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

AuthController::requireTeacher();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/admin.php'); exit; }

// FIX: CSRF
AuthController::verifyCsrf();

$result = (new AdminController())->createQuiz($_POST);

if ($result['success']) {
    header('Location: ' . BASE_URL . '/admin_quiz.php?quiz_id=' . $result['quiz_id'] . '&success=Тест+создан');
} else {
    header('Location: ' . BASE_URL . '/admin.php?tab=tab-quizzes&error=' . urlencode((string) $result['error']));
}
exit;
