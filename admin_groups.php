<?php
/**
 * admin_groups.php — управление группами (колледжная модель). PHP 8.0+
 *
 * Поток работы администратора:
 *  1. Создать группу (например «ВТ-11»)
 *  2. Вкладка «Предметы»: добавить предметы (категории), назначить учителя на каждый
 *  3. Вкладка «Студенты»: добавить студентов
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Group.php';

AuthController::requireAdmin();
$user       = AuthController::currentUser();
$ctrl       = new AdminController();
$groupModel = new Group();

$groupId = (int)($_GET['group_id'] ?? 0);
$tab     = $_GET['tab'] ?? 'subjects';
$success = htmlspecialchars($_GET['success'] ?? '', ENT_QUOTES, 'UTF-8');
$error   = htmlspecialchars($_GET['error']   ?? '', ENT_QUOTES, 'UTF-8');

$groups        = $ctrl->getGroups();
$group         = $groupId > 0 ? $ctrl->getGroup($groupId) : null;

// Данные для select-ов
$allUsers      = (new User())->getAll();
$allCategories = (new \Category())->getAll();

// Уже добавленные в группу предметы и студенты
$groupCatIds = $group ? array_column($group['subjects'], 'category_id') : [];
$memberIds   = $group ? array_column($group['members'],  'id') : [];

$availCategories = array_filter($allCategories, fn($c) => !in_array($c['id'], $groupCatIds));
$nonMembers      = array_filter($allUsers, fn($u) => !in_array($u['id'], $memberIds) && $u['role'] === 'user');

$pageTitle = 'Группы';
require_once __DIR__ . '/views/header.php';
?>

<div class="container">

  <!-- ── Шапка ───────────────────────────────────────────────── -->
  <div class="mb-32 flex items-center justify-between" style="flex-wrap:wrap;gap:16px;">
    <div>
      <div class="section-label">Администратор</div>
      <h1 class="page-title">Управление группами</h1>
      <p class="text-muted text-sm" style="margin-top:4px;">
        Каждая группа изучает предметы — на каждый предмет назначается один преподаватель
      </p>
    </div>
    <div class="flex" style="gap:8px;">
      <a href="<?= BASE_URL ?>/admin.php" class="btn btn-ghost btn-sm">← Панель</a>
      <button class="btn btn-primary btn-sm" onclick="openModal('modal-create-group')">+ Новая группа</button>
    </div>
  </div>

  <?php if ($success): ?><div class="alert alert-success" data-autohide>✓ <?= $success ?></div><?php endif; ?>
  <?php if ($error):   ?><div class="alert alert-error"   data-autohide>⚠️ <?= $error ?></div><?php endif; ?>

  <div style="display:grid;grid-template-columns:220px 1fr 240px;gap:20px;align-items:start;">

    <!-- ── Список групп ─────────────────────────────────────── -->
    <div>
      <div class="section-label mb-12">Все группы (<?= count($groups) ?>)</div>
      <?php if (empty($groups)): ?>
        <div class="card"><div class="card-body text-muted text-xs">Групп пока нет</div></div>
      <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:8px;">
          <?php foreach ($groups as $g): ?>
            <a href="<?= BASE_URL ?>/admin_groups.php?group_id=<?= $g['id'] ?>&tab=<?= urlencode($tab) ?>" style="text-decoration:none;">
              <div class="card <?= $groupId === (int)$g['id'] ? 'card--active' : '' ?>"
                   style="<?= $groupId === (int)$g['id'] ? 'border-color:var(--accent);' : '' ?>">
                <div class="card-body" style="padding:12px 14px;">
                  <div class="font-bold" style="font-size:.85rem;margin-bottom:4px;">
                    <?= htmlspecialchars($g['name'], ENT_QUOTES, 'UTF-8') ?>
                  </div>
                  <div class="text-xs text-muted">
                    👥 <?= $g['students_count'] ?> &nbsp;·&nbsp; 📖 <?= $g['lessons_count'] ?> &nbsp;·&nbsp; 🎓 <?= $g['teachers_count'] ?>
                  </div>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- ── Детали группы ────────────────────────────────────── -->
    <div>
      <?php if (!$group): ?>
        <div class="card">
          <div class="card-body" style="text-align:center;padding:56px;color:var(--text-secondary);">
            <div style="font-size:3rem;margin-bottom:12px;">👈</div>
            <p>Выберите группу слева или создайте новую</p>
          </div>
        </div>
      <?php else: ?>

        <!-- Заголовок группы -->
        <div class="card mb-16">
          <div class="card-body flex items-center justify-between" style="flex-wrap:wrap;gap:12px;padding:18px 20px;">
            <div>
              <div class="font-bold" style="font-size:1.15rem;"><?= htmlspecialchars($group['name'], ENT_QUOTES, 'UTF-8') ?></div>
              <?php if ($group['description']): ?>
                <div class="text-xs text-muted mt-4"><?= htmlspecialchars($group['description'], ENT_QUOTES, 'UTF-8') ?></div>
              <?php endif; ?>
              <div class="text-xs text-muted mt-6">
                👥 <?= $group['students_count'] ?> студ.
                &nbsp;·&nbsp; 📖 <?= $group['lessons_count'] ?> ур.
                &nbsp;·&nbsp; 🎓 <?= $group['teachers_count'] ?> пр.
              </div>
            </div>
            <div class="flex" style="gap:8px;">
              <button class="btn btn-ghost btn-sm"
                onclick="openEditGroup(<?= $group['id'] ?>, '<?= htmlspecialchars(addslashes($group['name']), ENT_QUOTES) ?>', '<?= htmlspecialchars(addslashes($group['description'] ?? ''), ENT_QUOTES) ?>')">
                ✏️ Изменить
              </button>
              <button class="btn btn-ghost btn-sm" style="color:var(--error);"
                onclick="confirmDelete(<?= $group['id'] ?>, '<?= htmlspecialchars(addslashes($group['name']), ENT_QUOTES) ?>')">
                🗑 Удалить
              </button>
            </div>
          </div>
        </div>

        <!-- Вкладки -->
        <div class="tabs mb-20">
          <a class="tab-btn <?= $tab === 'subjects' ? 'active' : '' ?>"
             href="<?= BASE_URL ?>/admin_groups.php?group_id=<?= $groupId ?>&tab=subjects">
            📖 Предметы <span class="quiz-count-badge"><?= count($group['subjects']) ?></span>
          </a>
          <a class="tab-btn <?= $tab === 'students' ? 'active' : '' ?>"
             href="<?= BASE_URL ?>/admin_groups.php?group_id=<?= $groupId ?>&tab=students">
            👥 Студенты <span class="quiz-count-badge"><?= $group['students_count'] ?></span>
          </a>
        </div>

        <?php /* ══════════════ ТАБ: ПРЕДМЕТЫ ══════════════ */ ?>
        <?php if ($tab === 'subjects'): ?>

          <!-- Добавить предмет -->
          <?php if (!empty($availCategories)): ?>
          <form action="<?= BASE_URL ?>/actions/group.php" method="POST" class="card mb-16">
            <?= csrf_field() ?>
            <input type="hidden" name="action"   value="add_subject">
            <input type="hidden" name="group_id" value="<?= $groupId ?>">
            <div class="card-body" style="display:flex;align-items:center;gap:12px;padding:14px 16px;flex-wrap:wrap;">
              <div style="flex:1;min-width:0;">
                <select class="form-control" name="category_id" required>
                  <option value="">— Выбрать предмет для добавления —</option>
                  <?php foreach ($availCategories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <button class="btn btn-primary btn-sm" type="submit">+ Добавить предмет</button>
            </div>
          </form>
          <?php endif; ?>

          <!-- Список предметов группы -->
          <?php if (empty($group['subjects'])): ?>
            <div class="card">
              <div class="card-body" style="text-align:center;padding:48px;color:var(--text-secondary);">
                <div style="font-size:2.5rem;margin-bottom:12px;">📭</div>
                <p>Добавьте предметы, которые изучает эта группа</p>
                <p class="text-xs text-muted mt-8">Предметы — это категории уроков. После добавления предмета назначьте преподавателя.</p>
              </div>
            </div>
          <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:12px;">
              <?php foreach ($group['subjects'] as $subj): ?>
                <?php $teachers = $groupModel->getTeachersForSubject((int)$subj['category_id']); ?>
                <div class="card animate-in">
                  <div class="card-body" style="padding:18px 20px;">

                    <!-- Предмет: заголовок -->
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:14px;flex-wrap:wrap;">
                      <div>
                        <div style="font-size:1rem;font-weight:700;">
                          <?= htmlspecialchars($subj['category_name'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <div class="text-xs text-muted mt-4">
                          <?= $subj['lessons_count'] ?> урок(ов) добавлено в группу
                        </div>
                        <!-- Текущий учитель -->
                        <?php if ($subj['teacher_id']): ?>
                          <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
                            <?= render_avatar($subj['teacher_login'], $subj['teacher_avatar'] ?? null, 24) ?>
                            <span class="text-sm font-bold" style="color:var(--success);">
                              <?= htmlspecialchars($subj['teacher_login'], ENT_QUOTES, 'UTF-8') ?>
                              <?php if ($subj['teacher_full_name']): ?>
                                <span class="text-muted font-normal">(<?= htmlspecialchars($subj['teacher_full_name'], ENT_QUOTES, 'UTF-8') ?>)</span>
                              <?php endif; ?>
                            </span>
                          </div>
                        <?php else: ?>
                          <div style="margin-top:8px;" class="text-xs" style="color:#f59e0b;">
                            ⚠️ Преподаватель не назначен
                          </div>
                        <?php endif; ?>
                      </div>

                      <!-- Убрать предмет -->
                      <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action"      value="remove_subject">
                        <input type="hidden" name="group_id"    value="<?= $groupId ?>">
                        <input type="hidden" name="category_id" value="<?= $subj['category_id'] ?>">
                        <button type="button" class="btn btn-ghost btn-sm" style="color:var(--error);"
                          data-confirm="<?= htmlspecialchars('Убрать предмет «' . $subj['category_name'] . '» из группы? Все уроки этого предмета в группе будут откреплены.', ENT_QUOTES) ?>"
                          data-form-submit>
                          ✕ Убрать предмет
                        </button>
                      </form>
                    </div>

                    <!-- Назначить / сменить учителя -->
                    <div style="border-top:1px solid rgba(255,255,255,0.07);padding-top:14px;">
                      <?php if (!empty($teachers)): ?>
                        <form action="<?= BASE_URL ?>/actions/group.php" method="POST"
                              style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action"      value="assign_teacher">
                          <input type="hidden" name="group_id"    value="<?= $groupId ?>">
                          <input type="hidden" name="category_id" value="<?= $subj['category_id'] ?>">
                          <label class="text-xs text-muted" style="white-space:nowrap;">
                            <?= $subj['teacher_id'] ? 'Сменить учителя:' : 'Назначить учителя:' ?>
                          </label>
                          <select class="form-control" name="teacher_id" required style="flex:1;min-width:160px;">
                            <option value="">— выберите —</option>
                            <?php foreach ($teachers as $t): ?>
                              <option value="<?= $t['id'] ?>" <?= ((int)$subj['teacher_id'] === (int)$t['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['login'], ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($t['full_name']): ?>(<?= htmlspecialchars($t['full_name'], ENT_QUOTES, 'UTF-8') ?>)<?php endif; ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                          <button type="submit" class="btn btn-primary btn-sm">
                            <?= $subj['teacher_id'] ? '🔄 Сменить' : '✓ Назначить' ?>
                          </button>
                          <?php if ($subj['teacher_id']): ?>
                            <form action="<?= BASE_URL ?>/actions/group.php" method="POST" style="margin:0;">
                              <?= csrf_field() ?>
                              <input type="hidden" name="action"      value="unassign_teacher">
                              <input type="hidden" name="group_id"    value="<?= $groupId ?>">
                              <input type="hidden" name="category_id" value="<?= $subj['category_id'] ?>">
                              <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--error);"
                                data-confirm="Открепить учителя от предмета?">Открепить</button>
                            </form>
                          <?php endif; ?>
                        </form>
                      <?php else: ?>
                        <div class="text-xs" style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.2);border-radius:8px;padding:10px 14px;color:#f59e0b;">
                          ⚠️ Нет учителей с предметом «<?= htmlspecialchars($subj['category_name'], ENT_QUOTES, 'UTF-8') ?>».
                          Назначьте предмет учителю в правой панели →
                        </div>
                      <?php endif; ?>
                    </div>

                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

        <?php /* ══════════════ ТАБ: СТУДЕНТЫ ══════════════ */ ?>
        <?php elseif ($tab === 'students'): ?>

          <!-- Добавить студента -->
          <?php if (!empty($nonMembers)): ?>
          <form action="<?= BASE_URL ?>/actions/group.php" method="POST" class="card mb-16">
            <?= csrf_field() ?>
            <input type="hidden" name="action"   value="add_member">
            <input type="hidden" name="group_id" value="<?= $groupId ?>">
            <div class="card-body" style="display:flex;align-items:center;gap:12px;padding:14px 16px;flex-wrap:wrap;">
              <div style="flex:1;min-width:0;">
                <select class="form-control" name="user_id" required>
                  <option value="">— Добавить студента —</option>
                  <?php foreach ($nonMembers as $u): ?>
                    <option value="<?= $u['id'] ?>">
                      <?= htmlspecialchars($u['login'], ENT_QUOTES, 'UTF-8') ?>
                      <?php if ($u['full_name'] ?? ''): ?>(<?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?>)<?php endif; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <button class="btn btn-primary btn-sm" type="submit">+ Добавить</button>
            </div>
          </form>
          <?php endif; ?>

          <!-- Таблица студентов -->
          <div class="card animate-in">
            <div class="table-wrap">
              <table>
                <thead>
                  <tr><th>Логин</th><th>Полное имя</th><th></th></tr>
                </thead>
                <tbody>
                  <?php if (empty($group['members'])): ?>
                    <tr><td colspan="3" class="text-center text-muted" style="padding:32px;">Студентов пока нет</td></tr>
                  <?php else: ?>
                    <?php foreach ($group['members'] as $m): ?>
                      <tr>
                        <td>
                          <div class="flex items-center" style="gap:10px;">
                            <?= render_avatar($m['login'], $m['avatar_path'] ?? null, 28) ?>
                            <span class="text-sm"><?= htmlspecialchars($m['login'], ENT_QUOTES, 'UTF-8') ?></span>
                          </div>
                        </td>
                        <td class="text-muted text-sm"><?= htmlspecialchars($m['full_name'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td style="width:60px;text-align:right;">
                          <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action"   value="remove_member">
                            <input type="hidden" name="group_id" value="<?= $groupId ?>">
                            <input type="hidden" name="user_id"  value="<?= $m['id'] ?>">
                            <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--error);padding:2px 8px;"
                              data-confirm="Убрать студента из группы?">✕</button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

        <?php endif; ?>

      <?php endif; ?>
    </div>

    <!-- ── Правая панель: Учителя и предметы ──────────────────── -->
    <div>
      <div class="section-label mb-12">🎓 Учителя → предметы</div>
      <?php
        $allTeachers = array_filter($allUsers, fn($u) => $u['role'] === 'teacher');
      ?>
      <?php if (empty($allTeachers)): ?>
        <div class="card">
          <div class="card-body text-xs text-muted" style="padding:14px;">
            Нет преподавателей.<br>Измените роль пользователя на teacher.
          </div>
        </div>
      <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:8px;">
          <?php foreach ($allTeachers as $t): ?>
            <?php $tSubjs = $groupModel->getTeacherSubjects((int)$t['id']); ?>
            <div class="card animate-in">
              <div class="card-body" style="padding:12px 14px;">

                <!-- Учитель: имя -->
                <div class="flex items-center" style="gap:8px;margin-bottom:8px;">
                  <?= render_avatar($t['login'], $t['avatar_path'] ?? null, 26) ?>
                  <div>
                    <div class="font-bold" style="font-size:.82rem;"><?= htmlspecialchars($t['login'], ENT_QUOTES, 'UTF-8') ?></div>
                    <?php if ($t['full_name'] ?? ''): ?>
                      <div class="text-xs text-muted" style="font-size:.72rem;"><?= htmlspecialchars($t['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <!-- Текущие предметы учителя -->
                <?php if (!empty($tSubjs)): ?>
                  <div style="display:flex;flex-wrap:wrap;gap:4px;margin-bottom:8px;">
                    <?php foreach ($tSubjs as $s): ?>
                      <span style="display:inline-flex;align-items:center;gap:4px;background:rgba(99,102,241,0.12);border:1px solid rgba(99,102,241,0.25);border-radius:20px;padding:2px 8px;font-size:.7rem;color:#a5b4fc;">
                        <?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') ?>
                        <form action="<?= BASE_URL ?>/actions/group.php" method="POST" style="margin:0;line-height:1;">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action"      value="remove_teacher_subject">
                          <input type="hidden" name="teacher_id"  value="<?= $t['id'] ?>">
                          <input type="hidden" name="category_id" value="<?= $s['id'] ?>">
                          <button type="submit" style="background:none;border:none;cursor:pointer;padding:0 0 0 2px;color:rgba(165,180,252,0.55);font-size:.75rem;line-height:1;vertical-align:middle;"
                            data-confirm="Убрать предмет у учителя?" title="Убрать">✕</button>
                        </form>
                      </span>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <div class="text-xs text-muted" style="margin-bottom:8px;font-style:italic;">нет предметов</div>
                <?php endif; ?>

                <!-- Добавить предмет учителю -->
                <?php
                  $tSubjIds   = array_column($tSubjs, 'id');
                  $freeCats   = array_filter($allCategories, fn($c) => !in_array($c['id'], $tSubjIds));
                ?>
                <?php if (!empty($freeCats)): ?>
                  <form action="<?= BASE_URL ?>/actions/group.php" method="POST"
                        style="display:flex;gap:6px;align-items:center;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action"     value="add_teacher_subject">
                    <input type="hidden" name="teacher_id" value="<?= $t['id'] ?>">
                    <select name="category_id" class="form-control" required
                            style="font-size:.72rem;padding:4px 6px;height:auto;flex:1;">
                      <option value="">+ предмет</option>
                      <?php foreach ($freeCats as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm"
                            style="padding:4px 10px;font-size:.72rem;white-space:nowrap;">+</button>
                  </form>
                <?php endif; ?>

              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<!-- ── Модал: создать группу ── -->
<div id="modal-create-group" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Новая группа</h3>
      <button class="modal-close" onclick="closeModal('modal-create-group')">✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="create_group">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Название *</label>
          <input class="form-control" type="text" name="name" placeholder="Например: ВТ-11" required maxlength="128" autofocus>
        </div>
        <div class="form-group">
          <label class="form-label">Описание</label>
          <input class="form-control" type="text" name="description" placeholder="Необязательно" maxlength="255">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-create-group')">Отмена</button>
        <button type="submit" class="btn btn-primary">Создать</button>
      </div>
    </form>
  </div>
</div>

<!-- ── Модал: изменить группу ── -->
<div id="modal-edit-group" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Изменить группу</h3>
      <button class="modal-close" onclick="closeModal('modal-edit-group')">✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action"   value="update_group">
      <input type="hidden" name="group_id" id="editGroupId">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Название *</label>
          <input class="form-control" type="text" name="name" id="editGroupName" required maxlength="128">
        </div>
        <div class="form-group">
          <label class="form-label">Описание</label>
          <input class="form-control" type="text" name="description" id="editGroupDesc" maxlength="255">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit-group')">Отмена</button>
        <button type="submit" class="btn btn-primary">Сохранить</button>
      </div>
    </form>
  </div>
</div>

<!-- ── Модал: удалить группу ── -->
<div id="modal-delete-group" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Удалить группу</h3>
      <button class="modal-close" onclick="closeModal('modal-delete-group')">✕</button>
    </div>
    <form action="<?= BASE_URL ?>/actions/group.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action"   value="delete_group">
      <input type="hidden" name="group_id" id="deleteGroupId">
      <div class="modal-body">
        <p>Удалить группу <strong id="deleteGroupName"></strong>?</p>
        <p class="text-muted text-xs mt-8">Студенты и уроки останутся в системе — удалятся только привязки.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('modal-delete-group')">Отмена</button>
        <button type="submit" class="btn btn-delete">🗑 Удалить</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
function openEditGroup(id, name, desc) {
  document.getElementById('editGroupId').value   = id;
  document.getElementById('editGroupName').value = name;
  document.getElementById('editGroupDesc').value = desc;
  openModal('modal-edit-group');
}
function confirmDelete(id, name) {
  document.getElementById('deleteGroupId').value         = id;
  document.getElementById('deleteGroupName').textContent = name;
  openModal('modal-delete-group');
}
document.querySelectorAll('.modal-overlay').forEach(el => {
  el.addEventListener('click', e => { if (e.target === el) closeModal(el.id); });
});
</script>

<?php require_once __DIR__ . '/views/footer.php'; ?>
