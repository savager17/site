<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config/db.php';

// Авторизованных сразу на дашборд
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$pageTitle = 'CodeLearn';
$user = null;
require_once __DIR__ . '/views/header.php';
?>

<style>
.landing-hero {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 100px 24px 80px;
  position: relative;
}

.landing-hero::before {
  content: '';
  position: absolute;
  top: 0; left: 50%; transform: translateX(-50%);
  width: 600px; height: 400px;
  background: radial-gradient(ellipse at center, rgba(0,255,136,0.07) 0%, transparent 70%);
  pointer-events: none;
}

.hero-label {
  font-family: var(--mono);
  font-size: .75rem;
  font-weight: 600;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--accent);
  background: var(--accent-subtle);
  border: 1px solid var(--accent-border);
  padding: 4px 14px;
  border-radius: 20px;
  margin-bottom: 28px;
  display: inline-block;
}

.hero-title {
  font-family: var(--mono);
  font-size: clamp(2.4rem, 6vw, 4rem);
  font-weight: 800;
  line-height: 1.12;
  letter-spacing: -.03em;
  color: var(--text-primary);
  margin: 0 0 16px;
}

.hero-title span {
  color: var(--accent);
}

.hero-sub {
  font-size: 1.05rem;
  color: var(--text-secondary);
  max-width: 480px;
  line-height: 1.65;
  margin: 0 auto 40px;
}

.hero-actions {
  display: flex;
  gap: 12px;
  justify-content: center;
  flex-wrap: wrap;
}

.hero-actions .btn {
  font-size: .9rem;
  padding: 11px 28px;
}

.landing-features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 16px;
  max-width: 900px;
  margin: 0 auto 80px;
  padding: 0 24px;
}

.feature-card {
  background: var(--bg-alt);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 28px 24px;
  transition: border-color .2s, transform .2s;
}

.feature-card:hover {
  border-color: var(--accent-border);
  transform: translateY(-2px);
}

.feature-icon {
  font-size: 1.8rem;
  margin-bottom: 14px;
  display: block;
}

.feature-title {
  font-family: var(--mono);
  font-size: .9rem;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 8px;
}

.feature-desc {
  font-size: .85rem;
  color: var(--text-secondary);
  line-height: 1.6;
}

.landing-cta {
  text-align: center;
  padding: 0 24px 100px;
}

.cta-box {
  display: inline-block;
  background: var(--bg-alt);
  border: 1px solid var(--accent-border);
  border-radius: 18px;
  padding: 48px 56px;
  position: relative;
  overflow: hidden;
}

.cta-box::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0; height: 1px;
  background: linear-gradient(90deg, transparent, rgba(0,255,136,.4) 50%, transparent);
}

.cta-box h2 {
  font-family: var(--mono);
  font-size: 1.5rem;
  font-weight: 700;
  margin: 0 0 10px;
}

.cta-box p {
  color: var(--text-secondary);
  font-size: .9rem;
  margin: 0 0 28px;
}
</style>

<!-- Hero -->
<section class="landing-hero">
  <div class="hero-label">// платформа для обучения коду</div>
  <h1 class="hero-title">
    Учи программирование.<br>
    <span>Шаг за шагом.</span>
  </h1>
  <p class="hero-sub">
    Структурированные уроки, тесты после каждой темы и отслеживание прогресса.
    Начни прямо сейчас — это бесплатно.
  </p>
  <div class="hero-actions">
    <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary">Начать обучение →</a>
    <a href="<?= BASE_URL ?>/login.php"    class="btn btn-ghost">Войти</a>
  </div>
</section>

<!-- Features -->
<section class="landing-features">
  <div class="feature-card">
    <span class="feature-icon">📚</span>
    <div class="feature-title">Структурированные уроки</div>
    <p class="feature-desc">Темы разбиты по категориям. Учись в своём темпе, отмечай пройденное.</p>
  </div>
  <div class="feature-card">
    <span class="feature-icon">📝</span>
    <div class="feature-title">Тесты после каждой темы</div>
    <p class="feature-desc">Закрепляй знания. Тест можно пересдать — система запоминает лучший результат.</p>
  </div>
  <div class="feature-card">
    <span class="feature-icon">📊</span>
    <div class="feature-title">Отслеживание прогресса</div>
    <p class="feature-desc">Видишь сколько уроков пройдено и какие тесты сданы — в реальном времени.</p>
  </div>
</section>

<!-- CTA -->
<section class="landing-cta">
  <div class="cta-box">
    <h2>Готов начать?</h2>
    <p>Регистрация занимает меньше минуты</p>
    <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary" style="font-size:.95rem;padding:12px 36px;">
      Создать аккаунт
    </a>
    <div style="margin-top:16px;font-size:.8rem;color:var(--text-tertiary);">
      Уже есть аккаунт? <a href="<?= BASE_URL ?>/login.php" style="color:var(--accent);">Войти</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/views/footer.php'; ?>
