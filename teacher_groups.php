<?php
/**
 * teacher_groups.php — кабинет преподавателя. PHP 8.0+
 *
 * Учитель видит группы, где он ведёт предмет.
 * Может добавлять уроки ТОЛЬКО из своего предмета, управлять студентами.
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/models/Group.php';
require_once __DIR__ . '/models/Lesson.php';
require_once __DIR__ . '/models/User.php';

AuthController::requireTeacher();
$user       = AuthController::currentUser();
$groupModel = new Group();
$ctrl       = new AdminController();

$groupId    = (int)($_GET['group_id']    ?? 0);
$categoryId = (int)($_GET['category_id'] ?? 0);
$success    = htmlspecialchars($_GET['success'] ?? '', ENT_QUOTES, 'UTF-8');
$error      = htmlspecialchars($_GET['error']   ?? '', ENT_QUOTES, 'UTF-8');

// Группы этого учителя с разбивкой по предметам
$myRows   = $groupModel->getTeacherGroups($user['id']);
$mySubjects = $groupModel->getTeacherSubjects($user['id']);

// Уникальные группы (может вести несколько предметов в одной группе)
$uniqueGroups = [];
foreach ($myRows as $r) {
    $uniqueGroups[$r['id']] = $r;
}

// Предметы этого учителя в выбранной группе
$mySubjectsInGroup = [];
$group             = null;
$currentSubject    = null;
$groupLessons      = [];
$availLessons      = [];
$members           = [];
$nonMembers        = [];

if ($groupId > 0 && isset($uniqueGroups[$groupId])) {
    $group = $ctrl->getGroup($groupId);

    // Проверяем, что учитель правда ведёт в этой группе
    if (!$groupModel->isTeacher($groupId, $user['id'])) {
        $groupId = 0;
        $error   = 'Нет доступа к этой группе';
    } else {
        // Предметы учителя именно в этой группе
        foreach ($myRows as $r) {
            if ((int)$r['id'] === $groupId) {
                $mySubjectsInGroup[] = $r;
            }
        }

        // Выбранный предмет
        if (!$categoryId && !empty($mySubjectsInGroup)) {
            $categoryId = (int)$mySubjectsInGroup[0]['category_id'];
        }
        foreach ($mySubjectsInGroup as $r) {
            if ((int)$r['category_id'] === $categoryId) {
                $currentSubject = $r;
                break;
            }
        }

        if ($currentSubject) {
            // Уроки этого предмета в группе
            $groupLessons = $groupModel->getGroupLessonsByCategory($groupId, $categoryId);
            $groupLessonIds = array_column($groupLessons, 'id');

            // Все уроки этого предмета, не добавленные в группу
            $allSubjectLessons = (new Lesson())->getByCategoryId($categoryId);
            $availLessons = array_filter(
                $allSubjectLessons,
                fn($l) => !in_array($l['id'], $groupLessonIds)
            );
        }

        $members   = $group['members'] ?? [];
        $memberIds = array_column($members, 'id');
        $allUsers  = (new User())->getAll();
        $nonMembers = array_filter($allUsers, fn($u) => !in_array($u['id'], $memberIds) && $u['role'] === 'user');
    }
}

$pageTitle = 'Мои группы';
require_once __DIR__ . '/views/header.php';
?>

<div class="container">

  <div class="mb-32 flex items-center justify-between" style="flex-wrap:wrap;gap:16px;">
    <div>
      <div class="section-label">Преподаватель</div>
      <h1 class="page-title">Мои группы</h1>
    </div>
    <a href="<?= BASE_URL ?>/admin.php" class="btn btn-ghost btn-sm">← Панель</a>
  </div>

  <?php if ($success): ?><div class="alert alert-success" data-autohide>✓ <?= $success ?></div><?php endif; ?>
  <?php if ($error):   ?><div class="alert alert-error"   data-autohide>⚠️ <?= $error ?></div><?php endif; ?>

  <!-- Нет предметов вообще -->
  <?php if (empty($mySubjects)): ?>
    <div class="card">
      <div class="card-body" style="text-align:center;padding:64px;color:var(--text-secondary);">
        <div style="font-size:3rem;margin-bottom:16px;">📭</div>
        <h3 style="margin-bottom:8px;">Вам не назначено ни одного предмета</h3>
        <p class="text-muted text-sm">Обратитесь к администратору — он должен прикрепить вас к предмету.</p>
      </div>
    </div>
  <?php elseif (empty($uniqueGroups)): ?>
    <div class="card">
      <div class="card-body" style="text-align:center;padding:64px;color:var(--text-secondary);">
        <div style="font-size:3rem;margin-bottom:16px;">📭</div>
        <h3 style="margin-bottom:8px;">Вы ещё не назначены ни в одну группу</h3>
        <p class="text-muted text-sm">Обратитесь к администратору — он назначит вас в группу по вашему предмету.</p>
        <div style="margin-top:20px;padding:12px 16px;background:rgba(255,255,255,0.04);border-radius:10px;display:inline-block;">
          <div class="text-xs text-muted mb-6">Ваши предметы:</div>
          <?php foreach ($mySubjects as $s): ?>
            <span class="badge" style="margin:2px;"><?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php else: ?>

    <div style="display:grid;grid-template-columns:260px 1fr;gap:24px;align-items:start;">

      <!-- ── Список групп ── -->
      <div>
        <div class="section-label mb-12">Мои группы (<?= count($uniqueGroups) ?>)</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
          <?php foreach ($uniqueGroups as $g): ?>
            <?php
              // Предметы этого учителя в этой группе
              $subjsInG = array_filter($myRows, fn($r) => (int)$r['id'] === (int)$g['id']);
              $firstCatId = !empty($subjsInG) ? (int)(array_values($subjsInG)[0]['category_id']) : 0;
            ?>
            <a href="<?= BASE_URL ?>/teacher_groups.php?group_id=<?= $g['id'] ?>&category_id=<?= $firstCatId ?>"
               style="text-decoration:none;">
              <div class="card <?= $groupId === (int)$g['id'] ? 'card--active' : '' ?>"
                   style="<?= $groupId === (int)$g['id'] ? 'border-color:var(--accent);' : '' ?>">
                <div class="card-body" style="padding:14px 16px;">
                  <div class="font-bold" style="font-size:.9rem;margin-bottom:6px;">
                    <?= htmlspecialchars($g['name'], ENT_QUOTES, 'UTF-8') ?>
                  </div>
                  <?php foreach ($subjsInG as $sr): ?>
                    <div class="text-xs" style="color:var(--accent);margin-bottom:2px;">
                      📖 <?= htmlspecialchars($sr['category_name'], ENT_QUOTES, 'UTF-8') ?>
                      <span class="text-muted">(<?= $sr['lessons_count'] ?> ур.)</span>
                    </div>
                  <?php endforeach; ?>
                  <div class="text-xs text-muted mt-4">👥 <?= $g['students_count'] ?> студентов</div>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- ── Детали группы ── -->
      <div>
        <?php if (!$group || !$groupId): ?>
          <div class="card">
            <div class="card-body" style="text-align:center;padding:48px;color:var(--text-secondary);">
              <div style="font-size:2.5rem;margin-bottom:12px;">👈</div>
              <p>Выберите группу слева</p>
            </div>
          </div>

        <?php else: ?>

          <!-- Заголовок -->
          <div class="card mb-16">
            <div class="card-body" style="padding:16px 20px;">
              <div class="font-bold" style="font-size:1.1rem;margin-bottom:4px;">
                <?= htmlspecialchars($group['name'], ENT_QUOTES, 'UTF-8') ?>
              </div>
              <div class="text-xs text-muted">
                👥 <?= count($members) ?> студентов
              </div>
            </div>
          </div>

          <!-- Переключатель предметов (если их несколько) -->
          <?php if (count($mySubjectsInGroup) > 1): ?>
            <div class="tabs mb-16">
              <?php foreach ($mySubjectsInGroup as $sr): ?>
                <a class="tab-btn <?= (int)$sr['category_id'] === $categoryId ? 'active' : '' ?>"
                   href="<?= BASE_URL ?>/teacher_groups.php?group_id=<?= $groupId ?>&category_id=<?= $sr['category_id'] ?>">
                  <?= htmlspecialchars($sr['category_name'], ENT_QUOTES, 'UTF-8') ?>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

            <!-- ══ Уроки моего предмета в группе ══ -->
            <div class="card">
              <div class="card-body">
                <div class="flex items-center justify-between mb-16">
                  <div>
                    <div class="section-label">Уроки предмета</div>
                    <?php if ($currentSubject): ?>
                      <div class="text-xs text-muted mt-2">
                        «<?= htmlspecialchars($currentSubject['category_name'], ENT_QUOTES, 'UTF-8') ?>»
                      </div>
                    <?php endif; ?>
                  </div>
                  <?php if (!empty($availLessons)): ?>
                    <button class="btn btn-ghost btn-sm" onclick="openModal('modal-add-lesson')">+ Добавить урок</button>
                  <?php endif; ?>
                </div>

                <?php if (empty($groupLessons)): ?>
                  <p class="text-xs text-muted">Уроков этого предмета в группе пока нет</p>
                <?php else: ?>
                  <div style="display:flex;flex-direction:column;gap:6px;max-height:360px;overflow-y:auto;padding-right:4px;">
                    <?php foreach ($groupLessons as $l): ?>
                      <div class="flex items-center justify-between"
                           style="padding:8px 10px;background:rgba(255,255,255,0.03);border-radius:8px;">
                        <div>
                          <div class="text-sm"><?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action"      value="remove_lesson">
                          <input type="hidden" name="group_id"    value="<?= $groupId ?>">
                          <input type="hidden" name="lesson_id"   value="<?= $l['id'] ?>">
                          <input type="hidden" name="category_id" value="<?= $categoryId ?>">
                          <button type="submit" class="btn btn-ghost btn-sm"
                                  style="color:var(--error);padding:2px 8px;"
                                  data-confirm="Убрать урок из группы?">✕</button>
                        </form>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- ══ Студенты ══ -->
            <div class="card">
              <div class="card-body">
                <div class="flex items-center justify-between mb-16">
                  <div class="section-label">Студенты (<?= count($members) ?>)</div>
                  <?php if (!empty($nonMembers)): ?>
                    <button class="btn btn-ghost btn-sm" onclick="openModal('modal-add-member')">+ Добавить</button>
                  <?php endif; ?>
                </div>

                <?php if (empty($members)): ?>
                  <p class="text-xs text-muted">В группе нет студентов</p>
                <?php else: ?>
                  <div style="display:flex;flex-direction:column;gap:6px;max-height:360px;overflow-y:auto;padding-right:4px;">
                    <?php foreach ($members as $m): ?>
                      <div class="flex items-center justify-between"
                           style="padding:8px 10px;background:rgba(255,255,255,0.03);border-radius:8px;">
                        <div class="flex items-center" style="gap:10px;">
                          <?= render_avatar($m['login'], $m['avatar_path'] ?? null, 28) ?>
                          <div>
                            <div class="text-sm"><?= htmlspecialchars($m['login'], ENT_QUOTES, 'UTF-8') ?></div>
                            <?php if ($m['full_name'] ?? ''): ?>
                              <div class="text-xs text-muted"><?= htmlspecialchars($m['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                          </div>
                        </div>
                        <div class="flex items-center" style="gap:6px;">
                          <a href="<?= BASE_URL ?>/teacher_student.php?user_id=<?= $m['id'] ?>&group_id=<?= $groupId ?>"
                             class="btn btn-ghost btn-sm" style="padding:2px 10px;font-size:.75rem;" title="Статистика">📊</a>
                          <form action="<?= BASE_URL ?>/actions/group.php" method="POST" style="margin:0;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action"      value="remove_member">
                            <input type="hidden" name="group_id"    value="<?= $groupId ?>">
                            <input type="hidden" name="user_id"     value="<?= $m['id'] ?>">
                            <input type="hidden" name="category_id" value="<?= $categoryId ?>">
                            <button type="submit" class="btn btn-ghost btn-sm"
                                    style="color:var(--error);padding:2px 8px;"
                                    data-confirm="Убрать студента?">✕</button>
                          </form>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

          </div><!-- /grid -->
        <?php endif; ?>
      </div>
    </div>

  <?php endif; ?>
</div>

<?php if ($group && $groupId): ?>

<!-- Модал: добавить урок -->
<div id="modal-add-lesson" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Добавить урок в группу</h3>
      <button class="modal-close" onclick="closeModal('modal-add-lesson')">✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action"      value="add_lesson">
      <input type="hidden" name="group_id"    value="<?= $groupId ?>">
      <input type="hidden" name="category_id" value="<?= $categoryId ?>">
      <div class="modal-body">
        <?php if ($currentSubject): ?>
          <div class="text-xs text-muted mb-12">
            Предмет: <strong><?= htmlspecialchars($currentSubject['category_name'], ENT_QUOTES, 'UTF-8') ?></strong>
          </div>
        <?php endif; ?>
        <div class="form-group">
          <label class="form-label">Урок</label>
          <select class="form-control" name="lesson_id" required>
            <option value="">— выберите урок —</option>
            <?php foreach ($availLessons as $l): ?>
              <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-add-lesson')">Отмена</button>
        <button type="submit" class="btn btn-primary">Добавить</button>
      </div>
    </form>
  </div>
</div>

<!-- Модал: добавить студента -->
<div id="modal-add-member" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Добавить студента в группу</h3>
      <button class="modal-close" onclick="closeModal('modal-add-member')">✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action"      value="add_member">
      <input type="hidden" name="group_id"    value="<?= $groupId ?>">
      <input type="hidden" name="category_id" value="<?= $categoryId ?>">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Студент</label>
          <select class="form-control" name="user_id" required>
            <option value="">— выберите —</option>
            <?php foreach ($nonMembers as $u): ?>
              <option value="<?= $u['id'] ?>">
                <?= htmlspecialchars($u['login'], ENT_QUOTES, 'UTF-8') ?>
                <?php if ($u['full_name'] ?? ''): ?>(<?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?>)<?php endif; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-add-member')">Отмена</button>
        <button type="submit" class="btn btn-primary">Добавить</button>
      </div>
    </form>
  </div>
</div>

<?php endif; ?>

<script>
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
document.querySelectorAll('.modal-overlay').forEach(el => {
  el.addEventListener('click', e => { if (e.target === el) closeModal(el.id); });
});
</script>

<?php require_once __DIR__ . '/views/footer.php'; ?>
