<?php
/**
 * teacher_student.php — статистика конкретного ученика для преподавателя. PHP 8.0+
 * Доступ: только teacher/admin, и только если студент состоит в одной из групп преподавателя.
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Group.php';
require_once __DIR__ . '/models/Quiz.php';
require_once __DIR__ . '/models/Progress.php';

AuthController::requireTeacher();
$teacher = AuthController::currentUser();
$user    = $teacher;

$studentId  = (int) ($_GET['user_id']  ?? 0);
$groupId    = (int) ($_GET['group_id'] ?? 0);

if ($studentId === 0) {
    header('Location: ' . BASE_URL . '/teacher_groups.php');
    exit;
}

$userModel    = new User();
$groupModel   = new Group();
$quizModel    = new Quiz();
$progressModel = new Progress();

// Проверяем: этот студент состоит в одной из групп преподавателя?
$myGroups   = $groupModel->getTeacherGroups($teacher['id']);
$myGroupIds = array_column($myGroups, 'id');

$sharedGroups = [];
foreach ($myGroupIds as $gid) {
    if ($groupModel->isMember((int)$gid, $studentId)) {
        // найдём данные этой группы
        foreach ($myGroups as $g) {
            if ((int)$g['id'] === (int)$gid) {
                $sharedGroups[] = $g;
                break;
            }
        }
    }
}

if (empty($sharedGroups)) {
    header('Location: ' . BASE_URL . '/teacher_groups.php?error=' . urlencode('Этот студент не состоит в ваших группах'));
    exit;
}

$student = $userModel->findById($studentId);
if (!$student) {
    header('Location: ' . BASE_URL . '/teacher_groups.php');
    exit;
}

// Если передана конкретная группа — показываем уроки только этой группы, иначе первой
$activeGroupId = $groupId > 0 && in_array($groupId, $myGroupIds, true) ? $groupId : (int)$sharedGroups[0]['id'];

// Уроки активной группы с прогрессом студента
$lessonsWithProgress = $groupModel->getGroupLessonsWithProgress($activeGroupId, $studentId);

$totalLessons     = count($lessonsWithProgress);
$completedLessons = count(array_filter($lessonsWithProgress, fn($l) => (bool)$l['completed']));
$lessonPercent    = $totalLessons > 0 ? (int)round($completedLessons / $totalLessons * 100) : 0;

// Тесты: лучший результат по каждому
$quizStats   = $quizModel->getUserQuizStats($studentId);
$allAttempts = $quizModel->getUserAllAttempts($studentId);

// Считаем сводку по тестам
$totalQuizzes   = count($quizStats);
$passedQuizzes  = count(array_filter($quizStats, fn($q) => (bool)$q['ever_passed']));
$attemptedQuizzes = count(array_filter($quizStats, fn($q) => (int)$q['attempts_count'] > 0));

$pageTitle = 'Статистика: ' . htmlspecialchars($student['login'], ENT_QUOTES, 'UTF-8');
require_once __DIR__ . '/views/header.php';
?>

<div class="container">

  <!-- Хлебные крошки -->
  <div class="mb-24 flex items-center" style="gap:8px;font-size:.85rem;color:var(--text-secondary);">
    <a href="<?= BASE_URL ?>/teacher_groups.php" style="color:var(--accent);text-decoration:none;">Мои группы</a>
    <span>›</span>
    <a href="<?= BASE_URL ?>/teacher_groups.php?group_id=<?= $activeGroupId ?>"
       style="color:var(--accent);text-decoration:none;">
      <?= htmlspecialchars($sharedGroups[0]['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
    </a>
    <span>›</span>
    <span><?= htmlspecialchars($student['login'], ENT_QUOTES, 'UTF-8') ?></span>
  </div>

  <!-- Шапка студента -->
  <div class="card mb-24">
    <div class="card-body flex items-center" style="gap:20px;flex-wrap:wrap;">
      <?= render_avatar($student['login'], $student['avatar_path'] ?? null, 56, 'flex-shrink:0;') ?>
      <div style="flex:1;min-width:0;">
        <h1 class="page-title" style="margin:0 0 4px;">
          <?= htmlspecialchars($student['login'], ENT_QUOTES, 'UTF-8') ?>
        </h1>
        <div class="text-xs text-muted">
          <?= $student['email'] ? htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') : 'email не указан' ?>
          &nbsp;·&nbsp; Зарегистрирован: <?= date('d.m.Y', strtotime($student['created_at'])) ?>
        </div>
      </div>
      <!-- Переключение группы, если студент в нескольких -->
      <?php if (count($sharedGroups) > 1): ?>
        <div>
          <div class="text-xs text-muted mb-4">Группа</div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <?php foreach ($sharedGroups as $g): ?>
              <a href="<?= BASE_URL ?>/teacher_student.php?user_id=<?= $studentId ?>&group_id=<?= $g['id'] ?>"
                 class="btn btn-sm <?= (int)$g['id'] === $activeGroupId ? 'btn-primary' : 'btn-ghost' ?>">
                <?= htmlspecialchars($g['name'], ENT_QUOTES, 'UTF-8') ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php else: ?>
        <div class="text-xs text-muted">
          📚 <?= htmlspecialchars($sharedGroups[0]['name'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Сводная статистика -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px;">

    <div class="card">
      <div class="card-body" style="text-align:center;padding:20px 16px;">
        <div style="font-size:2rem;font-weight:700;color:var(--accent);"><?= $lessonPercent ?>%</div>
        <div class="text-xs text-muted mt-4">Уроков пройдено</div>
        <div class="text-xs" style="color:var(--text-secondary);margin-top:2px;">
          <?= $completedLessons ?> / <?= $totalLessons ?>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body" style="text-align:center;padding:20px 16px;">
        <div style="font-size:2rem;font-weight:700;color:<?= $passedQuizzes > 0 ? 'var(--success)' : 'var(--text-secondary)' ?>;">
          <?= $passedQuizzes ?>
        </div>
        <div class="text-xs text-muted mt-4">Тестов сдано</div>
        <div class="text-xs" style="color:var(--text-secondary);margin-top:2px;">из <?= $totalQuizzes ?> доступных</div>
      </div>
    </div>

    <div class="card">
      <div class="card-body" style="text-align:center;padding:20px 16px;">
        <div style="font-size:2rem;font-weight:700;color:var(--text-primary);"><?= count($allAttempts) ?></div>
        <div class="text-xs text-muted mt-4">Всего попыток</div>
        <div class="text-xs" style="color:var(--text-secondary);margin-top:2px;"><?= $attemptedQuizzes ?> тестов начато</div>
      </div>
    </div>

    <div class="card">
      <div class="card-body" style="text-align:center;padding:20px 16px;">
        <?php
        $scores = array_filter(array_column($quizStats, 'best_score'), fn($s) => $s !== null);
        $avgScore = count($scores) > 0 ? (int)round(array_sum($scores) / count($scores)) : 0;
        $scoreColor = $avgScore >= 70 ? 'var(--success)' : ($avgScore >= 50 ? 'var(--warning,#f59e0b)' : 'var(--error)');
        ?>
        <div style="font-size:2rem;font-weight:700;color:<?= count($scores) > 0 ? $scoreColor : 'var(--text-secondary)' ?>;">
          <?= count($scores) > 0 ? $avgScore . '%' : '—' ?>
        </div>
        <div class="text-xs text-muted mt-4">Средний балл</div>
        <div class="text-xs" style="color:var(--text-secondary);margin-top:2px;">по лучшим попыткам</div>
      </div>
    </div>

  </div>

  <!-- Уроки + Тесты в одной карточке -->
  <div class="card">
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;">

        <!-- Левая колонка: уроки -->
        <div style="padding-right:24px;border-right:1px solid rgba(255,255,255,0.07);">
          <div class="section-label mb-16">📖 Уроки группы</div>

          <div style="margin-bottom:16px;">
            <div class="flex items-center justify-between mb-6">
              <span class="text-xs text-muted">Прогресс</span>
              <span class="text-xs font-bold"><?= $lessonPercent ?>%</span>
            </div>
            <div style="height:6px;background:rgba(255,255,255,0.1);border-radius:3px;overflow:hidden;">
              <div style="width:<?= $lessonPercent ?>%;height:100%;background:var(--accent);border-radius:3px;transition:width .4s;"></div>
            </div>
          </div>

          <?php if (empty($lessonsWithProgress)): ?>
            <p class="text-xs text-muted">В группе нет уроков</p>
          <?php else: ?>
            <div style="max-height:400px;overflow-y:auto;padding-right:4px;display:flex;flex-direction:column;gap:6px;">
              <?php
              $currentCategory = null;
              foreach ($lessonsWithProgress as $lesson):
                $done = (bool)$lesson['completed'];
                if ($lesson['category_name'] !== $currentCategory):
                  $currentCategory = $lesson['category_name'];
              ?>
                <div class="text-xs text-muted" style="padding:8px 0 4px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;">
                  <?= htmlspecialchars($currentCategory, ENT_QUOTES, 'UTF-8') ?>
                </div>
              <?php endif; ?>
                <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;
                            background:<?= $done ? 'rgba(var(--accent-rgb,99,102,241),.08)' : 'rgba(255,255,255,0.03)' ?>;
                            border-radius:8px;border-left:3px solid <?= $done ? 'var(--accent)' : 'transparent' ?>;">
                  <span style="font-size:1rem;flex-shrink:0;"><?= $done ? '✅' : '⬜' ?></span>
                  <span class="text-sm" style="flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?>
                  </span>
                  <span class="text-xs" style="color:<?= $done ? 'var(--success,#22c55e)' : 'var(--text-secondary)' ?>;flex-shrink:0;">
                    <?= $done ? 'Пройден' : 'Не начат' ?>
                  </span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Правая колонка: тесты -->
        <div style="padding-left:24px;">
          <div class="section-label mb-16">📝 Результаты тестов</div>

          <?php if (empty($quizStats)): ?>
            <p class="text-xs text-muted">Тесты не найдены</p>
          <?php else: ?>
            <div style="max-height:400px;overflow-y:auto;padding-right:4px;display:flex;flex-direction:column;gap:8px;">
              <?php foreach ($quizStats as $q):
                $attempts  = (int)$q['attempts_count'];
                $best      = $q['best_score'] !== null ? (int)$q['best_score'] : null;
                $passed    = (bool)$q['ever_passed'];
                $passScore = (int)$q['pass_score'];

                if ($attempts === 0) {
                    $statusIcon  = '⚪';
                    $statusText  = 'Не сдавал';
                    $statusColor = 'var(--text-secondary)';
                } elseif ($passed) {
                    $statusIcon  = '✅';
                    $statusText  = 'Сдан';
                    $statusColor = 'var(--success,#22c55e)';
                } else {
                    $statusIcon  = '❌';
                    $statusText  = 'Не сдан';
                    $statusColor = 'var(--error,#ef4444)';
                }
                $barColor = $best === null ? 'rgba(255,255,255,0.1)' : ($passed ? 'var(--success,#22c55e)' : 'var(--error,#ef4444)');
              ?>
                <div style="padding:12px;background:rgba(255,255,255,0.03);border-radius:10px;
                            border-left:3px solid <?= $attempts > 0 ? $barColor : 'transparent' ?>;">
                  <div class="flex items-center justify-between mb-6">
                    <div style="flex:1;min-width:0;">
                      <div class="text-sm font-bold" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <?= htmlspecialchars($q['quiz_title'], ENT_QUOTES, 'UTF-8') ?>
                      </div>
                      <div class="text-xs text-muted" style="margin-top:2px;">
                        <?= htmlspecialchars($q['lesson_title'], ENT_QUOTES, 'UTF-8') ?>
                      </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;margin-left:12px;">
                      <div style="font-size:.8rem;color:<?= $statusColor ?>;font-weight:600;">
                        <?= $statusIcon ?> <?= $statusText ?>
                      </div>
                      <?php if ($best !== null): ?>
                        <div class="text-xs text-muted">Лучший: <strong><?= $best ?>%</strong></div>
                      <?php endif; ?>
                    </div>
                  </div>

                  <?php if ($best !== null): ?>
                    <div style="position:relative;height:4px;background:rgba(255,255,255,0.1);border-radius:2px;margin-bottom:6px;">
                      <div style="width:<?= $best ?>%;height:100%;background:<?= $barColor ?>;border-radius:2px;"></div>
                      <div style="position:absolute;top:-2px;left:<?= $passScore ?>%;width:2px;height:8px;
                                  background:rgba(255,255,255,0.4);border-radius:1px;"
                           title="Порог: <?= $passScore ?>%"></div>
                    </div>
                  <?php endif; ?>

                  <div class="flex items-center justify-between">
                    <span class="text-xs text-muted">
                      <?= $attempts ?> <?= $attempts === 1 ? 'попытка' : ($attempts < 5 ? 'попытки' : 'попыток') ?>
                      &nbsp;·&nbsp; порог <?= $passScore ?>%
                    </span>
                    <?php if ($q['last_attempt_at']): ?>
                      <span class="text-xs text-muted">
                        <?= date('d.m.Y', strtotime($q['last_attempt_at'])) ?>
                      </span>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>

  <!-- История попыток -->
  <?php if (!empty($allAttempts)): ?>
  <div class="card mt-24">
    <div class="card-body">
      <div class="section-label mb-16">🕓 История попыток</div>
      <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:.85rem;">
          <thead>
            <tr style="color:var(--text-secondary);text-align:left;border-bottom:1px solid rgba(255,255,255,0.08);">
              <th style="padding:8px 12px;font-weight:500;">Дата</th>
              <th style="padding:8px 12px;font-weight:500;">Тест</th>
              <th style="padding:8px 12px;font-weight:500;">Урок</th>
              <th style="padding:8px 12px;font-weight:500;text-align:center;">Балл</th>
              <th style="padding:8px 12px;font-weight:500;text-align:center;">Результат</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($allAttempts as $attempt):
              $passed = (bool)$attempt['passed'];
              $score  = (int)$attempt['score'];
              $scoreColor = $score >= 70 ? 'var(--success,#22c55e)' : ($score >= 50 ? 'var(--warning,#f59e0b)' : 'var(--error,#ef4444)');
            ?>
              <tr style="border-bottom:1px solid rgba(255,255,255,0.04);transition:background .15s;"
                  onmouseover="this.style.background='rgba(255,255,255,0.03)'"
                  onmouseout="this.style.background=''">
                <td style="padding:10px 12px;color:var(--text-secondary);">
                  <?= date('d.m.Y H:i', strtotime($attempt['created_at'])) ?>
                </td>
                <td style="padding:10px 12px;">
                  <?= htmlspecialchars($attempt['quiz_title'], ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td style="padding:10px 12px;color:var(--text-secondary);">
                  <?= htmlspecialchars($attempt['lesson_title'], ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td style="padding:10px 12px;text-align:center;">
                  <span style="color:<?= $scoreColor ?>;font-weight:600;"><?= $score ?>%</span>
                </td>
                <td style="padding:10px 12px;text-align:center;">
                  <?php if ($passed): ?>
                    <span style="background:rgba(34,197,94,.15);color:var(--success,#22c55e);
                                 padding:2px 10px;border-radius:20px;font-size:.75rem;font-weight:600;">Сдан</span>
                  <?php else: ?>
                    <span style="background:rgba(239,68,68,.15);color:var(--error,#ef4444);
                                 padding:2px 10px;border-radius:20px;font-size:.75rem;font-weight:600;">Не сдан</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php endif; ?>

</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
