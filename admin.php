<?php
/**
 * admin.php — Панель администратора. PHP 8.0+
 * Вкладки: Статистика · Уроки · Категории · Тесты · Пользователи
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/models/Quiz.php';

AuthController::requireAdminOrTeacher();
$user      = AuthController::currentUser();
$isTeacher = ($user['role'] ?? '') === 'teacher';
$isAdmin   = ($user['role'] ?? '') === 'admin';

// ── WYSIWYG Editor renderer ──────────────────────────────────────
function renderEditor($taId, $fileId, $statusId) {
  $previewId = str_replace(['lessonContentAdd','editLessonContent'], ['lessonPreviewAdd','lessonPreviewEdit'], $taId);
  ob_start(); ?>
  <div class="rich-editor" id="editor-<?= $taId ?>">
    <div class="rich-editor-toolbar">
      <div class="re-group">
        <button type="button" class="re-btn re-tab active" onclick="reTab('<?= $taId ?>','code',this)" title="HTML-код">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg> Код
        </button>
        <button type="button" class="re-btn re-tab" onclick="reTab('<?= $taId ?>','preview',this)" title="Предпросмотр">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> Превью
        </button>
        <button type="button" class="re-btn re-tab" onclick="reTab('<?= $taId ?>','split',this)" title="Код + Превью">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="9" height="18" rx="1"/><rect x="13" y="3" width="9" height="18" rx="1"/></svg> Split
        </button>
      </div>
      <div class="re-divider"></div>
      <div class="re-group">
        <button type="button" class="re-btn" onclick="reWrap('<?= $taId ?>','h2')" title="Заголовок раздела (H2)"><b style="font-size:12px">H2</b></button>
        <button type="button" class="re-btn" onclick="reWrap('<?= $taId ?>','h3')" title="Подзаголовок (H3)"><b style="font-size:11px">H3</b></button>
        <button type="button" class="re-btn" onclick="reWrap('<?= $taId ?>','p')" title="Параграф текста">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 4v16M6 4h10a4 4 0 0 1 0 8H6"/></svg>
        </button>
      </div>
      <div class="re-divider"></div>
      <div class="re-group">
        <button type="button" class="re-btn" onclick="reWrap('<?= $taId ?>','strong')" title="Жирный текст (выдели текст, затем нажми)">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 4h8a4 4 0 0 1 0 8H6z"/><path d="M6 12h9a4 4 0 0 1 0 8H6z"/></svg>
        </button>
        <button type="button" class="re-btn" onclick="reWrap('<?= $taId ?>','em')" title="Курсив">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg>
        </button>
        <button type="button" class="re-btn" onclick="reWrap('<?= $taId ?>','code')" title="Инлайн-код — короткий термин или выражение">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
        </button>
      </div>
      <div class="re-divider"></div>
      <div class="re-group">
        <button type="button" class="re-btn" onclick="reInsertPre('<?= $taId ?>')" title="Блок кода — вставляет &lt;pre&gt;&lt;code&gt;...&lt;/code&gt;&lt;/pre&gt;">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="18" rx="2"/><path d="M8 10l-3 3 3 3M16 10l3 3-3 3M12 8l-2 8"/></svg>
          <span>Блок кода</span>
        </button>
        <button type="button" class="re-btn" onclick="reInsertList('<?= $taId ?>','ul')" title="Маркированный список">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4" cy="6" r="1.5" fill="currentColor" stroke="none"/><circle cx="4" cy="12" r="1.5" fill="currentColor" stroke="none"/><circle cx="4" cy="18" r="1.5" fill="currentColor" stroke="none"/></svg>
          <span>• Список</span>
        </button>
        <button type="button" class="re-btn" onclick="reInsertList('<?= $taId ?>','ol')" title="Нумерованный список">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4M4 10h2M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>
          <span>1. Список</span>
        </button>
      </div>
      <div class="re-divider"></div>
      <div class="re-group" style="margin-left:auto;">
        <input type="file" id="<?= $fileId ?>" accept=".docx" style="display:none;"
               onchange="importDocxToTextarea(this,'<?= $taId ?>','<?= $statusId ?>')">
        <button type="button" class="re-btn re-docx-btn" onclick="document.getElementById('<?= $fileId ?>').click()" title="Загрузить Word-документ — автоматически конвертируется в HTML">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="12" x2="12" y2="18"/><polyline points="9 15 12 12 15 15"/></svg>
          Загрузить .docx
        </button>
        <span id="<?= $statusId ?>" class="re-status"></span>
      </div>
    </div>

    <!-- Подсказки -->
    <div class="re-hints">
      <span>💡 Проще всего загрузить <b>.docx</b> — всё сконвертируется автоматически</span>
      <span class="re-hints-sep">·</span>
      <span>Выдели текст → нажми кнопку чтобы обернуть тегом</span>
      <span class="re-hints-sep">·</span>
      <span><kbd>Ctrl+Z</kbd> — отменить</span>
    </div>

    <!-- Тело редактора -->
    <div class="re-body" id="re-body-<?= $taId ?>">
      <div class="re-pane re-code-pane" id="re-code-<?= $taId ?>">
        <textarea class="re-textarea" name="content" id="<?= $taId ?>"
                  placeholder="Введите HTML вручную или загрузите .docx выше..." required
                  oninput="reUpdatePreview('<?= $taId ?>')"></textarea>
      </div>
      <div class="re-pane re-preview-pane" id="re-preview-<?= $taId ?>" style="display:none;">
        <div class="lesson-content-body re-preview-inner" id="<?= $previewId ?>">
          <p style="color:var(--text-secondary);font-style:italic;opacity:.5;">Превью появится после ввода HTML или загрузки .docx</p>
        </div>
      </div>
    </div>
  </div>
  <?php
  return ob_get_clean();
}

$adminCtrl = new AdminController();
$data      = $adminCtrl->dashboard($isTeacher ? (int) $user['id'] : null);

$usersCount      = $data['users_count'];
$lessonsCount    = $data['lessons_count'];
$categories      = $data['categories'];
$lessons         = $data['lessons'];
$users           = $data['users'];
$globalStats     = $data['global_stats'];
$quizzes         = $data['quizzes'];
$quizStats       = $data['quiz_stats'];
$teacherStats    = $data['teacher_stats'];    // null для admin
$teacherQStats   = $data['teacher_quiz_stats']; // null для admin

// Карта lesson_id → quiz для быстрого доступа
$lessonHasQuiz = [];
foreach ($quizzes as $qz) {
    $lessonHasQuiz[(int) $qz['lesson_id']] = $qz;
}

// Уроки без теста
$lessonsWithoutQuiz = array_filter($lessons, fn($l) => !isset($lessonHasQuiz[(int) $l['id']]));

$success = htmlspecialchars($_GET['success'] ?? '', ENT_QUOTES, 'UTF-8');
$error   = htmlspecialchars($_GET['error']   ?? '', ENT_QUOTES, 'UTF-8');
$activeTab = htmlspecialchars($_GET['tab']   ?? 'tab-lessons', ENT_QUOTES, 'UTF-8');

$pageTitle = 'Панель администратора';
require_once __DIR__ . '/views/header.php';
?>

<div class="container">

  <div class="mb-32">
    <h1 class="page-title">Панель администратора</h1>
    <p class="page-subtitle">Управление уроками, тестами, категориями и пользователями</p>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success" data-autohide>✓ <?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error" data-autohide>⚠️ <?= $error ?></div>
  <?php endif; ?>

  <!-- Stats grid -->
  <?php if ($isAdmin): ?>
  <!-- ── Администратор: глобальная статистика ── -->
  <?php
    $teachersCount = count(array_filter($users, fn($u) => $u['role'] === 'teacher'));
    $groupsCount   = count($data['groups']);
  ?>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:12px;">

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;transition:background .2s;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">👥 Пользователи</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $usersCount ?></div>
      <div style="font-size:0.775rem;color:#666;">всего зарегистрировано</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">🎓 Преподаватели</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $teachersCount ?></div>
      <div style="font-size:0.775rem;color:#666;">из <?= $usersCount ?> пользователей</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">🏫 Группы</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $groupsCount ?></div>
      <div style="font-size:0.775rem;color:#666;">учебных групп</div>
    </div>

  </div>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:32px;">

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">📚 Уроки</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $lessonsCount ?></div>
      <div style="font-size:0.775rem;color:#666;">всего в системе</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">🗂 Категории</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= count($categories) ?></div>
      <div style="font-size:0.775rem;color:#666;">разделов контента</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">🧪 Тесты</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= count($quizzes) ?></div>
      <div style="font-size:0.775rem;color:#666;">создано тестов</div>
    </div>

  </div>

  <?php else: /* ── Преподаватель: личная статистика ── */ ?>

  <?php
    $tGroups   = (int) ($teacherStats['groups_count']   ?? 0);
    $tStudents = (int) ($teacherStats['students_count'] ?? 0);
    $tLessons  = (int) ($teacherStats['lessons_count']  ?? 0);
    $tQuizzes  = (int) ($teacherQStats['quizzes_count'] ?? 0);
    $tAvg      = (int) ($teacherQStats['avg_score']     ?? 0);
    $tPassed   = (int) ($teacherQStats['passed_count']  ?? 0);
  ?>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:12px;">

    <div style="background:rgba(99,102,241,0.06);border:1px solid rgba(99,102,241,0.2);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:rgba(99,102,241,0.8);letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">👥 Мои группы</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $tGroups ?></div>
      <div style="font-size:0.775rem;color:#666;">активных групп</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">🎓 Студенты</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $tStudents ?></div>
      <div style="font-size:0.775rem;color:#666;">в моих группах</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">📚 Уроки</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $tLessons ?></div>
      <div style="font-size:0.775rem;color:#666;">в моих группах</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">🧪 Тесты</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $tQuizzes ?></div>
      <div style="font-size:0.775rem;color:#666;">доступно студентам</div>
    </div>

  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:32px;">

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">✅ Сдано тестов</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:4px;"><?= $tPassed ?></div>
      <div style="font-size:0.775rem;color:#666;">успешных попыток моих студентов</div>
    </div>

    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:14px;padding:22px 20px;">
      <div style="font-size:0.7rem;font-weight:600;color:#666;letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;">📈 Средний балл моих студентов</div>
      <div style="font-size:2rem;font-weight:900;letter-spacing:-0.05em;color:#f0f0f0;line-height:1;margin-bottom:6px;"><?= $tAvg ?>%</div>
      <div style="height:3px;background:rgba(255,255,255,0.08);border-radius:100px;overflow:hidden;">
        <div style="height:100%;width:<?= min(100,$tAvg) ?>%;background:rgba(74,222,128,0.7);border-radius:100px;"></div>
      </div>
    </div>

  </div>
  <?php endif; ?>

  <!-- TABS -->
  <div class="tabs">
    <button class="tab-btn <?= $activeTab === 'tab-lessons' ? 'active' : '' ?>" data-tab="tab-lessons">📚 Уроки</button>
    <button class="tab-btn <?= $activeTab === 'tab-quizzes' ? 'active' : '' ?>" data-tab="tab-quizzes">
      🧪 Тесты <span class="quiz-count-badge"><?= count($quizzes) ?></span>
    </button>
    <button class="tab-btn <?= $activeTab === 'tab-categories' ? 'active' : '' ?>" data-tab="tab-categories">🗂 Категории</button>
  <?php if ($isAdmin): ?>
    <button class="tab-btn <?= $activeTab === 'tab-users' ? 'active' : '' ?>" data-tab="tab-users">👥 Пользователи</button>
  <?php endif; ?>
  </div>

  <!-- ================================================================
       TAB: LESSONS
  ================================================================ -->
  <div id="tab-lessons" class="tab-pane <?= $activeTab === 'tab-lessons' ? 'active' : '' ?>">
    <?php if ($isAdmin): ?>
    <div class="alert" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);border-radius:var(--radius-sm);padding:10px 16px;margin-bottom:16px;color:var(--text-secondary);font-size:0.82rem;">
      👁 Режим просмотра — создавать и редактировать уроки может только преподаватель
    </div>
    <?php endif; ?>
    <?php if ($isTeacher): ?>
    <div class="flex" style="justify-content:flex-end;margin-bottom:16px;">
      <button class="btn btn-primary" data-modal-open="modalAddLesson">+ Добавить урок</button>
    </div>
    <?php endif; ?>

    <div class="card animate-in" style="overflow:hidden;">
      <div style="max-height:420px;overflow-y:auto;overflow-x:auto;border:1px solid var(--border);border-radius:var(--radius-md);">
        <table style="width:100%;border-collapse:collapse;font-size:.875rem;">
          <thead style="position:sticky;top:0;z-index:3;background:#0d1117;">
            <tr>
              <th>#</th>
              <th>Название</th>
              <th>Категория</th>
              <th>Порядок</th>
              <th>Тест</th>
              <th>Дата</th>
              <?php if ($isTeacher): ?><th>Действия</th><?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($lessons)): ?>
              <tr><td colspan="<?= $isTeacher ? 7 : 6 ?>" class="text-center text-muted" style="padding:32px;">Уроков нет.</td></tr>
            <?php else: ?>
              <?php foreach ($lessons as $lesson): ?>
                <?php $qz = $lessonHasQuiz[(int) $lesson['id']] ?? null; ?>
                <tr>
                  <td class="text-muted text-xs"><?= (int) $lesson['id'] ?></td>
                  <td>
                    <a href="<?= BASE_URL ?>/lesson.php?id=<?= (int) $lesson['id'] ?>" class="font-bold" style="color:var(--text-primary);" target="_blank">
                      <?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                  </td>
                  <td>
                    <span class="lesson-category-tag" style="font-size:0.72rem;">
                      <?= htmlspecialchars($lesson['category_name'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  </td>
                  <td class="text-muted text-xs"><?= (int) $lesson['sort_order'] ?></td>
                  <td>
                    <?php if ($qz): ?>
                      <span class="badge" style="background:rgba(99,102,241,0.1);color:var(--accent);font-size:0.7rem;">✓ Есть</span>
                    <?php else: ?>
                      <span class="badge" style="background:rgba(0,0,0,0.03);color:var(--text-secondary);font-size:0.7rem;">— Нет</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-muted text-xs"><?= date('d.m.Y', strtotime($lesson['created_at'])) ?></td>
                  <?php if ($isTeacher): ?>
                  <td>
                    <div class="flex gap-8">
                      <button class="btn btn-ghost btn-sm"
                              data-modal-open="modalEditLesson"
                              data-edit-lesson="<?= (int) $lesson['id'] ?>"
                              data-title="<?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?>"
                              data-content="<?= htmlspecialchars($lesson['content'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                              data-category="<?= (int) $lesson['category_id'] ?>"
                              data-sort-order="<?= (int) $lesson['sort_order'] ?>">
                        ✏️
                      </button>
                      <a href="<?= BASE_URL ?>/actions/delete_lesson.php?id=<?= (int) $lesson['id'] ?>&<?= csrf_url() ?>"
                         class="btn btn-danger btn-sm"
                         data-confirm="Удалить урок «<?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?>»?">
                        🗑
                      </a>
                    </div>
                  </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div><!-- /tab-lessons -->

  <!-- ================================================================
       TAB: QUIZZES
  ================================================================ -->
  <div id="tab-quizzes" class="tab-pane <?= $activeTab === 'tab-quizzes' ? 'active' : '' ?>">

    <?php if ($isAdmin): ?>
    <div class="alert" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);border-radius:var(--radius-sm);padding:10px 16px;margin-bottom:16px;color:var(--text-secondary);font-size:0.82rem;">
      👁 Режим просмотра — создавать и редактировать тесты может только преподаватель
    </div>
    <?php endif; ?>
    <div class="card animate-in mb-24">
      <div class="card-body">

        <!-- Create quiz form -->
        <?php if (!$isAdmin): ?>
        <form action="<?= BASE_URL ?>/actions/add_quiz.php" method="POST">
      <?= csrf_field() ?>
          <?php if (empty($lessonsWithoutQuiz)): ?>
            <p class="text-xs text-muted" style="margin-bottom:8px;">Все уроки уже имеют тест.</p>
          <?php endif; ?>
          <div style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:12px;align-items:flex-end;">
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">Урок</label>
              <select class="form-control" name="lesson_id" required>
                <option value="">— Выберите урок —</option>
                <?php foreach ($lessonsWithoutQuiz as $l): ?>
                  <option value="<?= (int) $l['id'] ?>">
                    <?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?>
                    (<?= htmlspecialchars($l['category_name'], ENT_QUOTES, 'UTF-8') ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">Название теста</label>
              <input class="form-control" type="text" name="title" placeholder="Проверочный тест" maxlength="255">
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">Мин. % для сдачи</label>
              <input class="form-control" type="number" name="pass_score" value="60" min="1" max="100">
            </div>
            <div style="display:flex;flex-direction:column;justify-content:flex-end;">
              <label class="form-label" style="visibility:hidden;margin-bottom:0;">.</label>
              <button type="submit" class="btn btn-primary">Создать тест</button>
            </div>
          </div>
        </form>
        <?php endif; ?>

        <hr style="border:none;border-top:1px solid var(--border);margin:20px 0;">

        <!-- Quizzes list (scrollable) -->
        <h3 class="font-bold mb-16">📋 Список тестов</h3>
        <div style="max-height:480px;overflow-y:auto;padding-right:4px;">
          <?php if (empty($quizzes)): ?>
            <p class="text-muted text-sm">Тестов пока нет.</p>
          <?php else: ?>
            <?php foreach ($quizzes as $qz): ?>
              <div style="border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px 16px;margin-bottom:10px;">
                <div class="flex justify-between" style="align-items:flex-start;">
                  <div style="flex:1;">
                    <div class="font-bold" style="font-size:0.9rem;margin-bottom:2px;">
                      <?= htmlspecialchars($qz['title'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <div class="text-xs text-muted" style="margin-bottom:6px;">
                      <?= htmlspecialchars($qz['lesson_title'], ENT_QUOTES, 'UTF-8') ?>
                      · <?= htmlspecialchars($qz['category_name'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <div class="quiz-stats-row">
                      <span class="quiz-stat-pill"><?= (int) $qz['questions_count'] ?> вопросов</span>
                      <span class="quiz-stat-pill">Мин. <?= (int) $qz['pass_score'] ?>%</span>
                    </div>
                  </div>
                  <?php if (!$isAdmin): ?>
                  <div class="flex gap-8" style="flex-shrink:0;margin-left:12px;">
                    <button class="btn btn-ghost btn-sm"
                            data-modal-open="modalEditQuiz"
                            data-quiz-id="<?= (int) $qz['id'] ?>"
                            data-quiz-title="<?= htmlspecialchars($qz['title'], ENT_QUOTES, 'UTF-8') ?>"
                            data-quiz-pass-score="<?= (int) $qz['pass_score'] ?>">
                      ✏️
                    </button>
                    <button class="btn btn-ghost btn-sm"
                            onclick="openAddQuestion(<?= (int) $qz['id'] ?>, '<?= htmlspecialchars(addslashes($qz['title']), ENT_QUOTES, 'UTF-8') ?>')">
                      ➕ Вопрос
                    </button>
                    <button class="btn btn-ghost btn-sm" style="color:#60a5fa;"
                            onclick="openDocxQuizImport(<?= (int) $qz['id'] ?>, '<?= htmlspecialchars(addslashes($qz['title']), ENT_QUOTES, 'UTF-8') ?>')">
                      📄 Загрузить .docx
                    </button>
                    <input type="file" id="docxQuizFile_<?= (int) $qz['id'] ?>" accept=".docx" style="display:none;"
                           onchange="handleDocxQuizFile(this, <?= (int) $qz['id'] ?>)">
                    <a href="<?= BASE_URL ?>/admin_quiz.php?id=<?= (int) $qz['id'] ?>"
                       class="btn btn-ghost btn-sm">📝 Редактировать</a>
                    <a href="<?= BASE_URL ?>/actions/delete_quiz.php?id=<?= (int) $qz['id'] ?>&amp;<?= csrf_url() ?>"
                       class="btn btn-danger btn-sm"
                       data-confirm="Удалить тест «<?= htmlspecialchars($qz['title'], ENT_QUOTES, 'UTF-8') ?>» и все его вопросы?">
                      🗑
                    </a>
                  </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

      </div>
    </div>


  </div><!-- /tab-quizzes -->

  <!-- ================================================================
       TAB: CATEGORIES
  ================================================================ -->
  <div id="tab-categories" class="tab-pane <?= $activeTab === 'tab-categories' ? 'active' : '' ?>">
    <?php if (!$isAdmin): ?>
    <div class="alert" style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);border-radius:var(--radius-sm);padding:10px 16px;margin-bottom:16px;color:var(--text-secondary);font-size:0.82rem;">
      👁 Режим просмотра — добавлять и удалять категории может только администратор
    </div>
    <?php endif; ?>
    <div style="display:grid;grid-template-columns:<?= $isAdmin ? '1fr 1fr' : '1fr' ?>;gap:24px;align-items:start;">

      <?php if ($isAdmin): ?>
      <div class="card animate-in">
        <div class="card-body">
          <h3 class="font-bold mb-16">Добавить категорию</h3>
          <form action="<?= BASE_URL ?>/actions/add_category.php" method="POST">
      <?= csrf_field() ?>
            <div class="form-group">
              <label class="form-label">Название</label>
              <input class="form-control" type="text" name="name"
                     placeholder="Например: Алгоритмы" required maxlength="128">
            </div>
            <button type="submit" class="btn btn-primary w-full">Создать</button>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <div class="card animate-in">
        <div class="card-body">
          <h3 class="font-bold mb-16">Список категорий</h3>
          <?php if (empty($categories)): ?>
            <p class="text-muted text-sm">Категорий пока нет.</p>
          <?php else: ?>
            <?php foreach ($categories as $cat): ?>
              <div style="display:flex;align-items:center;justify-content:space-between;
                          padding:10px 14px;background:rgba(0,0,0,0.02);
                          border-radius:var(--radius-sm);border:1px solid var(--border);margin-bottom:8px;">
                <span class="font-bold" style="font-size:0.9rem;">
                  <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                <?php if ($isAdmin): ?>
                <a href="<?= BASE_URL ?>/actions/delete_category.php?id=<?= (int) $cat['id'] ?>&amp;<?= csrf_url() ?>"
                   class="btn btn-danger btn-sm"
                   data-confirm="Удалить категорию «<?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>»? Все уроки тоже удалятся!">
                  🗑
                </a>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div><!-- /tab-categories -->

  <!-- ================================================================
       TAB: USERS
  ================================================================ -->
  <?php if ($isAdmin): ?>
  <div id="tab-users" class="tab-pane <?= $activeTab === 'tab-users' ? 'active' : '' ?>">
    <?php
      require_once __DIR__ . '/models/Group.php';
      $groupModelAdmin = new Group();
      $usersAdmin    = array_filter($users, fn($u) => $u['role'] === 'admin');
      $usersTeacher  = array_filter($users, fn($u) => $u['role'] === 'teacher');
      $usersStudent  = array_filter($users, fn($u) => $u['role'] === 'user');
    ?>

    <!-- АДМИНИСТРАТОРЫ -->
    <div class="users-role-section mb-28">
      <div class="users-role-header">
        <span class="users-role-icon">👑</span>
        <span class="users-role-title">Администраторы</span>
        <span class="users-role-count"><?= count($usersAdmin) ?></span>
      </div>
      <div class="users-role-grid">
        <?php if (empty($usersAdmin)): ?>
          <div class="text-muted text-sm" style="padding:12px 0;">Нет администраторов</div>
        <?php else: ?>
          <?php foreach ($usersAdmin as $u): ?>
            <div class="user-card user-card--admin animate-in">
              <div class="user-card-avatar"><?= render_avatar($u['login'], $u['avatar_path'] ?? null, 40) ?></div>
              <div class="user-card-info">
                <div class="user-card-login"><?= display_name($u) ?></div>
                <div class="text-xs text-muted"><?= htmlspecialchars($u['login'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="user-card-date"><?= date('d.m.Y', strtotime($u['created_at'])) ?></div>
              </div>
              <span class="badge badge-admin" style="margin-left:auto;flex-shrink:0;">👑 admin</span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- ПРЕПОДАВАТЕЛИ -->
    <div class="users-role-section mb-28">
      <div class="users-role-header">
        <span class="users-role-icon">🎓</span>
        <span class="users-role-title">Преподаватели</span>
        <span class="users-role-count"><?= count($usersTeacher) ?></span>
      </div>
      <div class="users-role-grid">
        <?php if (empty($usersTeacher)): ?>
          <div class="text-muted text-sm" style="padding:12px 0;">Нет преподавателей</div>
        <?php else: ?>
          <?php foreach ($usersTeacher as $t): ?>
            <?php $tSubjects = $groupModelAdmin->getTeacherSubjects((int)$t['id']); ?>
            <div class="user-card user-card--teacher animate-in">
              <div class="user-card-avatar"><?= render_avatar($t['login'], $t['avatar_path'] ?? null, 40) ?></div>
              <div class="user-card-info">
                <div class="user-card-login"><?= display_name($t) ?></div>
                <div class="text-xs text-muted"><?= htmlspecialchars($t['login'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="user-card-subjects">
                  <?php if (empty($tSubjects)): ?>
                    <span class="text-xs text-muted">Предметов не назначено</span>
                  <?php else: ?>
                    <?php foreach ($tSubjects as $s): ?>
                      <span class="user-subject-chip">
                        <?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?>
                        <form action="<?= BASE_URL ?>/actions/group.php" method="POST" style="margin:0;display:inline;">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action"      value="remove_teacher_subject">
                          <input type="hidden" name="teacher_id"  value="<?= $t['id'] ?>">
                          <input type="hidden" name="category_id" value="<?= $s['id'] ?>">
                          <button type="button" class="user-subject-remove"
                            data-confirm="<?= htmlspecialchars('Убрать предмет «' . $s['name'] . '» у учителя?', ENT_QUOTES) ?>"
                            data-form-submit title="Убрать">✕</button>
                        </form>
                      </span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
              <div class="user-card-actions">
                <form method="POST" action="<?= BASE_URL ?>/actions/change_role.php">
                  <?= csrf_field() ?>
                  <input type="hidden" name="user_id" value="<?= $t['id'] ?>">
                  <button type="submit" name="role" value="user"
                    class="user-role-btn user-role-btn--demote"
                    data-confirm="<?= htmlspecialchars('Снять роль преподавателя у ' . $t['login'] . '?', ENT_QUOTES) ?>">
                    → студент
                  </button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- СТУДЕНТЫ -->
    <div class="users-role-section">
      <div class="users-role-header">
        <span class="users-role-icon">👤</span>
        <span class="users-role-title">Студенты</span>
        <span class="users-role-count"><?= count($usersStudent) ?></span>
      </div>
      <div class="users-role-grid">
        <?php if (empty($usersStudent)): ?>
          <div class="text-muted text-sm" style="padding:12px 0;">Нет студентов</div>
        <?php else: ?>
          <?php foreach ($usersStudent as $u): ?>
            <div class="user-card user-card--student animate-in">
              <div class="user-card-avatar"><?= render_avatar($u['login'], $u['avatar_path'] ?? null, 40) ?></div>
              <div class="user-card-info">
                <div class="user-card-login"><?= display_name($u) ?></div>
                <div class="text-xs text-muted"><?= htmlspecialchars($u['login'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="user-card-date"><?= date('d.m.Y', strtotime($u['created_at'])) ?></div>
              </div>
              <div class="user-card-actions">
                <form method="POST" action="<?= BASE_URL ?>/actions/change_role.php">
                  <?= csrf_field() ?>
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <button type="submit" name="role" value="teacher" class="user-role-btn user-role-btn--promote">
                    → преподаватель
                  </button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div><!-- /tab-users -->
  <?php endif; ?>

</div><!-- /container -->


<!-- ================================================================
     MODAL: Add Lesson
================================================================ -->
<div class="modal-overlay" id="modalAddLesson">
  <div class="modal" style="max-width:860px;">
    <div class="modal-header">
      <h3 class="modal-title">Добавить урок</h3>
      <button class="modal-close" data-modal-close>✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/add_lesson.php" method="POST">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="form-group" style="grid-column:1/-1;">
            <label class="form-label">Название урока *</label>
            <input class="form-control" type="text" name="title"
                   placeholder="Введите название" required maxlength="255">
          </div>
          <div class="form-group">
            <label class="form-label">Категория *</label>
            <select class="form-control" name="category_id" required>
              <option value="">— Выберите —</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>">
                  <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Порядок сортировки</label>
            <input class="form-control" type="number" name="sort_order" value="0" min="0">
            <small class="text-xs text-muted" style="margin-top:4px;display:block;">0 = автоматически</small>
          </div>
          <div class="form-group" style="grid-column:1/-1;">
            <label class="form-label">Содержание урока *</label>
            <?= renderEditor('lessonContentAdd', 'docxFileAdd', 'docxStatusAdd') ?>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-modal-close>Отмена</button>
        <button type="submit" class="btn btn-primary">Создать урок</button>
      </div>
    </form>
  </div>
</div>


<!-- ================================================================
     MODAL: Edit Lesson
================================================================ -->
<div class="modal-overlay" id="modalEditLesson">
  <div class="modal" style="max-width:860px;">
    <div class="modal-header">
      <h3 class="modal-title">Редактировать урок</h3>
      <button class="modal-close" data-modal-close>✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/edit_lesson.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="editLessonId">
      <div class="modal-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div class="form-group" style="grid-column:1/-1;">
            <label class="form-label">Название урока *</label>
            <input class="form-control" type="text" name="title" id="editLessonTitle" required maxlength="255">
          </div>
          <div class="form-group">
            <label class="form-label">Категория *</label>
            <select class="form-control" name="category_id" id="editLessonCat" required>
              <option value="">— Выберите —</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>">
                  <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Порядок сортировки</label>
            <input class="form-control" type="number" name="sort_order" id="editLessonSort" value="0" min="0">
          </div>
          <div class="form-group" style="grid-column:1/-1;">
            <label class="form-label">Содержание урока *</label>
            <?= renderEditor('editLessonContent', 'docxFileEdit', 'docxStatusEdit') ?>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-modal-close>Отмена</button>
        <button type="submit" class="btn btn-primary">Сохранить</button>
      </div>
    </form>
  </div>
</div>


<!-- ================================================================
     MODAL: Edit Quiz settings
================================================================ -->
<div class="modal-overlay" id="modalEditQuiz">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Настройки теста</h3>
      <button class="modal-close" data-modal-close>✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/edit_quiz.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="editQuizId">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Название теста</label>
          <input class="form-control" type="text" name="title" id="editQuizTitle" required maxlength="255">
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Минимальный % для сдачи</label>
          <input class="form-control" type="number" name="pass_score" id="editQuizPassScore"
                 min="1" max="100" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-modal-close>Отмена</button>
        <button type="submit" class="btn btn-primary">Сохранить</button>
      </div>
    </form>
  </div>
</div>


<!-- ================================================================
     MODAL: Add Question
================================================================ -->
<div class="modal-overlay" id="modalAddQuestion">
  <div class="modal" style="max-width:600px;">
    <div class="modal-header">
      <h3 class="modal-title">Добавить вопрос</h3>
      <button class="modal-close" data-modal-close>✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/add_question.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="quiz_id" id="addQQuizId">
      <div class="modal-body">

        <div class="form-group">
          <label class="form-label">Тест</label>
          <input class="form-control" type="text" id="addQQuizTitle" readonly
                 style="opacity:0.5;cursor:default;">
        </div>

        <div class="form-group">
          <label class="form-label">Текст вопроса *</label>
          <textarea class="form-control" name="question" rows="3"
                    placeholder="Введите вопрос..." required></textarea>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" style="display:flex;align-items:center;justify-content:space-between;">
                <span>Вариант <?= $i + 1 ?></span>
                <label style="display:flex;align-items:center;gap:5px;font-weight:500;color:var(--text-secondary);cursor:pointer;font-size:0.78rem;">
                  <input type="radio" name="correct" value="<?= $i ?>" <?= $i === 0 ? 'required' : '' ?> style="accent-color:#4ade80;">
                  верный
                </label>
              </label>
              <input class="form-control" type="text" name="option_<?= $i ?>"
                     placeholder="Ответ <?= $i + 1 ?>" required>
            </div>
          <?php endfor; ?>
        </div>

        <div style="margin-top:14px;padding:10px 14px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:8px;font-size:0.78rem;color:var(--text-secondary);display:flex;align-items:center;gap:8px;">
          <span style="color:#4ade80;font-size:1rem;">✓</span>
          Отметьте «верный» рядом с правильным вариантом ответа
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-modal-close>Отмена</button>
        <button type="submit" class="btn btn-primary">Добавить вопрос</button>
      </div>
    </form>
  </div>
</div>


<script>
var _csrfToken = <?= json_encode($GLOBALS['_csrf_token']) ?>;
// ----------------------------------------------------------------
// Edit Lesson modal data fill
// ----------------------------------------------------------------
document.querySelectorAll('[data-edit-lesson]').forEach(function(btn) {
  btn.addEventListener('click', function() {
    document.getElementById('editLessonId').value      = btn.dataset.editLesson;
    document.getElementById('editLessonTitle').value   = btn.dataset.title;
    document.getElementById('editLessonContent').value = btn.dataset.content;
    document.getElementById('editLessonSort').value    = btn.dataset.sortOrder || 0;
    var sel = document.getElementById('editLessonCat');
    if (sel) sel.value = btn.dataset.categoryId;
    // open modal
    var overlay = document.getElementById('modalEditLesson');
    if (overlay) overlay.classList.add('active');
  });
});

// ----------------------------------------------------------------
// Edit Quiz modal fill
// ----------------------------------------------------------------
document.querySelectorAll('[data-modal-open="modalEditQuiz"]').forEach(function(btn) {
  btn.addEventListener('click', function() {
    document.getElementById('editQuizId').value        = btn.dataset.quizId;
    document.getElementById('editQuizTitle').value     = btn.dataset.quizTitle;
    document.getElementById('editQuizPassScore').value = btn.dataset.quizPassScore;
    var overlay = document.getElementById('modalEditQuiz');
    if (overlay) overlay.classList.add('active');
  });
});

// ----------------------------------------------------------------
// Add Question modal
// ----------------------------------------------------------------
function openAddQuestion(quizId, quizTitle) {
  document.getElementById('addQQuizId').value    = quizId;
  document.getElementById('addQQuizTitle').value = quizTitle;
  var overlay = document.getElementById('modalAddQuestion');
  if (overlay) overlay.classList.add('active');
}

// ----------------------------------------------------------------
// HTML editor helpers (Add modal)
// ----------------------------------------------------------------
// ── Rich Editor functions ────────────────────────────────────────
function reWrap(taId, tag) {
  var ta = document.getElementById(taId);
  if (!ta) return;
  var s = ta.selectionStart, e = ta.selectionEnd;
  var sel = ta.value.substring(s, e) || 'текст';
  var wrapped = '<' + tag + '>' + sel + '</' + tag + '>';
  ta.value = ta.value.substring(0, s) + wrapped + ta.value.substring(e);
  ta.focus();
  ta.selectionStart = s + tag.length + 2;
  ta.selectionEnd   = s + tag.length + 2 + sel.length;
  reUpdatePreview(taId);
}
function reInsertPre(taId) {
  var ta = document.getElementById(taId);
  if (!ta) return;
  var s = ta.selectionStart;
  var sel = ta.value.substring(ta.selectionStart, ta.selectionEnd);
  var snippet = '\n<pre><code>' + (sel || 'код здесь') + '</code></pre>\n';
  ta.value = ta.value.substring(0, s) + snippet + ta.value.substring(ta.selectionEnd);
  ta.focus();
  reUpdatePreview(taId);
}
function reInsertList(taId, type) {
  var ta = document.getElementById(taId);
  if (!ta) return;
  var s = ta.selectionStart;
  var snippet = '\n<' + type + '>\n  <li>Пункт 1</li>\n  <li>Пункт 2</li>\n  <li>Пункт 3</li>\n</' + type + '>\n';
  ta.value = ta.value.substring(0, s) + snippet + ta.value.substring(s);
  ta.focus();
  reUpdatePreview(taId);
}
function reTab(taId, mode, btn) {
  var editor = document.getElementById('editor-' + taId);
  if (!editor) return;
  // Update active tab button
  editor.querySelectorAll('.re-tab').forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');
  var codePane    = document.getElementById('re-code-' + taId);
  var previewPane = document.getElementById('re-preview-' + taId);
  var body        = document.getElementById('re-body-' + taId);
  if (mode === 'code') {
    codePane.style.display    = '';
    previewPane.style.display = 'none';
    body.classList.remove('re-split');
  } else if (mode === 'preview') {
    codePane.style.display    = 'none';
    previewPane.style.display = '';
    body.classList.remove('re-split');
    reUpdatePreview(taId);
  } else { // split
    codePane.style.display    = '';
    previewPane.style.display = '';
    body.classList.add('re-split');
    reUpdatePreview(taId);
  }
}
function reUpdatePreview(taId) {
  var previewId = taId === 'lessonContentAdd' ? 'lessonPreviewAdd' : 'lessonPreviewEdit';
  var preview = document.getElementById(previewId);
  var ta = document.getElementById(taId);
  if (!preview || !ta) return;
  var html = ta.value;
  if (!html.trim()) {
    preview.innerHTML = '<p style="color:var(--text-secondary);font-style:italic;opacity:.5;">Превью появится после ввода HTML или загрузки .docx</p>';
    return;
  }
  preview.innerHTML = html;
  normalizeLessonContent(preview.parentElement || preview);
}

// Legacy aliases (keep for safety)
function wrapTag(tag)     { reWrap('lessonContentAdd', tag); }
function wrapTagEdit(tag) { reWrap('editLessonContent', tag); }
function insertUl()       { reInsertList('lessonContentAdd', 'ul'); }
function insertLi()       { reWrap('lessonContentAdd', 'li'); }

// ----------------------------------------------------------------
// Импорт .docx → HTML через mammoth.js (без установок, только браузер)
// ----------------------------------------------------------------

function postProcessDocxHtml(html) {
  var parser = new DOMParser();
  var doc = parser.parseFromString(html, 'text/html');
  var nodes = Array.from(doc.body.childNodes);
  var result = [];
  var codeBuffer = [];
  var braceDepth = 0; // глубина вложенности { }

  function flushCode() {
    if (codeBuffer.length === 0) return;
    var pre = doc.createElement('pre');
    var code = doc.createElement('code');
    code.textContent = codeBuffer.join('\n');
    pre.appendChild(code);
    result.push(pre);
    codeBuffer = [];
    braceDepth = 0;
  }

  function isBoldHeading(node) {
    if (node.nodeType !== 1) return false;
    var tag = node.tagName.toLowerCase();
    if (/^h[1-6]$/.test(tag)) return true;
    if (tag !== 'p') return false;
    var kids = Array.from(node.childNodes).filter(function(n) {
      return !(n.nodeType === 3 && n.textContent.trim() === '');
    });
    return kids.length === 1 && kids[0].nodeType === 1 &&
      (kids[0].tagName === 'STRONG' || kids[0].tagName === 'B');
  }

  function isCodeLine(text) {
    var t = text.trim();
    if (!t) return false;
    // Строка с отступом — продолжение кода
    if (/^[ \t]{2,}/.test(text)) return true;
    // CSS/JS/PHP признаки
    if (/[{}]/.test(t)) return true;
    if (/;\s*$/.test(t)) return true;
    if (/^[\w.-]+\s*\{/.test(t)) return true; // .container {
    if (/^\/\/|^\/\*|^\*|^--/.test(t)) return true;
    if (/^(SELECT|FROM|WHERE|GROUP\s+BY|ORDER\s+BY|HAVING|INSERT|UPDATE|DELETE|JOIN|LIMIT|CREATE|ALTER|DROP)\b/i.test(t)) return true;
    if (/^(var|let|const|function|return|import|export|if|else|for|while|class)\b/.test(t)) return true;
    if (/^[\w$]+\s*[=(]/.test(t) && !/[а-яёА-ЯЁ]/.test(t)) return true;
    // Код с кириллицей только в комментарии: sort($nums); // по возрастанию
    // Убираем комментарий и проверяем остаток
    var noComment = t.replace(/\/\/.*$/, '').replace(/\/\*.*?\*\//g, '').trim();
    if (noComment && !/[а-яёА-ЯЁ]/.test(noComment) && (
      /;\s*$/.test(noComment) ||
      /^[\w$]+\s*\(/.test(noComment) ||
      /[{}]/.test(noComment)
    )) return true;
    return false;
  }

  nodes.forEach(function(node) {
    if (node.nodeType !== 1) return;
    var tag = node.tagName.toLowerCase();
    var text = node.textContent || '';
    var trimmed = text.trim();

    // Уже <pre>
    if (tag === 'pre') { flushCode(); result.push(node); return; }

    // Список — завершает код, добавляем как есть
    if (tag === 'ul' || tag === 'ol') { flushCode(); result.push(node); return; }

    // Жирный параграф = заголовок
    if (isBoldHeading(node)) {
      flushCode();
      var h3 = doc.createElement('h3');
      h3.textContent = trimmed;
      result.push(h3);
      return;
    }

    // Пустая строка — завершает блок только если нет открытых скобок
    if (!trimmed) {
      if (braceDepth <= 0) flushCode();
      return;
    }

    // Считаем скобки в строке
    var opens  = (text.match(/\{/g) || []).length;
    var closes = (text.match(/\}/g) || []).length;

    var lineIsCode = isCodeLine(text);

    // Если мы внутри { } — всё является кодом независимо от кириллицы
    if (braceDepth > 0 || lineIsCode) {
      codeBuffer.push(text.trimEnd());
      braceDepth += opens - closes;
      if (braceDepth < 0) braceDepth = 0;
      // Если закрыли все скобки и нет кода после — можно сбросить
      if (braceDepth === 0 && closes > 0 && !lineIsCode) {
        flushCode();
      }
      return;
    }

    // Обычный текст
    flushCode();
    result.push(node);
  });

  flushCode();
  var out = doc.createElement('div');
  result.forEach(function(n) { out.appendChild(n.cloneNode(true)); });
  return out.innerHTML.replace(/<p>\s*<\/p>/g, '');
}


function importDocxToTextarea(input, textareaId, statusId) {
  var file = input.files[0];
  if (!file) return;

  var statusEl = document.getElementById(statusId);
  statusEl.textContent = '⏳ Конвертация...';
  statusEl.style.color = 'var(--text-secondary)';

  if (typeof mammoth === 'undefined') {
    statusEl.textContent = '❌ mammoth.js не загружен';
    statusEl.style.color = '#f87171';
    input.value = '';
    return;
  }

  var styleMap = [
    "p[style-name='Code'] => pre:separator('\n')",
    "p[style-name='Код'] => pre:separator('\n')",
    "p[style-name='Code Block'] => pre:separator('\n')",
    "p[style-name='Preformatted Text'] => pre:separator('\n')",
    "r[style-name='Code Char'] => code",
    "r[style-name='Inline Code'] => code"
  ];

  var reader = new FileReader();
  reader.onload = function(e) {
    mammoth.convertToHtml(
      { arrayBuffer: e.target.result },
      { styleMap: styleMap }
    )
    .then(function(result) {
      var html = postProcessDocxHtml(result.value);
      var ta = document.getElementById(textareaId);
      if (ta) ta.value = html;

      // Обновляем превью и переключаемся в split-режим
      reUpdatePreview(textareaId);
      // Автоматически переключаемся в Split чтобы учитель видел результат
      var splitBtn = document.querySelector('#editor-' + textareaId + ' .re-tab[onclick*="split"]');
      if (splitBtn) splitBtn.click();

      var warnings = result.messages.filter(function(m) { return m.type === 'warning'; });
      if (warnings.length > 0) {
        statusEl.textContent = '⚠️ Готово (предупреждений: ' + warnings.length + ')';
        statusEl.style.color = '#fbbf24';
      } else {
        statusEl.textContent = '✅ ' + file.name;
        statusEl.style.color = '#4ade80';
      }
      input.value = '';
    })
    .catch(function(err) {
      statusEl.textContent = '❌ Ошибка: ' + err.message;
      statusEl.style.color = '#f87171';
      input.value = '';
    });
  };
  reader.readAsArrayBuffer(file);
}

// ----------------------------------------------------------------
// Импорт вопросов из .docx в тест
// ----------------------------------------------------------------

var _docxQuizCurrentId = null;
var _docxParsedQuestions = [];

function openDocxQuizImport(quizId, quizTitle) {
  _docxQuizCurrentId = quizId;
  _docxParsedQuestions = [];
  document.getElementById('docxQuizQuestions').innerHTML = '';
  document.getElementById('docxQuizStatus').textContent = '';
  document.getElementById('docxQuizSubmitBtn').disabled = true;
  document.getElementById('modalDocxQuizImport').classList.add('active');
  setTimeout(function() {
    var fileInput = document.getElementById('docxQuizFile_' + quizId);
    if (fileInput) fileInput.click();
  }, 100);
}

function handleDocxQuizFile(input, quizId) {
  var file = input.files[0];
  if (!file) return;
  var statusEl = document.getElementById('docxQuizStatus');
  statusEl.textContent = '\u23f3 \u0427\u0438\u0442\u0430\u0435\u043c \u0444\u0430\u0439\u043b...';
  if (typeof mammoth === 'undefined') {
    statusEl.textContent = '\u274c mammoth.js \u043d\u0435 \u0437\u0430\u0433\u0440\u0443\u0436\u0435\u043d';
    input.value = '';
    return;
  }
  var reader = new FileReader();
  reader.onload = function(e) {
    mammoth.extractRawText({ arrayBuffer: e.target.result })
      .then(function(result) {
        var questions = parseQuizFromText(result.value);
        _docxParsedQuestions = questions;
        input.value = '';
        if (questions.length === 0) {
          statusEl.textContent = '\u26a0\ufe0f \u0412\u043e\u043f\u0440\u043e\u0441\u044b \u043d\u0435 \u043d\u0430\u0439\u0434\u0435\u043d\u044b. \u041f\u0440\u043e\u0432\u0435\u0440\u044c\u0442\u0435 \u0444\u043e\u0440\u043c\u0430\u0442.';
          return;
        }
        renderParsedQuestions(questions);
        statusEl.textContent = '\u2705 \u041d\u0430\u0439\u0434\u0435\u043d\u043e \u0432\u043e\u043f\u0440\u043e\u0441\u043e\u0432: ' + questions.length;
        document.getElementById('docxQuizSubmitBtn').disabled = false;
      })
      .catch(function(err) {
        statusEl.textContent = '\u274c \u041e\u0448\u0438\u0431\u043a\u0430: ' + err.message;
        input.value = '';
      });
  };
  reader.readAsArrayBuffer(file);
}

function parseQuizFromText(text) {
  var lines = text.split(/\r?\n/).map(function(l) { return l.trim(); }).filter(function(l) { return l.length > 0; });
  var questions = [];
  var current = null;
  var optionPrefixes = /^([\u0430\u0431\u0432\u0433\u0434]|[aAbBcCdD]|[1-4])[\)\.]\s*/i;
  var questionPrefix = /^(\u0432\u043e\u043f\u0440\u043e\u0441|question)\s*[:\d.]*\s*/i;

  lines.forEach(function(line) {
    if (questionPrefix.test(line)) {
      if (current && current.options.length === 4) questions.push(current);
      current = { question: line.replace(questionPrefix, '').trim(), options: [] };
    } else if (current && optionPrefixes.test(line)) {
      var t = line.replace(optionPrefixes, '').trim();
      if (t.length > 0) current.options.push(t);
    } else if (!current && line.length > 5) {
      current = { question: line, options: [], tentative: true };
    } else if (current && current.tentative && !optionPrefixes.test(line)) {
      if (current.options.length === 0) current = null;
    }
  });

  if (current && current.options.length === 4) questions.push(current);
  return questions;
}

function renderParsedQuestions(questions) {
  var container = document.getElementById('docxQuizQuestions');
  container.innerHTML = '';
  var letters = ['\u0430', '\u0431', '\u0432', '\u0433'];

  questions.forEach(function(q, idx) {
    var div = document.createElement('div');
    div.style.cssText = 'background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:10px;padding:16px;';

    var title = document.createElement('div');
    title.style.cssText = 'font-weight:600;margin-bottom:12px;color:var(--text-primary);font-size:0.92rem;';
    title.textContent = (idx + 1) + '. ' + q.question;
    div.appendChild(title);

    var hint = document.createElement('div');
    hint.style.cssText = 'font-size:0.75rem;color:var(--text-secondary);margin-bottom:10px;';
    hint.textContent = '\u0412\u044b\u0431\u0435\u0440\u0438\u0442\u0435 \u043f\u0440\u0430\u0432\u0438\u043b\u044c\u043d\u044b\u0439 \u043e\u0442\u0432\u0435\u0442:';
    div.appendChild(hint);

    var grid = document.createElement('div');
    grid.style.cssText = 'display:grid;grid-template-columns:1fr 1fr;gap:8px;';

    q.options.forEach(function(opt, oi) {
      var label = document.createElement('label');
      label.style.cssText = 'display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:6px;border:1px solid rgba(255,255,255,0.08);cursor:pointer;font-size:0.85rem;transition:all 0.15s;';

      var radio = document.createElement('input');
      radio.type = 'radio';
      radio.name = 'correct_q' + idx;
      radio.value = oi;
      radio.style.accentColor = '#4ade80';

      radio.addEventListener('change', function() {
        grid.querySelectorAll('label').forEach(function(l) {
          l.style.borderColor = 'rgba(255,255,255,0.08)';
          l.style.background = '';
        });
        label.style.borderColor = 'rgba(74,222,128,0.4)';
        label.style.background = 'rgba(74,222,128,0.05)';
      });

      var span = document.createElement('span');
      span.innerHTML = '<span style="color:var(--text-secondary);margin-right:2px;">' + letters[oi] + ')</span> ' + opt;

      label.appendChild(radio);
      label.appendChild(span);
      grid.appendChild(label);
    });

    div.appendChild(grid);
    container.appendChild(div);
  });
}

function submitDocxQuestions() {
  var btn = document.getElementById('docxQuizSubmitBtn');
  var statusEl = document.getElementById('docxQuizStatus');
  var container = document.getElementById('docxQuizQuestions');
  var quizId = _docxQuizCurrentId;
  var allAnswered = true;
  var questionsData = [];

  _docxParsedQuestions.forEach(function(q, idx) {
    var selected = container.querySelector('input[name="correct_q' + idx + '"]:checked');
    if (!selected) { allAnswered = false; }
    else { questionsData.push({ question: q.question, options: q.options, correct: parseInt(selected.value) }); }
  });

  if (!allAnswered) {
    statusEl.textContent = '\u26a0\ufe0f \u0412\u044b\u0431\u0435\u0440\u0438\u0442\u0435 \u043f\u0440\u0430\u0432\u0438\u043b\u044c\u043d\u044b\u0439 \u043e\u0442\u0432\u0435\u0442 \u0434\u043b\u044f \u043a\u0430\u0436\u0434\u043e\u0433\u043e \u0432\u043e\u043f\u0440\u043e\u0441\u0430';
    statusEl.style.color = '#fbbf24';
    return;
  }

  btn.disabled = true;
  btn.textContent = '\u23f3 \u0414\u043e\u0431\u0430\u0432\u043b\u044f\u0435\u043c...';

  var idx = 0;
  function sendNext() {
    if (idx >= questionsData.length) {
      statusEl.textContent = '\u2705 \u0414\u043e\u0431\u0430\u0432\u043b\u0435\u043d\u043e: ' + questionsData.length;
      statusEl.style.color = '#4ade80';
      btn.textContent = '\u0413\u043e\u0442\u043e\u0432\u043e!';
      setTimeout(function() {
        document.getElementById('modalDocxQuizImport').classList.remove('active');
        window.location.reload();
      }, 1200);
      return;
    }
    var q = questionsData[idx];
    var formData = new FormData();
    formData.append('csrf_token', _csrfToken);
    formData.append('quiz_id', quizId);
    formData.append('question', q.question);
    formData.append('correct', q.correct);
    q.options.forEach(function(opt, oi) { formData.append('option_' + oi, opt); });

    fetch('/actions/add_question.php', { method: 'POST', body: formData })
      .then(function() { idx++; statusEl.textContent = '\u23f3 ' + idx + ' / ' + questionsData.length; sendNext(); })
      .catch(function(err) {
        statusEl.textContent = '\u274c \u041e\u0448\u0438\u0431\u043a\u0430: ' + err.message;
        statusEl.style.color = '#f87171';
        btn.disabled = false;
        btn.textContent = '\u0414\u043e\u0431\u0430\u0432\u0438\u0442\u044c \u0432\u043e\u043f\u0440\u043e\u0441\u044b';
      });
  }
  sendNext();
}

</script>



<!-- ================================================================
     MODAL: Импорт вопросов из .docx
================================================================ -->
<div class="modal-overlay" id="modalDocxQuizImport">
  <div class="modal" style="max-width:700px;max-height:90vh;display:flex;flex-direction:column;">
    <div class="modal-header">
      <h3 class="modal-title">📄 Импорт вопросов из .docx</h3>
      <button class="modal-close" data-modal-close>✕</button>
    </div>
    <div class="modal-body" style="overflow-y:auto;flex:1;">
      <div id="docxQuizImportInfo" style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:16px;">
        Формат в .docx файле:<br>
        <code style="font-size:0.8rem;">Вопрос: Текст вопроса?<br>а) Первый вариант<br>б) Второй вариант<br>в) Третий вариант<br>г) Четвёртый вариант</code>
      </div>
      <div id="docxQuizQuestions" style="display:flex;flex-direction:column;gap:20px;"></div>
    </div>
    <div class="modal-footer" style="justify-content:space-between;">
      <span id="docxQuizStatus" style="font-size:0.82rem;color:var(--text-secondary);"></span>
      <div style="display:flex;gap:8px;">
        <button type="button" class="btn btn-ghost" data-modal-close>Отмена</button>
        <button type="button" class="btn btn-primary" id="docxQuizSubmitBtn" onclick="submitDocxQuestions()" disabled>
          Добавить вопросы
        </button>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>