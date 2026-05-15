<?php
/**
 * profile.php — страница профиля пользователя (обновлённая версия)
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Progress.php';
require_once __DIR__ . '/models/Lesson.php';
require_once __DIR__ . '/models/Group.php';
require_once __DIR__ . '/config/db.php';

AuthController::requireAuth();
$user = AuthController::currentUser();

$db = getDB();
$userModel = new User();
$userFull  = $userModel->findById((int)$user['id']);

// ─── Обработка POST-действий ────────────────────────────────────────────────
$successMsg = '';
$errorMsg   = '';
$activeTab  = $_GET['tab'] ?? 'profile';   // profile | settings

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    AuthController::verifyCsrf();
    $action = $_POST['action'] ?? '';

    // ── 1. Загрузка аватара ──────────────────────────────────────────────────
    if ($action === 'upload_avatar') {
        $file = $_FILES['avatar'] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            $errorMsg = 'Ошибка загрузки файла.';
        } else {
            $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
            if (!in_array($mime, $allowedMime, true)) {
                $errorMsg = 'Допустимые форматы: JPG, PNG, GIF, WEBP.';
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $errorMsg = 'Файл слишком большой (максимум 5 МБ).';
            } else {
                $uploadDir = __DIR__ . '/uploads/avatars/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                // Удалить старый аватар
                if (!empty($userFull['avatar_path'])) {
                    $oldFile = __DIR__ . '/' . ltrim($userFull['avatar_path'], '/');
                    if (is_file($oldFile)) unlink($oldFile);
                }
                $ext      = match($mime) {
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/gif'  => 'gif',
                    'image/webp' => 'webp',
                    default      => 'jpg',
                };
                $filename = 'avatar_' . $user['id'] . '_' . time() . '.' . $ext;
                $dest     = $uploadDir . $filename;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $avatarPath = '/uploads/avatars/' . $filename;
                    $userModel->updateAvatar((int)$user['id'], $avatarPath);
                    $userFull['avatar_path'] = $avatarPath;
                    $successMsg = 'Аватар обновлён.';
                } else {
                    $errorMsg = 'Не удалось сохранить файл.';
                }
            }
        }
        $activeTab = 'profile';
    }

    // ── 2. Удаление аватара ──────────────────────────────────────────────────
    if ($action === 'remove_avatar') {
        if (!empty($userFull['avatar_path'])) {
            $oldFile = __DIR__ . '/' . ltrim($userFull['avatar_path'], '/');
            if (is_file($oldFile)) unlink($oldFile);
        }
        $userModel->removeAvatar((int)$user['id']);
        $userFull['avatar_path'] = null;
        $successMsg = 'Аватар удалён.';
        $activeTab  = 'profile';
    }

    // ── 2б. Смена ФИО ────────────────────────────────────────────────────────
    if ($action === 'change_full_name') {
        $activeTab  = 'settings';
        $fullName   = trim($_POST['full_name'] ?? '');
        if (mb_strlen($fullName) > 128) {
            $errorMsg = 'ФИО не может быть длиннее 128 символов.';
        } else {
            $userModel->updateFullName((int)$user['id'], $fullName);
            $userFull['full_name'] = $fullName ?: null;
            $successMsg = 'ФИО успешно обновлено.';
        }
    }

    // ── 3. Смена логина ──────────────────────────────────────────────────────
    if ($action === 'change_login') {
        $activeTab = 'settings';
        $newLogin  = trim($_POST['new_login'] ?? '');
        if (strlen($newLogin) < 3 || strlen($newLogin) > 64) {
            $errorMsg = 'Логин: от 3 до 64 символов.';
        } elseif (!preg_match('/^[a-zA-Z0-9_.\-]+$/u', $newLogin)) {
            $errorMsg = 'Логин может содержать только буквы, цифры, _, ., -';
        } elseif ($newLogin === $userFull['login']) {
            $errorMsg = 'Это уже ваш текущий логин.';
        } else {
            if ($userModel->updateLogin((int)$user['id'], $newLogin)) {
                $_SESSION['user_login'] = $newLogin;
                $userFull['login'] = $newLogin;
                $user['login']     = $newLogin;
                $successMsg = 'Логин успешно изменён.';
            } else {
                $errorMsg = 'Этот логин уже занят.';
            }
        }
    }

    // ── 4. Смена email ───────────────────────────────────────────────────────
    if ($action === 'change_email') {
        $activeTab = 'settings';
        $newEmail  = trim($_POST['new_email'] ?? '');
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $errorMsg = 'Некорректный email.';
        } else {
            if ($userModel->updateEmail((int)$user['id'], $newEmail)) {
                $userFull['email'] = $newEmail;
                $successMsg = 'Email успешно обновлён.';
            } else {
                $errorMsg = 'Этот email уже привязан к другому аккаунту.';
            }
        }
    }

    // ── 5. Смена пароля ──────────────────────────────────────────────────────
    if ($action === 'change_password') {
        $activeTab       = 'settings';
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $errorMsg = 'Заполните все поля.';
        } elseif (strlen($newPassword) < 6) {
            $errorMsg = 'Новый пароль: минимум 6 символов.';
        } elseif ($newPassword !== $confirmPassword) {
            $errorMsg = 'Новые пароли не совпадают.';
        } else {
            $hash = $userModel->getPasswordHash((int)$user['id']);
            if (!$hash || !password_verify($currentPassword, $hash)) {
                $errorMsg = 'Текущий пароль неверен.';
            } else {
                $userModel->updatePassword((int)$user['id'], $newPassword);
                $successMsg = 'Пароль успешно изменён.';
            }
        }
    }
}

// ─── Статистика ─────────────────────────────────────────────────────────────
$groupModel   = new Group();
$totalLessons = $groupModel->countLessonsForUser((int)$user['id']);
$userGroups   = $groupModel->getUserGroups((int)$user['id']);

if (empty($userGroups)) {
    $stmt = $db->prepare('SELECT COUNT(*) FROM progress WHERE user_id = :uid AND completed = 1');
    $stmt->execute([':uid' => $user['id']]);
    $completedCount = (int)$stmt->fetchColumn();
} else {
    $groupIds     = array_column($userGroups, 'id');
    $placeholders = implode(',', array_fill(0, count($groupIds), '?'));
    $stmt = $db->prepare(
        "SELECT COUNT(DISTINCT p.lesson_id)
         FROM progress p
         JOIN group_lessons gl ON gl.lesson_id = p.lesson_id
         WHERE p.user_id = ?
           AND p.completed = 1
           AND gl.group_id IN ($placeholders)"
    );
    $stmt->execute(array_merge([(int)$user['id']], $groupIds));
    $completedCount = (int)$stmt->fetchColumn();
}

$stmt2 = $db->prepare(
    'SELECT COUNT(DISTINCT quiz_id) FROM quiz_attempts WHERE user_id = :uid AND passed = 1'
);
$stmt2->execute([':uid' => $user['id']]);
$quizPassedCount = (int)$stmt2->fetchColumn();

$stmt3 = $db->prepare('SELECT MAX(score) FROM quiz_attempts WHERE user_id = :uid');
$stmt3->execute([':uid' => $user['id']]);
$bestScore = $stmt3->fetchColumn();
$bestScore = $bestScore !== false ? (int)$bestScore : null;

$registeredAt  = $userFull['created_at'] ?? null;
$progressModel = new Progress();
$percentage    = $progressModel->getPercentage($user['id'], $totalLessons);

$stmt4 = $db->prepare(
    'SELECT l.id, l.title, c.name AS category_name, p.completed
     FROM progress p
     JOIN lessons l ON l.id = p.lesson_id
     LEFT JOIN categories c ON c.id = l.category_id
     WHERE p.user_id = :uid AND p.completed = 1
     ORDER BY p.id DESC LIMIT 5'
);
$stmt4->execute([':uid' => $user['id']]);
$recentLessons = $stmt4->fetchAll();

$pageTitle = 'Профиль';
require_once __DIR__ . '/views/header.php';
?>

<style>
/* ── Профиль: вкладки ───────────────────────────────────────────────── */
.profile-tabs {
  display: flex;
  gap: 4px;
  margin-bottom: 32px;
  border-bottom: 1px solid var(--border);
}
.profile-tab {
  padding: 10px 20px;
  font-size: 0.85rem;
  font-weight: 600;
  letter-spacing: 0.04em;
  color: var(--text-muted);
  cursor: pointer;
  border-bottom: 2px solid transparent;
  margin-bottom: -1px;
  text-decoration: none;
  transition: color .15s, border-color .15s;
}
.profile-tab:hover { color: var(--text); }
.profile-tab.active {
  color: var(--accent);
  border-bottom-color: var(--accent);
}

