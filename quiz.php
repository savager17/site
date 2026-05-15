<?php
/**
 * quiz.php — Страница прохождения теста. PHP 8.0+
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/models/Quiz.php';

AuthController::requireAuth();
$user   = AuthController::currentUser();
$userId = (int) $user['id'];

$quizId = (int) ($_GET['id'] ?? 0);
if ($quizId === 0) { header('Location: ' . BASE_URL . '/dashboard.php'); exit; }

$quizModel = new Quiz();
$quiz      = $quizModel->findById($quizId);
if (!$quiz) { header('Location: ' . BASE_URL . '/dashboard.php?error=Тест+не+найден'); exit; }

$questions = $quizModel->getQuestionsWithOptions($quizId);

// ---------------------------------------------------------------
// POST — обработка ответов
// ---------------------------------------------------------------
$result = null;
$reviewData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    $answers = [];
    foreach ($questions as $q) {
        $answers[(int) $q['id']] = (int) ($_POST['q_' . $q['id']] ?? 0);
    }

    $result = $quizModel->saveAttempt($userId, $quizId, $answers);

    // Подготовим данные для разбора ответов
    foreach ($questions as $q) {
        $selectedId = $answers[(int) $q['id']] ?? 0;
        $correctOpt = null;
        $selectedOpt = null;
        $isCorrect = false;

        foreach ($q['options'] as $opt) {
            if ((bool) $opt['is_correct']) $correctOpt = $opt;
            if ((int) $opt['id'] === $selectedId) $selectedOpt = $opt;
        }
        if ($selectedOpt && (bool) $selectedOpt['is_correct']) $isCorrect = true;

        $reviewData[] = [
            'question'    => $q['question'],
            'options'     => $q['options'],
            'selected_id' => $selectedId,
            'correct_opt' => $correctOpt,
            'is_correct'  => $isCorrect,
        ];
    }
}

$lessonId  = (int) $quiz['lesson_id'];
$pageTitle = htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8');
require_once __DIR__ . '/views/header.php';
?>

<div class="quiz-wrap">

  <?php if ($result !== null): ?>
  <!-- ============================================================
       RESULTS PAGE
  ============================================================ -->
  <div class="quiz-header animate-in">
    <a href="<?= BASE_URL ?>/lesson.php?id=<?= $lessonId ?>" class="text-xs text-muted" style="display:inline-block;margin-bottom:12px;">
      ← Вернуться к уроку
    </a>
    <h1><?= $pageTitle ?></h1>
  </div>

  <!-- Score card -->
  <div class="result-card animate-in">
    <div class="result-score <?= $result['passed'] ? 'passed' : 'failed' ?>">
      <?= $result['score'] ?>%
    </div>
    <div class="result-label">
      <?= $result['passed'] ? '🎉 Тест сдан!' : '😔 Тест не сдан' ?>
    </div>
    <div class="result-sub">
      <?php if ($result['passed']): ?>
        Отличная работа! Вы успешно прошли проверку знаний.
      <?php else: ?>
        Не расстраивайтесь. Повторите материал и попробуйте снова.
        Минимальный балл для сдачи: <?= $result['pass_score'] ?>%.
      <?php endif; ?>
    </div>
  </div>

  <!-- Detail grid -->
  <div class="result-detail-grid animate-in">
    <div class="result-detail-item">
      <div class="val" style="color:var(--success);"><?= $result['correct'] ?></div>
      <div class="lbl">Правильных</div>
    </div>
    <div class="result-detail-item">
      <div class="val" style="color:#ef4444;"><?= $result['total'] - $result['correct'] ?></div>
      <div class="lbl">Ошибок</div>
    </div>
    <div class="result-detail-item">
      <div class="val"><?= $result['total'] ?></div>
      <div class="lbl">Всего вопросов</div>
    </div>
  </div>

  <!-- Actions -->
  <div class="flex gap-12 mb-32 animate-in">
    <a href="<?= BASE_URL ?>/lesson.php?id=<?= $lessonId ?>" class="btn btn-ghost btn-md">← К уроку</a>
    <a href="<?= BASE_URL ?>/quiz.php?id=<?= $quizId ?>" class="btn btn-primary btn-md">🔁 Пройти заново</a>
    <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-ghost btn-md">Все уроки</a>
  </div>

  <!-- Review answers -->
  <div class="animate-in">
    <div class="section-label mb-16">Разбор ответов</div>

    <?php foreach ($reviewData as $i => $rd): ?>
      <div class="review-card <?= $rd['is_correct'] ? 'correct' : 'wrong' ?>">
        <div class="review-q">
          <?= ($i + 1) ?>. <?= htmlspecialchars($rd['question'], ENT_QUOTES, 'UTF-8') ?>
          <?= $rd['is_correct'] ? ' <span style="color:var(--success);font-size:0.8rem;">✓</span>' : ' <span style="color:#ef4444;font-size:0.8rem;">✗</span>' ?>
        </div>

        <?php foreach ($rd['options'] as $opt): ?>
          <?php
            $isCorrectOpt  = (bool) $opt['is_correct'];
            $isSelectedOpt = (int) $opt['id'] === $rd['selected_id'];
            $cls = '';
            if ($isCorrectOpt) $cls = 'correct-ans';
            elseif ($isSelectedOpt && !$rd['is_correct']) $cls = 'user-wrong';
          ?>
          <div class="review-opt <?= $cls ?>">
            <?php if ($isCorrectOpt): ?>✓ <?php elseif ($isSelectedOpt): ?>✗ <?php else: ?>· <?php endif; ?>
            <?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <?php else: ?>
  <!-- ============================================================
       QUIZ FORM
  ============================================================ -->
  <div class="quiz-header animate-in">
    <a href="<?= BASE_URL ?>/lesson.php?id=<?= $lessonId ?>" class="quiz-back-link">
      ← Вернуться к уроку
    </a>
    <h1><?= $pageTitle ?></h1>
    <div class="quiz-meta">
      <span class="quiz-meta-item">📋 <?= count($questions) ?> вопросов</span>
      <span class="quiz-meta-sep">·</span>
      <span class="quiz-meta-item">🎯 Минимальный балл: <?= (int) $quiz['pass_score'] ?>%</span>
    </div>
    <!-- Progress bar (JS-controlled) -->
    <div class="quiz-progress-bar-wrap">
      <div class="quiz-progress-bar-fill" id="quizProgressBar" style="width:0%"></div>
    </div>
  </div>

  <?php if (empty($questions)): ?>
    <div class="card animate-in">
      <div class="card-body" style="text-align:center;padding:40px;">
        <p class="text-muted">К этому тесту пока нет вопросов.</p>
        <a href="<?= BASE_URL ?>/lesson.php?id=<?= $lessonId ?>" class="btn btn-ghost btn-md" style="margin-top:16px;">
          ← Вернуться к уроку
        </a>
      </div>
    </div>
  <?php else: ?>
    <form action="<?= BASE_URL ?>/quiz.php?id=<?= $quizId ?>" method="POST" id="quizForm">
      <input type="hidden" name="submit_quiz" value="1">

      <?php foreach ($questions as $i => $q): ?>
        <div class="question-card animate-in" id="qcard-<?= (int) $q['id'] ?>">
          <div class="question-number">Вопрос <?= ($i + 1) ?> из <?= count($questions) ?></div>
          <div class="question-text"><?= htmlspecialchars($q['question'], ENT_QUOTES, 'UTF-8') ?></div>

          <?php foreach ($q['options'] as $opt): ?>
            <label class="option-label" id="lbl-<?= (int) $opt['id'] ?>">
              <input
                type="radio"
                name="q_<?= (int) $q['id'] ?>"
                value="<?= (int) $opt['id'] ?>"
                data-qlabel="lbl-<?= (int) $opt['id'] ?>"
                data-qcard="qcard-<?= (int) $q['id'] ?>"
                onchange="onOptionChange(this)"
              >
              <span><?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>

      <div class="quiz-action-bar">
        <a href="<?= BASE_URL ?>/lesson.php?id=<?= $lessonId ?>" class="btn btn-ghost">← Отмена</a>
        <button type="submit" class="btn btn-primary" id="submitBtn">
          Завершить тест
        </button>
      </div>
      <p class="quiz-action-hint">
        Ответьте на все вопросы перед отправкой
      </p>
    </form>
  <?php endif; ?>
  <?php endif; ?>

</div>

<script>
(function() {
  const total = <?= count($questions) ?>;
  const answered = new Set();

  function onOptionChange(radio) {
    // Стиль выбранного варианта
    const cardId = radio.dataset.qcard;
    document.querySelectorAll('#' + cardId + ' .option-label').forEach(function(l) {
      l.classList.remove('selected');
    });
    document.getElementById(radio.dataset.qlabel).classList.add('selected');

    // Обновляем прогресс
    const name = radio.name;
    answered.add(name);
    const pct = total > 0 ? Math.round(answered.size / total * 100) : 0;
    const bar = document.getElementById('quizProgressBar');
    if (bar) bar.style.width = pct + '%';
  }

  // Валидация перед отправкой
  const form = document.getElementById('quizForm');
  if (form) {
    form.addEventListener('submit', function(e) {
      const radios = form.querySelectorAll('input[type=radio]');
      const names  = new Set(Array.from(radios).map(r => r.name));
      let allAnswered = true;
      names.forEach(function(name) {
        if (!form.querySelector('input[name="' + name + '"]:checked')) {
          allAnswered = false;
        }
      });
      if (!allAnswered) {
        e.preventDefault();
        showToast('Пожалуйста, ответьте на все вопросы перед отправкой.', 'info');
        // Highlight unanswered questions
        names.forEach(function(name) {
          if (!form.querySelector('input[name="' + name + '"]:checked')) {
            var card = form.querySelector('input[name="' + name + '"]');
            if (card) {
              var qcard = card.closest('.question-card');
              if (qcard) {
                qcard.style.borderColor = 'rgba(251,191,36,0.5)';
                qcard.style.background = 'rgba(251,191,36,0.04)';
                setTimeout(function() {
                  qcard.style.borderColor = '';
                  qcard.style.background = '';
                }, 3000);
              }
            }
          }
        });
        // Scroll to first unanswered
        var firstUnanswered = null;
        names.forEach(function(name) {
          if (!firstUnanswered && !form.querySelector('input[name="' + name + '"]:checked')) {
            firstUnanswered = form.querySelector('input[name="' + name + '"]');
          }
        });
        if (firstUnanswered) {
          firstUnanswered.closest('.question-card').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }
    });
  }

  // Expose to global
  window.onOptionChange = onOptionChange;
})();
</script>

<?php require_once __DIR__ . '/views/footer.php'; ?>
