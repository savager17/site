<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/controllers/AuthController.php';

// Если уже залогинен — на дашборд
if (AuthController::currentUser()) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$csrfToken = AuthController::csrfToken();
$error = htmlspecialchars($_GET['error'] ?? '', ENT_QUOTES, 'UTF-8');
$pageTitle = 'Регистрация';
require_once __DIR__ . '/views/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">&gt;_</div>
    <h1 class="auth-title">Регистрация</h1>
    <p class="auth-sub">Создайте аккаунт в CodeLearn</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/actions/register.php" method="POST" id="registerForm">
      <!-- FIX: CSRF-токен для защиты от межсайтовых запросов -->
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

      <div class="form-group">
        <label class="form-label">Логин</label>
        <input class="form-control" type="text" name="login"
               placeholder="только латиница, цифры, _" required maxlength="64" autocomplete="username">
      </div>
      <div class="form-group">
        <label class="form-label">Пароль</label>
        <!-- FIX: maxlength="128" — bcrypt обрезает >72 байт, ограничиваем явно -->
        <input class="form-control" type="password" name="password" id="reg_password"
               placeholder="минимум 6 символов" required maxlength="128" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label class="form-label">Подтвердите пароль</label>
        <input class="form-control" type="password" name="password_confirm" id="reg_password_confirm"
               placeholder="повторите пароль" required maxlength="128" autocomplete="new-password">
        <!-- FIX: сообщение об ошибке совпадения паролей на клиенте -->
        <div id="pw_mismatch" style="display:none;color:var(--danger,#f87171);font-size:0.8rem;margin-top:4px;">
          Пароли не совпадают
        </div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;">
        Зарегистрироваться
      </button>
    </form>

    <p style="text-align:center;margin-top:20px;font-size:0.875rem;color:var(--text-secondary);">
      Уже есть аккаунт? <a href="<?= BASE_URL ?>/login.php" style="color:var(--accent);">Войти</a>
    </p>
  </div>
</div>

<!-- FIX: клиентская валидация совпадения паролей -->
<script>
(function () {
  const form    = document.getElementById('registerForm');
  const pw      = document.getElementById('reg_password');
  const pwc     = document.getElementById('reg_password_confirm');
  const mismatch = document.getElementById('pw_mismatch');

  function checkMatch() {
    const bad = pwc.value.length > 0 && pw.value !== pwc.value;
    mismatch.style.display = bad ? 'block' : 'none';
    pwc.setCustomValidity(bad ? 'Пароли не совпадают' : '');
  }

  pw.addEventListener('input', checkMatch);
  pwc.addEventListener('input', checkMatch);

  form.addEventListener('submit', function (e) {
    checkMatch();
    if (pw.value !== pwc.value) {
      e.preventDefault();
    }
  });
})();
</script>

<?php require_once __DIR__ . '/views/footer.php'; ?>
