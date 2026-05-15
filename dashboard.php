<?php
/**
 * dashboard.php — PHP 8.0+
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LessonController.php';

AuthController::requireAuth();
$user = AuthController::currentUser();

$search     = trim($_GET['search'] ?? '');
$controller = new LessonController();

$isStaff = in_array($user['role'], ['teacher', 'admin'], true);

if ($isStaff) {
    require_once __DIR__ . '/models/Lesson.php';
    require_once __DIR__ . '/models/Category.php';
    $lessonModel = new Lesson();
    $catModel    = new Category();
    $allLessons  = $lessonModel->getAll($search);
    $lessons     = $allLessons;
    $userGroups  = [];
    $percentage  = 0;
    $catCount    = count($catModel->getAll());
} else {
    $data       = $controller->index((int) $user['id'], $search);
    $lessons    = $data['lessons'];
    $userGroups = $data['groups'];
    $percentage = $data['percentage'];
    $catCount   = 0;
}

$completedCount  = $isStaff ? 0 : count(array_filter($lessons, fn($l) => $l['completed']));
$quizPassedCount = $isStaff ? 0 : count(array_filter($lessons, fn($l) => $l['quiz_passed'] ?? false));

// BUG FIX: $grouped нужен до рендера страницы — для чипсов категорий
$grouped = [];
foreach ($lessons as $lesson) {
    $grouped[$lesson['category_name']][] = $lesson;
}

$pageTitle = 'Уроки';
require_once __DIR__ . '/views/header.php';
?>

<div class="container">

  <div class="dashboard-header">
    <div>
      <div class="section-label">Личный кабинет</div>
      <h1 class="dashboard-greeting">
        Привет, <?= htmlspecialchars($user['login'], ENT_QUOTES, 'UTF-8') ?>.<br>
        <?php if (!$isStaff): ?>
          <span>Продолжай обучение.</span>
        <?php else: ?>
          <span>Добро пожаловать.</span>
        <?php endif; ?>
      </h1>
      <?php if (!empty($userGroups)): ?>
        <div class="flex" style="gap:6px;flex-wrap:wrap;margin-top:10px;">
          <?php foreach ($userGroups as $g): ?>
            <span class="badge badge-category">👥 <?= htmlspecialchars($g['name'], ENT_QUOTES, 'UTF-8') ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Stats: inline styles чтобы точно работало -->
  <?php if ($isStaff): ?>
  <div style="
    display:flex;
    border:1px solid rgba(255,255,255,0.07);
    border-radius:12px;
    overflow:hidden;
    margin-bottom:32px;
    position:relative;
  ">
    <div style="position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(0,255,136,0.25) 30%,#00ff88 50%,rgba(0,255,136,0.25) 70%,transparent);pointer-events:none;"></div>
    <div class="stat-card" style="flex:1;border-right:1px solid rgba(255,255,255,0.07);">
      <div class="stat-icon">📚</div>
      <div class="stat-info">
        <div class="stat-value"><?= count($lessons) ?></div>
        <div class="stat-label">Всего уроков</div>
      </div>
    </div>
    <div class="stat-card" style="flex:1;">
      <div class="stat-icon">🗂️</div>
      <div class="stat-info">
        <div class="stat-value"><?= $catCount ?></div>
        <div class="stat-label">Категорий</div>
      </div>
    </div>
  </div>
  <?php else: ?>
  <div style="
    display:grid;
    grid-template-columns:repeat(4,1fr);
    border:1px solid rgba(255,255,255,0.07);
    border-radius:12px;
    overflow:hidden;
    margin-bottom:32px;
    position:relative;
  ">
    <div style="position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(0,255,136,0.25) 30%,#00ff88 50%,rgba(0,255,136,0.25) 70%,transparent);z-index:1;pointer-events:none;"></div>
    <div class="stat-card" style="border-right:1px solid rgba(255,255,255,0.07);">
      <div class="stat-icon">📚</div>
      <div class="stat-info">
        <div class="stat-value"><?= count($lessons) ?></div>
        <div class="stat-label">Всего уроков</div>
      </div>
    </div>
    <div class="stat-card" style="border-right:1px solid rgba(255,255,255,0.07);">
      <div class="stat-icon">✅</div>
      <div class="stat-info">
        <div class="stat-value"><?= $completedCount ?></div>
        <div class="stat-label">Пройдено</div>
      </div>
    </div>
    <div class="stat-card" style="border-right:1px solid rgba(255,255,255,0.07);">
      <div class="stat-icon">🧪</div>
      <div class="stat-info">
        <div class="stat-value"><?= $quizPassedCount ?></div>
        <div class="stat-label">Тестов сдано</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📈</div>
      <div class="stat-info">
        <div class="stat-value"><?= $percentage ?>%</div>
        <div class="stat-label">Прогресс</div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Search + Category filter -->
  <div class="dash-search-block mb-24">
    <div class="dash-search-row">
      <div class="dash-search-input-wrap">
        <span class="dash-search-icon">⌕</span>
        <input type="text" id="lessonSearch" class="dash-search-input"
               placeholder="Поиск по урокам..."
               value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
        <button id="lessonSearchClear" class="dash-search-clear" style="display:none;">✕</button>
      </div>
    </div>
    <?php if (!empty($grouped)): ?>
    <div class="dash-cat-chips" id="catChips">
      <button class="dash-cat-chip active" data-cat="all">Все</button>
      <?php foreach (array_keys($grouped) as $catName): ?>
        <button class="dash-cat-chip" data-cat="<?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?>">
          <?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?>
        </button>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div id="noResults" style="display:none;" class="cta-section">
    <div style="font-size:2rem;margin-bottom:12px;">📭</div>
    <h3 class="page-title mb-8">Ничего не найдено</h3>
    <p class="text-muted">Попробуйте изменить запрос или выбрать другую категорию.</p>
  </div>

  <?php if (empty($lessons)): ?>
    <div class="cta-section">
      <?php if (empty($userGroups) && $user['role'] === 'user'): ?>
        <div style="font-size:2rem;margin-bottom:12px;">🔒</div>
        <h3 class="page-title mb-8">Вы не добавлены ни в одну группу</h3>
        <p class="text-muted">Обратитесь к преподавателю, чтобы он добавил вас в группу — тогда уроки станут доступны.</p>
      <?php elseif ($search): ?>
        <div style="font-size:2rem;margin-bottom:12px;">📭</div>
        <h3 class="page-title mb-8">Уроки не найдены</h3>
        <p class="text-muted">Попробуйте изменить запрос.</p>
      <?php else: ?>
        <div style="font-size:2rem;margin-bottom:12px;">📭</div>
        <h3 class="page-title mb-8">В вашей группе пока нет уроков</h3>
        <p class="text-muted">Преподаватель ещё не добавил уроки в вашу группу.</p>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <?php /* $grouped уже вычислен выше */ ?>

    <div class="accordion-list">
    <?php foreach ($grouped as $categoryName => $catLessons): ?>
      <?php $catId = 'cat-' . md5($categoryName); ?>
      <div class="accordion-item">
        <div class="accordion-trigger" onclick="toggleAccordion('<?= $catId ?>', this)">
          <div class="accordion-trigger-left">
            <span class="accordion-dot"></span>
            <span class="accordion-title"><?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <div class="accordion-meta">
            <span class="accordion-count"><?= count($catLessons) ?> уроков</span>
            <span class="accordion-arrow">▾</span>
          </div>
        </div>
        <div class="accordion-body" id="<?= $catId ?>">
          <div class="lesson-grid-new">
            <?php foreach ($catLessons as $lesson): ?>
              <?php
                $lid     = (int) $lesson['id'];
                $ltitle  = htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8');
                $excerpt = htmlspecialchars(mb_strimwidth(strip_tags($lesson['content']), 0, 110, '…'), ENT_QUOTES, 'UTF-8');
                $done    = (bool) ($lesson['completed'] ?? false);
                $hasQuiz = (bool) ($lesson['has_quiz'] ?? false);
                $qPassed = (bool) ($lesson['quiz_passed'] ?? false);
                $qScore  = $lesson['quiz_score'] ?? null;
              ?>
              <div class="lesson-card-new <?= $done ? 'completed' : '' ?>">
                <div class="lesson-card-body">
                  <div class="lesson-meta">
                    <?php if ($done): ?>
                      <span class="badge" style="background:rgba(74,222,128,0.1);color:var(--success);border-color:rgba(74,222,128,0.2);">✓ Пройден</span>
                    <?php endif; ?>
                    <?php if ($hasQuiz): ?>
                      <?php if ($qPassed): ?>
                        <span class="badge" style="background:rgba(99,102,241,0.1);color:var(--accent);border-color:rgba(99,102,241,0.25);">🧪 <?= $qScore ?>%</span>
                      <?php else: ?>
                        <span class="badge" style="background:rgba(255,255,255,0.04);color:var(--text-secondary);">🧪 Тест</span>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                  <div class="lesson-title"><?= $ltitle ?></div>
                  <div class="lesson-excerpt"><?= $excerpt ?></div>
                  <div class="lesson-footer">
                    <span class="text-xs text-muted"><?= $isStaff ? '' : ($done ? 'Завершён' : 'В процессе') ?></span>
                    <a href="<?= BASE_URL ?>/lesson.php?id=<?= $lid ?>" class="btn btn-ghost btn-sm">Открыть →</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    </div>

    <script>
    function toggleAccordion(id, trigger) {
      const body  = document.getElementById(id);
      const item  = trigger.closest('.accordion-item');
      const isOpen = body.classList.contains('open');

      // Collapse all other accordions
      document.querySelectorAll('.accordion-body.open').forEach(function(b) {
        if (b !== body) {
          b.classList.remove('open');
          const otherItem = b.closest('.accordion-item');
          if (otherItem) otherItem.classList.remove('is-open');
        }
      });

      body.classList.toggle('open', !isOpen);
      item.classList.toggle('is-open', !isOpen);
      // Arrow rotation handled by CSS (.accordion-item.is-open .accordion-arrow)
    }

    document.addEventListener('DOMContentLoaded', function() {

      const searchInput = document.getElementById('lessonSearch');
      const clearBtn    = document.getElementById('lessonSearchClear');
      const catChips    = document.querySelectorAll('.dash-cat-chip');
      const accordions  = document.querySelectorAll('.accordion-item');
      const noResults   = document.getElementById('noResults');

      let activeCat = 'all';

      function applyFilters() {
        const query = searchInput.value.trim().toLowerCase();
        clearBtn.style.display = query ? 'flex' : 'none';

        let anyVisible = false;

        accordions.forEach(acc => {
          const catTitle = acc.querySelector('.accordion-title').textContent.trim();
          const catMatch = activeCat === 'all' || activeCat === catTitle;

          if (!catMatch) {
            acc.style.display = 'none';
            return;
          }

          if (!query) {
            acc.style.display = '';
            anyVisible = true;
            // показываем все карточки
            acc.querySelectorAll('.lesson-card-new').forEach(c => c.style.display = '');
            return;
          }

          // если запрос совпадает с названием категории — показываем все уроки в ней
          const catMatches = catTitle.toLowerCase().includes(query);
          if (catMatches) {
            acc.style.display = '';
            acc.querySelectorAll('.lesson-card-new').forEach(c => c.style.display = '');
            const body  = acc.querySelector('.accordion-body');
            const arrow = acc.querySelector('.accordion-arrow');
            if (body && !body.classList.contains('open')) {
              body.classList.add('open');
              acc.classList.add('is-open');
              if (arrow) arrow.style.transform = 'rotate(180deg)';
            }
            anyVisible = true;
            return;
          }

          // фильтр по тексту внутри карточек
          let anyCard = false;
          acc.querySelectorAll('.lesson-card-new').forEach(card => {
            const text = card.textContent.toLowerCase();
            const show = text.includes(query);
            card.style.display = show ? '' : 'none';
            if (show) anyCard = true;
          });

          if (anyCard) {
            acc.style.display = '';
            // открываем аккордеон если был закрыт
            const body  = acc.querySelector('.accordion-body');
            const arrow = acc.querySelector('.accordion-arrow');
            if (body && !body.classList.contains('open')) {
              body.classList.add('open');
              acc.classList.add('is-open');
              if (arrow) arrow.style.transform = 'rotate(180deg)';
            }
            anyVisible = true;
          } else {
            acc.style.display = 'none';
          }
        });

        noResults.style.display = anyVisible ? 'none' : '';
      }

      searchInput.addEventListener('input', applyFilters);

      clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        applyFilters();
        searchInput.focus();
      });

      catChips.forEach(chip => {
        chip.addEventListener('click', function() {
          catChips.forEach(c => c.classList.remove('active'));
          this.classList.add('active');
          activeCat = this.dataset.cat;
          applyFilters();
        });
      });
    });
    </script>

  <?php endif; ?>

</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