/* ── Аватар ─────────────────────────────────────────────────────────── */
.avatar-wrapper {
  position: relative;
  display: inline-block;
}
.profile-avatar-img {
  width: 80px; height: 80px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid var(--border);
}
.avatar-upload-btn {
  position: absolute;
  bottom: 0; right: 0;
  width: 28px; height: 28px;
  border-radius: 50%;
  background: var(--accent);
  color: #fff;
  border: 2px solid var(--bg-card);
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 14px;
  transition: opacity .15s;
}
.avatar-upload-btn:hover { opacity: .85; }
#avatarInput { display: none; }

/* ── Настройки: секции ──────────────────────────────────────────────── */
.settings-section {
  margin-bottom: 24px;
}
.settings-section-title {
  font-size: 0.75rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--text-muted);
  margin-bottom: 14px;
}
.settings-row {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
}
.settings-row .form-control { flex: 1; }

/* ── Разделитель ────────────────────────────────────────────────────── */
.settings-divider {
  border: none;
  border-top: 1px solid var(--border);
  margin: 24px 0;
}
</style>

<div class="container">

  <div class="section-label mb-8">Профиль</div>
  <h1 class="page-title mb-24">Личный кабинет</h1>

  <!-- Вкладки -->
  <div class="profile-tabs">
    <a href="<?= BASE_URL ?>/profile.php?tab=profile"
       class="profile-tab <?= $activeTab === 'profile' ? 'active' : '' ?>">
      Профиль
    </a>
    <a href="<?= BASE_URL ?>/profile.php?tab=settings"
       class="profile-tab <?= $activeTab === 'settings' ? 'active' : '' ?>">
      Настройки
    </a>
  </div>

  <?php if ($successMsg): ?>
    <div class="alert alert-success mb-20"><?= htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <?php if ($errorMsg): ?>
    <div class="alert alert-error mb-20"><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <!-- ════════════════════════════════════════════════════════════════════
       ВКЛАДКА: ПРОФИЛЬ
  ════════════════════════════════════════════════════════════════════ -->
  <?php if ($activeTab === 'profile'): ?>

  <!-- Карточка пользователя -->
  <div class="profile-hero card animate-in mb-32">
    <div class="card-body">
      <div class="profile-hero-inner">

        <!-- Аватар с кнопкой смены -->
        <div class="avatar-wrapper">
          <?php if (!empty($userFull['avatar_path'])): ?>
            <img src="<?= htmlspecialchars($userFull['avatar_path'], ENT_QUOTES, 'UTF-8') ?>"
                 alt="Аватар" class="profile-avatar-img">
          <?php else: ?>
            <div class="profile-avatar-large">
              <?= strtoupper(substr(htmlspecialchars($userFull['login'], ENT_QUOTES, 'UTF-8'), 0, 2)) ?>
            </div>
          <?php endif; ?>

          <!-- Кнопка «карандаш» для смены аватара -->
          <form method="POST" action="<?= BASE_URL ?>/profile.php" enctype="multipart/form-data" id="avatarForm">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="upload_avatar">
            <input type="file" name="avatar" id="avatarInput"
                   accept="image/jpeg,image/png,image/gif,image/webp"
                   onchange="document.getElementById('avatarForm').submit()">
            <button type="button" class="avatar-upload-btn"
                    onclick="document.getElementById('avatarInput').click()"
                    title="Сменить аватар">✎</button>
          </form>
        </div>

        <div class="profile-info">
          <div class="profile-username"><?= htmlspecialchars($userFull['login'], ENT_QUOTES, 'UTF-8') ?></div>
          <?php if (!empty($userFull['email'])): ?>
            <div class="text-xs text-muted mb-4"><?= htmlspecialchars($userFull['email'], ENT_QUOTES, 'UTF-8') ?></div>
          <?php endif; ?>
          <div class="profile-meta">
            <?php if ($user['role'] === 'admin'): ?>
              <span class="badge badge-admin">root</span>
            <?php else: ?>
              <span class="badge">user</span>
            <?php endif; ?>
            <?php if ($registeredAt): ?>
              <span class="text-xs text-muted">
                на платформе с <?= date('d.m.Y', strtotime($registeredAt)) ?>
              </span>
            <?php endif; ?>
          </div>
          <?php if (!empty($userFull['avatar_path'])): ?>
            <form method="POST" action="<?= BASE_URL ?>/profile.php" style="display:inline;margin-top:8px;">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="remove_avatar">
              <button type="submit" class="btn btn-ghost btn-sm" style="font-size:0.75rem;padding:4px 10px;"
                      data-confirm="Удалить аватар?">Удалить фото</button>
            </form>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>

  <!-- Статистика -->
  <div class="section-label mb-16">Статистика</div>
  <div class="stats-strip mb-32">
    <div class="stat-card animate-in">
      <div class="stat-value"><?= $completedCount ?></div>
      <div class="stat-label">Уроков пройдено</div>
    </div>
    <div class="stat-card animate-in">
      <div class="stat-value"><?= $totalLessons - $completedCount ?></div>
      <div class="stat-label">Осталось уроков</div>
    </div>
    <div class="stat-card animate-in">
      <div class="stat-value"><?= $quizPassedCount ?></div>
      <div class="stat-label">Тестов сдано</div>
    </div>
    <div class="stat-card animate-in">
      <div class="stat-value"><?= $bestScore !== null ? $bestScore . '%' : '—' ?></div>
      <div class="stat-label">Лучший результат</div>
    </div>
  </div>

  <!-- Прогресс-бар -->
  <div class="card animate-in mb-32">
    <div class="card-body">
      <div class="flex justify-between mb-8">
        <span class="text-xs text-muted">Общий прогресс по урокам</span>
        <span class="text-xs font-bold"><?= $percentage ?>%</span>
      </div>
      <div class="progress mb-8">
        <div class="progress-bar" style="width:<?= $percentage ?>%"></div>
      </div>
      <p class="text-xs text-muted"><?= $completedCount ?> из <?= $totalLessons ?> уроков завершено</p>
    </div>
  </div>

  <!-- Последние уроки -->
  <div class="section-label mb-16">Последние пройденные уроки</div>
  <?php if (empty($recentLessons)): ?>
    <div class="card animate-in">
      <div class="card-body">
        <p class="text-muted text-xs">Вы ещё не прошли ни одного урока.</p>
        <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-ghost btn-sm mt-12">Перейти к урокам →</a>
      </div>
    </div>
  <?php else: ?>
    <div class="recent-lessons-list mb-16">
      <?php foreach ($recentLessons as $lesson): ?>
        <div class="card animate-in recent-lesson-item">
          <div class="card-body">
            <div class="flex items-center justify-between">
              <div>
                <span class="badge badge-category mb-4"><?= htmlspecialchars($lesson['category_name'] ?? 'Без категории', ENT_QUOTES, 'UTF-8') ?></span>
                <div class="lesson-title" style="font-size:0.9rem;"><?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <a href="<?= BASE_URL ?>/lesson.php?id=<?= (int)$lesson['id'] ?>" class="btn btn-ghost btn-sm">→</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-ghost btn-sm">Все уроки →</a>
  <?php endif; ?>

  <?php endif; /* end profile tab */ ?>


  <!-- ════════════════════════════════════════════════════════════════════
       ВКЛАДКА: НАСТРОЙКИ
  ════════════════════════════════════════════════════════════════════ -->
  <?php if ($activeTab === 'settings'): ?>

  <div class="profile-grid">

    <!-- Левая колонка: аккаунт -->
    <div>

      <!-- Смена логина -->
      <div class="card animate-in mb-24">
        <div class="card-body">
          <div class="settings-section-title">Имя и фамилия</div>
          <p class="text-xs text-muted mb-16">
            Отображается везде вместо логина. Оставьте пустым, чтобы показывать логин.
          </p>
          <form method="POST" action="<?= BASE_URL ?>/profile.php?tab=settings" autocomplete="off">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_full_name">
            <div class="form-group mb-16">
              <label class="form-label">Имя и фамилия</label>
              <input type="text" name="full_name" class="form-control"
                     placeholder="Например: Иван Петров"
                     maxlength="128"
                     value="<?= htmlspecialchars($userFull['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-md" style="width:100%;">Сохранить</button>
          </form>

          <div class="settings-section-title" style="margin-top:32px;">Логин</div>
          <p class="text-xs text-muted mb-16">
            Текущий: <strong><?= htmlspecialchars($userFull['login'], ENT_QUOTES, 'UTF-8') ?></strong>
          </p>
          <form method="POST" action="<?= BASE_URL ?>/profile.php?tab=settings" autocomplete="off">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_login">
            <div class="form-group mb-16">
              <label class="form-label">Новый логин</label>
              <input type="text" name="new_login" class="form-control"
                     placeholder="минимум 3 символа" minlength="3" maxlength="64" required
                     pattern="[a-zA-Z0-9_.\-]+"
                     title="Только буквы, цифры, _, ., -">
            </div>
            <button type="submit" class="btn btn-primary btn-md" style="width:100%;">Сменить логин</button>
          </form>
        </div>
      </div>

      <!-- Смена email -->
      <div class="card animate-in mb-24">
        <div class="card-body">
          <div class="settings-section-title">Email</div>
          <?php if (!empty($userFull['email'])): ?>
            <p class="text-xs text-muted mb-16">
              Текущий: <strong><?= htmlspecialchars($userFull['email'], ENT_QUOTES, 'UTF-8') ?></strong>
            </p>
          <?php else: ?>
            <p class="text-xs text-muted mb-16">Email не задан</p>
          <?php endif; ?>
          <form method="POST" action="<?= BASE_URL ?>/profile.php?tab=settings" autocomplete="off">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_email">
            <div class="form-group mb-16">
              <label class="form-label">Новый email</label>
              <input type="email" name="new_email" class="form-control"
                     placeholder="example@mail.com" required>
            </div>
            <button type="submit" class="btn btn-primary btn-md" style="width:100%;">Сохранить email</button>
          </form>
        </div>
      </div>

    </div>

    <!-- Правая колонка: безопасность -->
    <div>

      <!-- Смена пароля -->
      <div class="card animate-in mb-24">
        <div class="card-body">
          <div class="settings-section-title">Безопасность</div>
          <h3 style="font-size:1rem;font-weight:600;margin-bottom:16px;">Сменить пароль</h3>
          <form method="POST" action="<?= BASE_URL ?>/profile.php?tab=settings" autocomplete="off">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_password">
            <div class="form-group mb-16">
              <label class="form-label">Текущий пароль</label>
              <input type="password" name="current_password" class="form-control"
                     placeholder="••••••••" required>
            </div>
            <div class="form-group mb-16">
              <label class="form-label">Новый пароль</label>
              <input type="password" name="new_password" class="form-control"
                     placeholder="минимум 6 символов" required minlength="6">
            </div>
            <div class="form-group mb-20">
              <label class="form-label">Подтвердите новый пароль</label>
              <input type="password" name="confirm_password" class="form-control"
                     placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-md" style="width:100%;">Сохранить пароль</button>
          </form>
        </div>
      </div>

      <!-- Аватар через настройки -->
      <div class="card animate-in">
        <div class="card-body">
          <div class="settings-section-title">Фото профиля</div>
          <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px;">
            <?php if (!empty($userFull['avatar_path'])): ?>
              <img src="<?= htmlspecialchars($userFull['avatar_path'], ENT_QUOTES, 'UTF-8') ?>"
                   alt="Аватар" class="profile-avatar-img">
            <?php else: ?>
              <div class="profile-avatar-large" style="width:56px;height:56px;font-size:1.2rem;">
                <?= strtoupper(substr(htmlspecialchars($userFull['login'], ENT_QUOTES, 'UTF-8'), 0, 2)) ?>
              </div>
            <?php endif; ?>
            <div>
              <p class="text-xs text-muted mb-8">JPG, PNG, GIF или WEBP · макс. 5 МБ</p>
              <form method="POST" action="<?= BASE_URL ?>/profile.php?tab=settings" enctype="multipart/form-data" id="avatarFormSettings">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="upload_avatar">
                <input type="file" name="avatar" id="avatarInputSettings"
                       accept="image/jpeg,image/png,image/gif,image/webp"
                       onchange="document.getElementById('avatarFormSettings').submit()">
                <button type="button" class="btn btn-ghost btn-sm"
                        onclick="document.getElementById('avatarInputSettings').click()">
                  Загрузить фото
                </button>
              </form>
            </div>
          </div>
          <?php if (!empty($userFull['avatar_path'])): ?>
            <form method="POST" action="<?= BASE_URL ?>/profile.php?tab=settings">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="remove_avatar">
              <button type="submit" class="btn btn-ghost btn-sm"
                      style="color:var(--error,#e55);"
                      data-confirm="Удалить аватар?">Удалить фото</button>
            </form>
          <?php endif; ?>
        </div>
      </div>

    </div>

  </div><!-- /profile-grid -->

  <?php endif; /* end settings tab */ ?>

</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
