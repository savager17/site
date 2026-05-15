<?php
/**
 * admin_quiz.php — Детальный редактор теста. PHP 8.0+
 * Просмотр и управление вопросами конкретного теста.
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';

AuthController::requireTeacher();
$user      = AuthController::currentUser();
$adminCtrl = new AdminController();

$quizId = (int) ($_GET['id'] ?? 0);
if ($quizId === 0) { header('Location: ' . BASE_URL . '/admin.php?tab=tab-quizzes'); exit; }

$quiz = $adminCtrl->getQuizWithQuestions($quizId);
if (!$quiz) { header('Location: ' . BASE_URL . '/admin.php?tab=tab-quizzes&error=Тест+не+найден'); exit; }

$success = htmlspecialchars($_GET['success'] ?? '', ENT_QUOTES, 'UTF-8');
$error   = htmlspecialchars($_GET['error']   ?? '', ENT_QUOTES, 'UTF-8');

$pageTitle = 'Редактор: ' . htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8');
require_once __DIR__ . '/views/header.php';
?>

<div class="container">

  <!-- Breadcrumb -->
  <div class="lesson-breadcrumb animate-in mb-24">
    <a href="<?= BASE_URL ?>/admin.php?tab=tab-quizzes">Тесты</a>
    <span>›</span>
    <span><?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?></span>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success" data-autohide>✓ <?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error" data-autohide>⚠️ <?= $error ?></div>
  <?php endif; ?>

  <!-- Quiz info header -->
  <div class="card animate-in mb-24">
    <div class="card-body">
      <div class="flex justify-between" style="flex-wrap:wrap;gap:16px;align-items:center;">
        <div>
          <h1 style="font-size:1.4rem;font-weight:800;margin-bottom:4px;">
            🧪 <?= htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') ?>
          </h1>
          <p class="text-sm text-muted">
            Урок: <strong><?= htmlspecialchars($quiz['lesson_title'], ENT_QUOTES, 'UTF-8') ?></strong>
            · Минимальный балл: <strong><?= (int) $quiz['pass_score'] ?>%</strong>
            · Вопросов: <strong><?= count($quiz['questions']) ?></strong>
          </p>
        </div>
        <div class="flex gap-8">
          <a href="<?= BASE_URL ?>/lesson.php?id=<?= (int) $quiz['lesson_id'] ?>" class="btn btn-ghost btn-sm" target="_blank">
            👁 Урок
          </a>
          <a href="<?= BASE_URL ?>/quiz.php?id=<?= $quizId ?>" class="btn btn-ghost btn-sm" target="_blank">
            ▶ Пройти тест
          </a>
          <a href="<?= BASE_URL ?>/admin.php?tab=tab-quizzes" class="btn btn-ghost btn-sm">← Назад</a>
        </div>
      </div>

      <?php if ($quiz['stats']['total_attempts'] > 0): ?>
        <div class="quiz-stats-row" style="margin-top:14px;">
          <span class="quiz-stat-pill">Всего попыток: <?= (int) $quiz['stats']['total_attempts'] ?></span>
          <span class="quiz-stat-pill" style="color:var(--success);border-color:rgba(74,222,128,.25);">
            Сдано: <?= (int) $quiz['stats']['passed_count'] ?>
          </span>
          <span class="quiz-stat-pill">Средний балл: <?= (int) $quiz['stats']['avg_score'] ?>%</span>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Add question form -->
  <div class="card animate-in mb-24">
    <div class="card-body">
      <h3 class="font-bold mb-16">➕ Добавить вопрос</h3>
      <form action="<?= BASE_URL ?>/actions/add_question.php" method="POST" id="addQuestionForm">
      <?= csrf_field() ?>
        <input type="hidden" name="quiz_id" value="<?= $quizId ?>">
        <input type="hidden" name="redirect_quiz" value="1">

        <div class="form-group">
          <label class="form-label">Текст вопроса *</label>
          <textarea class="form-control" name="question" rows="2"
                    placeholder="Введите вопрос..." required></textarea>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="form-group" style="margin-bottom:8px;">
              <label class="form-label" style="display:flex;align-items:center;gap:8px;">
                <input type="radio" name="correct" value="<?= $i ?>" <?= $i === 0 ? 'required' : '' ?>
                       style="accent-color:var(--success);">
                Вариант <?= $i + 1 ?>
                <?php if ($i === 0): ?><span style="font-size:0.7rem;color:var(--text-secondary);">(отметьте верный)</span><?php endif; ?>
              </label>
              <input class="form-control" type="text" name="option_<?= $i ?>"
                     placeholder="Ответ <?= $i + 1 ?>" required>
            </div>
          <?php endfor; ?>
        </div>

        <button type="submit" class="btn btn-primary btn-md">Добавить вопрос</button>
      </form>
    </div>
  </div>

  <!-- Questions list -->
  <div class="section-label mb-16">Вопросы теста (<?= count($quiz['questions']) ?>)</div>

  <?php if (empty($quiz['questions'])): ?>
    <div class="card animate-in">
      <div class="card-body" style="text-align:center;padding:40px;">
        <p class="text-muted">Вопросов пока нет. Добавьте первый выше.</p>
      </div>
    </div>
  <?php else: ?>
    <?php foreach ($quiz['questions'] as $qi => $q): ?>
      <div class="question-edit-card animate-in" id="qblock-<?= (int) $q['id'] ?>">
        <div class="flex justify-between" style="align-items:flex-start;margin-bottom:10px;">
          <div class="q-text">
            <span class="question-number" style="display:inline;">Вопрос <?= $qi + 1 ?>.</span>
            <?= htmlspecialchars($q['question'], ENT_QUOTES, 'UTF-8') ?>
          </div>
          <div class="flex gap-8" style="flex-shrink:0;margin-left:12px;">
            <button class="btn btn-ghost btn-sm"
                    onclick="openEditQuestion(<?= (int) $q['id'] ?>, this)"
                    data-question="<?= htmlspecialchars($q['question'], ENT_QUOTES, 'UTF-8') ?>"
                    data-sort="<?= (int) $q['sort_order'] ?>"
                    <?php foreach ($q['options'] as $oi => $opt): ?>
                    data-opt-<?= $oi ?>="<?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?>"
                    data-correct-<?= $oi ?>="<?= (int) $opt['is_correct'] ?>"
                    <?php endforeach; ?>
            >✏️ Изменить</button>
            <a href="<?= BASE_URL ?>/actions/delete_question.php?id=<?= (int) $q['id'] ?>&amp;quiz_id=<?= $quizId ?>&amp;<?= csrf_url() ?>"
               class="btn btn-danger btn-sm"
               data-confirm="Удалить вопрос?">🗑</a>
          </div>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:6px;">
          <?php foreach ($q['options'] as $opt): ?>
            <span class="option-pill <?= $opt['is_correct'] ? 'correct' : '' ?>">
              <?= $opt['is_correct'] ? '✓ ' : '' ?><?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

</div>


<!-- ================================================================
     MODAL: Edit Question
================================================================ -->
<div class="modal-overlay" id="modalEditQuestion">
  <div class="modal" style="max-width:580px;">
    <div class="modal-header">
      <h3 class="modal-title">Редактировать вопрос</h3>
      <button class="modal-close" data-modal-close>✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/edit_question.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="editQId">
      <input type="hidden" name="quiz_id" value="<?= $quizId ?>">
      <div class="modal-body">

        <div class="form-group">
          <label class="form-label">Вопрос *</label>
          <textarea class="form-control" name="question" id="editQText" rows="3" required></textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Порядок сортировки</label>
          <input class="form-control" type="number" name="sort_order" id="editQSort" min="0">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="display:flex;align-items:center;justify-content:space-between;">
                <span>Вариант <?= $i + 1 ?></span>
                <label style="display:flex;align-items:center;gap:5px;font-weight:500;color:var(--text-secondary);cursor:pointer;font-size:0.78rem;">
                  <input type="radio" name="correct" value="<?= $i ?>" id="editCorrect<?= $i ?>"
                         style="accent-color:#4ade80;" required>
                  верный
                </label>
              </label>
              <input class="form-control" type="text" name="option_<?= $i ?>"
                     id="editOpt<?= $i ?>" placeholder="Ответ <?= $i + 1 ?>" required>
            </div>
          <?php endfor; ?>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-modal-close>Отмена</button>
        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      </div>
    </form>
  </div>
</div>


<script>
function openEditQuestion(qId, btn) {
  document.getElementById('editQId').value   = qId;
  document.getElementById('editQText').value = btn.dataset.question;
  document.getElementById('editQSort').value = btn.dataset.sort || 0;

  for (var i = 0; i < 4; i++) {
    var optEl = document.getElementById('editOpt' + i);
    if (optEl) optEl.value = btn.dataset['opt' + i] || '';

    var radEl = document.getElementById('editCorrect' + i);
    if (radEl) radEl.checked = btn.dataset['correct' + i] === '1';
  }

  var overlay = document.getElementById('modalEditQuestion');
  if (overlay) overlay.classList.add('active');
}
</script>

<?php require_once __DIR__ . '/views/footer.php'; ?>
