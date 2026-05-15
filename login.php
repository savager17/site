<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/controllers/AuthController.php';

$user = AuthController::currentUser();
if ($user) { header('Location: ' . BASE_URL . '/dashboard.php'); exit; }

// FIX: генерируем CSRF-токен для формы входа
$csrfToken = AuthController::csrfToken();
$error = htmlspecialchars($_GET['error'] ?? '', ENT_QUOTES, 'UTF-8');
$pageTitle = 'Вход';
require_once __DIR__ . '/views/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card animate-in">
    <div class="card">
      <div class="card-body">
        <div class="auth-title">Добро пожаловать</div>
        <p class="auth-sub">Войдите в аккаунт, чтобы продолжить</p>

        <?php if ($error): ?>
          <div class="alert alert-danger">⚠ <?= $error ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/actions/login.php" method="POST" autocomplete="on">
          <!-- FIX: CSRF-токен -->
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

          <div class="form-group">
            <label class="form-label" for="login">Логин</label>
            <input class="form-control" type="text" id="login" name="login"
                   placeholder="Ваш логин" autocomplete="username" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="password">Пароль</label>
            <input class="form-control" type="password" id="password" name="password"
                   placeholder="Ваш пароль" autocomplete="current-password" required>
          </div>
          <button type="submit" class="btn btn-primary btn-md" style="width:100%;margin-top:8px;">
            Войти
          </button>
        </form>

        <hr class="divider">
        <p class="text-xs text-muted text-center">
          Нет аккаунта? <a href="<?= BASE_URL ?>/register.php" style="color:var(--text-primary);">Зарегистрироваться</a>
        </p>
        <!-- FIX: демо-пароли убраны из интерфейса (оставьте только для dev-окружения) -->
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
