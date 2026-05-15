<?php
/**
 * lesson.php — PHP 8.0+
 * Страница урока с блоком теста.
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LessonController.php';
require_once __DIR__ . '/models/Lesson.php';

AuthController::requireAuth();
$user = AuthController::currentUser();

$lessonId = (int) ($_GET['id'] ?? 0);
if ($lessonId === 0) { header('Location: ' . BASE_URL . '/dashboard.php'); exit; }

$controller = new LessonController();
$lesson     = $controller->show($lessonId, (int) $user['id']);
if (!$lesson) { header('Location: ' . BASE_URL . '/dashboard.php?error=Урок+не+найден'); exit; }

$isStaff = in_array($user['role'], ['teacher', 'admin'], true);
if ($user['role'] === 'user') {
    require_once __DIR__ . '/models/Group.php';
    $groupModel = new Group();
    if (!$groupModel->hasAccessToLesson((int) $user['id'], $lessonId)) {
        header('Location: ' . BASE_URL . '/dashboard.php?error=Нет+доступа+к+этому+уроку');
        exit;
    }
}

// Навигация вперёд/назад только по урокам, доступным пользователю
$lessonModel = new Lesson();
if ($user['role'] === 'user') {
    require_once __DIR__ . '/models/Group.php';
    $groupModel  = $groupModel ?? new Group();
    $allLessons  = $groupModel->getLessonsForUser((int) $user['id']);
} else {
    $allLessons = $lessonModel->getAll();
}
$ids    = array_column($allLessons, 'id');
$idx    = array_search($lessonId, $ids);
$prevId = ($idx !== false && $idx > 0)               ? $ids[$idx - 1] : null;
$nextId = ($idx !== false && $idx < count($ids) - 1) ? $ids[$idx + 1] : null;

$pageTitle = htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8');
require_once __DIR__ . '/views/header.php';
?>

<div class="container">
  <div class="lesson-page">

    <!-- Breadcrumb -->
    <div class="lesson-breadcrumb animate-in">
      <a href="<?= BASE_URL ?>/dashboard.php">Уроки</a>
      <span>›</span>
      <span><?= htmlspecialchars($lesson['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
      <span>›</span>
      <span style="color:var(--text-secondary);"><?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>

    <!-- Header -->
    <div class="animate-in mb-32">
      <div class="lesson-meta mb-16">
        <span class="badge badge-category"><?= htmlspecialchars($lesson['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
        <?php if ($lesson['completed']): ?>
          <span class="badge" style="background:rgba(74,222,128,0.1);color:var(--success);border-color:rgba(74,222,128,0.2);">✓ Пройдено</span>
        <?php endif; ?>
        <span class="text-xs text-muted" style="margin-left:auto;">
          <?= date('d.m.Y', strtotime($lesson['created_at'])) ?>
        </span>
      </div>
      <h1 class="page-title" style="font-size:2rem;margin-bottom:0;">
        <?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?>
      </h1>
    </div>

    <!-- Content -->
    <div class="card animate-in mb-24">
      <div class="card-body" style="padding:32px;">
        <div class="lesson-content-body" id="lcb">
          <?= $lesson['content'] ?>
        </div>

      </div>
    </div>

    <!-- Mark complete (только для студентов) -->
    <?php if (!$isStaff): ?>
    <div class="card animate-in mb-24">
      <div class="card-body flex items-center justify-between" style="gap:16px;flex-wrap:wrap;">
        <div>
          <?php if ($lesson['completed']): ?>
            <p class="font-bold" style="color:var(--success);">🎉 Урок пройден!</p>
            <p class="text-xs text-muted">Отличная работа. Продолжай в том же духе.</p>
          <?php else: ?>
            <p class="font-bold">Изучили материал?</p>
            <p class="text-xs text-muted">Отметьте урок как пройденный.</p>
          <?php endif; ?>
        </div>
        <form action="<?= BASE_URL ?>/actions/toggle_complete.php" method="POST">
      <?= csrf_field() ?>
          <input type="hidden" name="lesson_id" value="<?= $lessonId ?>">
          <?php if ($lesson['completed']): ?>
            <button type="submit" class="btn btn-ghost btn-sm">✕ Снять отметку</button>
          <?php else: ?>
            <button type="submit" class="btn btn-primary btn-md">✓ Отметить как пройденный</button>
          <?php endif; ?>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <!-- QUIZ BLOCK (только для студентов) -->
    <?php if (!$isStaff && $lesson['quiz']): ?>
      <?php
        $quiz        = $lesson['quiz'];
        $quizId      = (int) $quiz['id'];
        $quizPassed  = $lesson['quiz_passed'] ?? false;
        $quizBest    = $lesson['quiz_best']   ?? null;
        $attempts    = $lesson['quiz_attempts'] ?? [];
      ?>
      <div class="quiz-cta animate-in mb-24">
        <div class="quiz-icon">🧪</div>
        <h3><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p>Проверь свои знания. Для сдачи нужно набрать минимум <?= (int) $quiz['pass_score'] ?>%.</p>

        <?php if ($quizBest): ?>
          <div class="quiz-best-badge <?= $quizPassed ? 'passed' : 'failed' ?>">
            <?= $quizPassed ? '✓ Сдан' : '✗ Не сдан' ?> — лучший результат: <?= (int) $quizBest['score'] ?>%
          </div><br>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/quiz.php?id=<?= $quizId ?>" class="btn <?= $quizPassed ? 'btn-ghost' : 'btn-primary' ?> btn-md">
          <?= $quizPassed ? '🔁 Пройти заново' : '▶ Начать тест' ?>
        </a>

        <?php if (!empty($attempts)): ?>
          <div class="attempts-list" style="margin-top:16px;">
            <p class="text-xs text-muted mb-8">История попыток:</p>
            <?php foreach ($attempts as $att): ?>
              <div class="attempt-row">
                <span class="text-muted" style="font-size:0.78rem;">
                  <?= date('d.m.Y H:i', strtotime($att['created_at'])) ?>
                </span>
                <span class="attempt-score <?= $att['passed'] ? 'pass' : 'fail' ?>">
                  <?= (int) $att['score'] ?>%
                  <?= $att['passed'] ? '✓' : '✗' ?>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- Navigation -->
    <div class="flex justify-between animate-in">
      <?php if ($prevId): ?>
        <a href="<?= BASE_URL ?>/lesson.php?id=<?= (int) $prevId ?>" class="btn btn-ghost btn-sm">← Предыдущий</a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>
      <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-ghost btn-sm">Все уроки</a>
      <?php if ($nextId): ?>
        <a href="<?= BASE_URL ?>/lesson.php?id=<?= (int) $nextId ?>" class="btn btn-ghost btn-sm">Следующий →</a>
      <?php endif; ?>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
