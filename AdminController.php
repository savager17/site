/* =============================================================
   CodeLearn — Terminal / Code Dark Theme
   ============================================================= */

@import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@300;400;500;600;700;800;900&display=swap');

:root {
  --accent:          #00ff88;
  --accent-dim:      #00cc6a;
  --accent-glow:     rgba(0,255,136,0.15);
  --accent-subtle:   rgba(0,255,136,0.06);
  --accent-border:   rgba(0,255,136,0.25);
  --success:       #00ff88;
  --danger:        #ff4d4d;
  --warning:       #ffcc00;
  --info:          #38bdf8;
  --bg:            #0a0c0e;
  --bg-alt:        #0d1117;
  --surface:       rgba(255,255,255,0.03);
  --surface-hover: rgba(255,255,255,0.055);
  --surface-active:rgba(255,255,255,0.08);
  --border:        rgba(255,255,255,0.07);
  --border-hover:  rgba(255,255,255,0.13);
  --text-primary:   #e6edf3;
  --text-secondary: #7d8590;
  --text-tertiary:  #484f58;
  --text-muted:     #6e7681;
  --radius-sm:  4px;
  --radius-md:  8px;
  --radius-lg:  12px;
  --radius-xl:  16px;
  --shadow-sm: 0 1px 8px rgba(0,0,0,0.5);
  --shadow-md: 0 4px 24px rgba(0,0,0,0.6);
  --shadow-lg: 0 12px 48px rgba(0,0,0,0.7);
  --glow-sm:   0 0 12px rgba(0,255,136,0.2);
  --glow-md:   0 0 28px rgba(0,255,136,0.15);
  --transition: 0.2s cubic-bezier(0.25,0.46,0.45,0.94);
  --font:  'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
  --mono:  'JetBrains Mono', 'Fira Code', 'Cascadia Code', monospace;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { font-size: 16px; scroll-behavior: smooth; }

body {
  font-family: var(--font);
  background: var(--bg);
  color: var(--text-primary);
  min-height: 100vh;
  -webkit-font-smoothing: antialiased;
  overflow-x: hidden;
}

a { color: var(--text-primary); text-decoration: none; transition: opacity var(--transition); }
a:hover { opacity: 0.8; }
img { max-width: 100%; display: block; }
code, pre { font-family: var(--mono); }

body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,255,136,0.025) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,255,136,0.025) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
  z-index: 0;
}

body::after {
  content: '';
  position: fixed;
  top: -200px;
  right: -200px;
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(0,255,136,0.04) 0%, transparent 70%);
  pointer-events: none;
  z-index: 0;
}

/* HEADER */
.site-header {
  position: sticky; top: 0; z-index: 100;
  border-bottom: 1px solid var(--border);
  background: rgba(10,12,14,0.92);
  backdrop-filter: blur(24px);
  -webkit-backdrop-filter: blur(24px);
}

.header-inner {
  max-width: 1200px; margin: 0 auto; padding: 0 32px;
  height: 58px; display: flex; align-items: center; gap: 32px;
}

.logo {
  font-family: var(--mono); font-size: 0.9rem; font-weight: 700;
  color: var(--text-primary); display: flex; align-items: center; gap: 8px; letter-spacing: -0.02em;
}

.logo-icon {
  width: 28px; height: 28px; background: var(--accent); border-radius: 6px;
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; color: #000; font-weight: 800; flex-shrink: 0;
}

.logo .dot { color: var(--text-tertiary); }

.nav { display: flex; align-items: center; gap: 2px; flex: 1; }

.nav a {
  font-family: var(--mono); font-size: 0.8rem; font-weight: 500;
  color: var(--text-secondary); padding: 6px 14px; border-radius: var(--radius-sm);
  transition: all var(--transition);
}

.nav a::before { content: '~/'; color: var(--text-tertiary); }

.nav a:hover, .nav a.active {
  color: var(--accent); opacity: 1; background: var(--accent-subtle);
}

.header-actions { display: flex; align-items: center; gap: 10px; margin-left: auto; }

/* BUTTONS */

.btn,
button,
input[type="submit"] {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;

  height: 38px;
  padding: 0 18px;

  font-family: var(--mono);
  font-size: 14px;
  font-weight: 600;
  line-height: 1;
  letter-spacing: 0.02em;

  border: none;
  border-radius: 4px;

  cursor: pointer;
  text-decoration: none;
  white-space: nowrap;

  transition: all var(--transition);

  box-sizing: border-box;
}

/* PRIMARY */

.btn-primary {
  background: var(--accent);
  color: #000;
  font-weight: 700;
  box-shadow: var(--glow-sm);
}

.btn-primary:hover {
  background: #00ffaa;
  box-shadow: var(--glow-md);
  transform: translateY(-1px);
  opacity: 1;
}

/* GHOST */

.btn-ghost {
  background: transparent;
  color: var(--text-secondary);
  border: 1px solid var(--border);
}

.btn-ghost:hover {
  color: var(--accent);
  border-color: var(--accent-border);
  background: var(--accent-subtle);
  opacity: 1;
}

/* DANGER */

.btn-danger {
  background: rgba(255,77,77,0.15);
  color: #ff6b6b;
  border: 1px solid rgba(255,77,77,0.4);
  font-weight: 700;
}

.btn-danger:hover {
  background: rgba(255,77,77,0.28);
  border-color: rgba(255,77,77,0.65);
  color: #ff4d4d;
  box-shadow: 0 0 16px rgba(255,77,77,0.25);
  opacity: 1;
}



/* SOLID DELETE — for modal confirm actions */
.btn-delete {
  background: rgba(255,77,77,0.18);
  color: #ff6b6b;
  border: 1px solid rgba(255,77,77,0.45);
  font-weight: 700;
  transition: all 0.18s ease;
}
.btn-delete:hover {
  background: rgba(255,77,77,0.32);
  border-color: #ff4d4d;
  color: #ff3333;
  box-shadow: 0 0 20px rgba(255,77,77,0.3);
  opacity: 1;
  transform: translateY(-1px);
}

/* SUCCESS */

.btn-success {
  background: var(--accent-subtle);
  color: var(--accent);
  border: 1px solid var(--accent-border);
}

/* FULL WIDTH */

.w-full,
.btn-full,
.btn-block {
  width: 100%;
}

.btn:hover {
  transform: translateY(-1px);
}

.btn:active {
  transform: translateY(0);
}

.btn {
  transition:
    background .2s,
    border-color .2s,
    color .2s,
    transform .15s,
    box-shadow .2s;
}

/* USER */
.user-badge {
  display: flex; align-items: center; gap: 10px;
  font-family: var(--mono); font-size: 0.8rem; font-weight: 500; color: var(--text-secondary);
}

.avatar {
  width: 30px; height: 30px; border-radius: var(--radius-sm);
  background: var(--accent-subtle); border: 1px solid var(--accent-border);
  color: var(--accent); font-family: var(--mono); font-size: 0.7rem; font-weight: 700;
  display: flex; align-items: center; justify-content: center;
}

/* BADGES */
.badge {
  display: inline-flex; align-items: center; padding: 2px 8px; border-radius: var(--radius-sm);
  font-family: var(--mono); font-size: 0.65rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;
}

.badge-admin { background: rgba(0,255,136,0.08); color: var(--accent); border: 1px solid var(--accent-border); }
.badge-teacher { background: rgba(99,102,241,0.10); color: #a5b4fc; border: 1px solid rgba(99,102,241,0.30); }
.badge-category { background: var(--surface); color: var(--text-secondary); border: 1px solid var(--border); font-family: var(--mono); }

/* LAYOUT */
.page-content { position: relative; z-index: 1; min-height: calc(100vh - 58px); }
.container { max-width: 1200px; margin: 0 auto; padding: 0 32px; }

/* CARDS */
.card {
  background: var(--bg-alt); border: 1px solid var(--border);
  border-radius: var(--radius-md); transition: all var(--transition); position: relative; overflow: hidden;
}
.card--table { overflow: visible; }

.card::before {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
  background: linear-gradient(90deg, transparent, rgba(0,255,136,0.2), transparent);
  opacity: 0; transition: opacity var(--transition);
}

.card:hover { border-color: var(--border-hover); background: var(--surface-hover); }
.card:hover::before { opacity: 1; }
.card-body { padding: 24px; }

/* HERO */
.hero { text-align: center; padding: 100px 0 64px; max-width: 760px; margin: 0 auto; }

.hero-label {
  display: inline-flex; align-items: center; gap: 8px;
  font-family: var(--mono); font-size: 0.72rem; font-weight: 600; letter-spacing: 0.1em;
  color: var(--accent); border: 1px solid var(--accent-border); background: var(--accent-subtle);
  padding: 5px 16px; border-radius: var(--radius-sm); margin-bottom: 36px;
}

.hero h1 {
  font-family: var(--mono); font-size: clamp(2rem, 4.5vw, 3.5rem); font-weight: 800;
  line-height: 1.1; letter-spacing: -0.03em; margin-bottom: 24px;
}

.hero h1 em { font-style: normal; color: var(--text-secondary); }

.hero p { font-size: 1rem; color: var(--text-secondary); line-height: 1.75; max-width: 500px; margin: 0 auto 40px; }
.hero-actions { display: flex; align-items: center; justify-content: center; gap: 12px; flex-wrap: wrap; }

/* STATS STRIP */
.stats-strip {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 0;
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  overflow: hidden;
  margin-bottom: 32px;
  position: relative;
}

.stats-strip--staff {
  display: flex !important;
}
.stats-strip--staff .stat-card {
  flex: 1 1 0;
}

.stats-strip::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent 0%, var(--accent-border) 30%, var(--accent) 50%, var(--accent-border) 70%, transparent 100%);
}

.stat-card {
  background: var(--bg-alt);
  padding: 28px 28px;
  display: flex;
  align-items: center;
  gap: 18px;
  transition: background var(--transition);
  position: relative;
  border-right: 1px solid var(--border);
}

.stat-card:last-child { border-right: none; }

.stat-card::after {
  content: '';
  position: absolute;
  bottom: 0; left: 28px; right: 28px;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--accent), transparent);
  opacity: 0;
  transition: opacity var(--transition);
}

.stat-card:hover { background: var(--surface-hover); }
.stat-card:hover::after { opacity: 1; }

.stat-icon {
  width: 44px; height: 44px; flex-shrink: 0;
  background: var(--accent-subtle);
  border: 1px solid var(--accent-border);
  border-radius: var(--radius-md);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.15rem;
  box-shadow: 0 0 12px rgba(0,255,136,0.08);
}

.stat-info { display: flex; flex-direction: column; gap: 3px; }

.stat-value {
  font-family: var(--mono); font-size: 2rem; font-weight: 900; color: var(--accent);
  line-height: 1; letter-spacing: -0.05em;
}

.stat-label { font-family: var(--mono); font-size: 0.62rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.12em; }

.stat-card--accent {
  background: var(--accent-subtle);
  border-right-color: var(--accent-border);
}
.stat-card--accent:hover { background: rgba(0,255,136,0.08); }

/* DASHBOARD SEARCH + CATEGORY FILTER */
.dash-search-block { display: flex; flex-direction: column; gap: 12px; }

.dash-search-row { display: flex; gap: 10px; }

.dash-search-input-wrap {
  flex: 1;
  position: relative;
  display: flex;
  align-items: center;
}

.dash-search-icon {
  position: absolute;
  left: 14px;
  font-size: 1.1rem;
  color: var(--text-tertiary);
  pointer-events: none;
  font-family: var(--mono);
}

.dash-search-input {
  width: 100%;
  background: var(--bg-alt);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: 11px 44px 11px 42px;
  font-family: var(--mono);
  font-size: 0.85rem;
  color: var(--text-primary);
  transition: all var(--transition);
  outline: none;
}
.dash-search-input:focus {
  border-color: var(--accent-border);
  background: var(--surface-hover);
  box-shadow: 0 0 0 3px var(--accent-glow);
}
.dash-search-input::placeholder { color: var(--text-tertiary); }

.dash-search-clear {
  position: absolute;
  right: 12px;
  background: none;
  border: none;
  color: var(--text-tertiary);
  cursor: pointer;
  font-size: 0.8rem;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 22px; height: 22px;
  border-radius: 50%;
  transition: all var(--transition);
}
.dash-search-clear:hover { color: var(--text-primary); background: var(--surface-active); }

.dash-cat-chips {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.dash-cat-chip {
  font-family: var(--mono);
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.04em;
  padding: 6px 14px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--bg-alt);
  color: var(--text-secondary);
  cursor: pointer;
  transition: all var(--transition);
  white-space: nowrap;
}
.dash-cat-chip:hover {
  border-color: var(--accent-border);
  color: var(--accent);
  background: var(--accent-subtle);
}
.dash-cat-chip.active {
  background: var(--accent-subtle);
  border-color: var(--accent-border);
  color: var(--accent);
  box-shadow: 0 0 8px rgba(0,255,136,0.1);
}

/* LESSON GRID NEW — без пустых ячеек */
.lesson-grid-new {
  display: grid !important;
  grid-template-columns: repeat(3, 1fr) !important;
  gap: 12px;
  padding: 4px;
}

.lesson-card-new {
  background: var(--bg-alt);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  transition: all var(--transition);
  position: relative;
  overflow: hidden;
}

.lesson-card-new::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(0,255,136,0.2), transparent);
  opacity: 0;
  transition: opacity var(--transition);
}

.lesson-card-new:hover {
  border-color: var(--border-hover);
  background: var(--surface-hover);
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}
.lesson-card-new:hover::before { opacity: 1; }
.lesson-card-new.completed { opacity: 0.5; }

.lesson-card-body {
  padding: 22px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.lesson-card-body .lesson-footer {
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

/* LESSON GRID */
.lesson-grid {
  display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 1px; background: var(--border); border: 1px solid var(--border);
  border-radius: var(--radius-md); overflow: hidden; margin-bottom: 32px;
}

.lesson-grid .card { border: none; border-radius: 0; }
.lesson-grid .card:hover { border-color: transparent; }

/* TYPOGRAPHY */
.page-title { font-size: 1.75rem; font-weight: 800; letter-spacing: -0.03em; line-height: 1.15; }
.section-label { font-family: var(--mono); font-size: 0.68rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--accent); margin-bottom: 16px; }

/* ── Accordion categories ── */
.accordion-list { display: flex; flex-direction: column; gap: 6px; }

.accordion-item {
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  overflow: hidden;
  transition: border-color var(--transition), box-shadow var(--transition);
}

.accordion-item.is-open {
  border-color: var(--accent-border);
  box-shadow: 0 0 0 1px var(--accent-border);
}

.accordion-trigger {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 20px;
  background: var(--bg-alt);
  border: none;
  cursor: pointer;
  transition: background 0.15s;
  user-select: none;
  gap: 12px;
}
.accordion-trigger:hover { background: var(--surface-hover); }

.accordion-trigger-left {
  display: flex;
  align-items: center;
  gap: 12px;
}

.accordion-dot {
  width: 7px; height: 7px;
  border-radius: 50%;
  background: var(--text-tertiary);
  flex-shrink: 0;
  transition: all var(--transition);
}

.accordion-item.is-open .accordion-dot {
  background: var(--accent);
  box-shadow: 0 0 6px rgba(0,255,136,0.6);
}

.accordion-title {
  font-family: var(--mono);
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--text-primary);
  transition: color var(--transition);
}

.accordion-item.is-open .accordion-title {
  color: var(--accent);
}

.accordion-meta {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-left: auto;
}

.accordion-count {
  font-family: var(--mono);
  font-size: 0.68rem;
  font-weight: 600;
  color: var(--text-tertiary);
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 2px 8px;
  letter-spacing: 0.03em;
}

.accordion-arrow {
  font-size: 0.75rem;
  color: var(--text-secondary);
  transition: transform 0.25s ease;
  display: inline-block;
  flex-shrink: 0;
}

.accordion-body {
  padding: 16px;
  background: var(--bg);
  border-top: 1px solid var(--border);
}
.accordion-body .lesson-grid { margin-bottom: 0; }

/* FORMS */
.form-group { margin-bottom: 18px; }
.form-label { display: block; font-family: var(--mono); font-size: 0.75rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; letter-spacing: 0.03em; }

.form-control {
  width: 100%; padding: 10px 14px;
  background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-sm);
  color: var(--text-primary); font-family: var(--mono); font-size: 0.875rem;
  transition: all var(--transition); outline: none; appearance: none;
}

.form-control:focus { border-color: var(--accent-border); background: var(--surface-hover); box-shadow: 0 0 0 3px var(--accent-glow); }
.form-control::placeholder { color: var(--text-tertiary); }
select.form-control {
  background-color: #0d1117;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2300ff88' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 14px center;
  padding-right: 36px;
  color-scheme: dark;
}
select, select option {
  background-color: #0d1117 !important;
  color: #e2e8f0 !important;
}
select option:checked {
  background-color: #1a2a1a !important;
  color: #00ff88 !important;
}
textarea.form-control { resize: vertical; min-height: 120px; }
.form-error { display: block; font-family: var(--mono); font-size: 0.75rem; color: var(--danger); margin-top: 6px; }

/* AUTH */
.auth-wrap { display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 58px); padding: 40px 24px; }
.auth-card { width: 100%; max-width: 420px; }
.auth-card .card-body { padding: 36px; }
.auth-title { font-family: var(--mono); font-size: 1.4rem; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 6px; }
.auth-sub { font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 28px; }

/* ALERTS */
.alert { padding: 12px 16px; border-radius: var(--radius-sm); font-family: var(--mono); font-size: 0.8rem; font-weight: 500; margin-bottom: 18px; border: 1px solid transparent; }
.alert-danger  { background: rgba(255,77,77,0.06); color: var(--danger); border-color: rgba(255,77,77,0.2); }
.alert-success { background: rgba(0,255,136,0.06); color: var(--accent); border-color: var(--accent-border); }
.alert-info    { background: var(--surface); color: var(--text-secondary); border-color: var(--border); }
.alert-error   { background: rgba(255,77,77,0.06); color: var(--danger); border: 1px solid rgba(255,77,77,0.2); padding: 12px 16px; border-radius: var(--radius-sm); font-family: var(--mono); font-size: 0.8rem; font-weight: 500; margin-bottom: 18px; }

/* PROGRESS */
.progress { height: 3px; background: var(--surface-active); border-radius: 100px; overflow: hidden; margin-bottom: 6px; }
.progress-bar { height: 100%; background: linear-gradient(90deg, var(--accent-dim), var(--accent)); border-radius: 100px; transition: width 0.5s ease; box-shadow: 0 0 6px rgba(0,255,136,0.4); }
.progress-info { display: flex; justify-content: space-between; font-family: var(--mono); font-size: 0.75rem; color: var(--text-secondary); }
.progress-wrap { height: 3px; background: var(--surface-active); border-radius: 100px; overflow: hidden; margin-bottom: 6px; }

/* LESSON CARD */
.lesson-card { display: flex; flex-direction: column; position: relative; }
.lesson-card.completed { opacity: 0.4; }
.lesson-meta { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
.lesson-title { font-size: 0.9375rem; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 6px; line-height: 1.35; }
.lesson-excerpt { font-size: 0.8125rem; color: var(--text-secondary); line-height: 1.65; flex: 1; }
.lesson-footer { margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
.lesson-card-inner { display: flex; flex-direction: column; height: 100%; padding: 0; }
.lesson-card-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--border); }
.lesson-category-tag { display: inline-flex; align-items: center; padding: 2px 9px; border-radius: var(--radius-sm); font-family: var(--mono); font-size: 0.68rem; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; background: var(--accent-subtle); color: var(--accent); border: 1px solid var(--accent-border); }
.completed-badge { font-family: var(--mono); font-size: 0.72rem; font-weight: 600; color: var(--accent); }
.incomplete-badge { font-family: var(--mono); font-size: 0.72rem; font-weight: 500; color: var(--text-tertiary); }

/* DASHBOARD */
.dashboard-header { padding: 52px 0 36px; }
.dashboard-greeting { font-family: var(--mono); font-size: clamp(1.5rem, 3vw, 2.25rem); font-weight: 800; letter-spacing: -0.04em; line-height: 1.1; margin-bottom: 8px; }
.dashboard-greeting span { color: var(--accent); }
.filter-bar { display: flex; gap: 10px; margin-bottom: 28px; flex-wrap: wrap; }
.filter-bar .form-control { flex: 1; min-width: 200px; }

/* LESSON PAGE */
.lesson-page { max-width: 760px; margin: 0 auto; padding: 48px 0 64px; }
.lesson-breadcrumb { font-family: var(--mono); font-size: 0.75rem; color: var(--text-tertiary); margin-bottom: 24px; display: flex; align-items: center; gap: 8px; }
.lesson-breadcrumb a { color: var(--accent); }
/* ---- Lesson content body ---- */
.lesson-content-body {
  font-size: 0.9375rem;
  line-height: 1.85;
  color: var(--text-secondary);
  margin: 8px 0;
}

/* Первый абзац — слегка крупнее как lead */
.lesson-content-body > p:first-of-type {
  font-size: 1rem;
  color: #a0aab4;
  line-height: 1.75;
  margin-bottom: 28px;
}

/* Параграфы */
.lesson-content-body p {
  margin-bottom: 16px;
}

/* Заголовки */
.lesson-content-body h1 {
  font-size: 1.5rem;
  color: var(--text-primary);
  font-weight: 800;
  letter-spacing: -0.04em;
  margin: 40px 0 16px;
  line-height: 1.2;
}
.lesson-content-body h2 {
  font-size: 1.125rem;
  color: var(--text-primary);
  font-weight: 700;
  letter-spacing: -0.02em;
  margin: 36px 0 14px;
  padding-bottom: 8px;
  border-bottom: 1px solid var(--border);
}
.lesson-content-body h3 {
  font-size: 1.1rem;
  color: #ffffff;
  font-weight: 700;
  letter-spacing: -0.02em;
  margin: 32px 0 12px;
  line-height: 1.3;
}

/* Жирный параграф-подзаголовок (из mammoth — <p><strong>Text</strong></p>) */

/* Стили на сам <p> через :has — современные браузеры */
.lesson-content-body p:has(> strong:only-child),
.lesson-content-body p:has(> b:only-child),
.lesson-content-body p.bold-heading {
  font-size: 1.1rem !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  margin-top: 28px !important;
  margin-bottom: 10px !important;
  letter-spacing: -0.02em !important;
  line-height: 1.3 !important;
}

/* Сам <strong>/<b> внутри — тоже белый, размер наследует */
.lesson-content-body p:has(> strong:only-child) > strong,
.lesson-content-body p:has(> b:only-child) > b,
.lesson-content-body p.bold-heading > strong,
.lesson-content-body p.bold-heading > b {
  color: #ffffff !important;
  font-size: inherit !important;
  font-weight: 700 !important;
}

/* Инлайн код */
.lesson-content-body code {
  background: rgba(0,255,136,0.07);
  border: 1px solid rgba(0,255,136,0.18);
  color: var(--accent);
  padding: 2px 8px;
  border-radius: var(--radius-sm);
  font-size: 0.84em;
  font-family: var(--mono);
  font-weight: 500;
  white-space: nowrap;
}

/* Жирный внутри li → выглядит как инлайн-код (COUNT(*), SUM(col) и т.п.) */
.lesson-content-body li > strong,
.lesson-content-body li > b {
  background: rgba(0,255,136,0.07);
  border: 1px solid rgba(0,255,136,0.18);
  color: var(--accent);
  padding: 1px 7px;
  border-radius: var(--radius-sm);
  font-size: 0.84em;
  font-family: var(--mono);
  font-weight: 500;
}

/* Блок кода */
.lesson-content-body pre {
  background: #0d1117;
  border: 1px solid rgba(255,255,255,0.08);
  border-left: 3px solid var(--accent);
  border-radius: var(--radius-md);
  padding: 20px 24px;
  overflow-x: auto;
  margin: 20px 0 24px;
  position: relative;
}
.lesson-content-body pre code {
  background: none;
  border: none;
  padding: 0;
  color: #c9d1d9;
  font-size: 0.875rem;
  font-family: var(--mono);
  line-height: 1.7;
  white-space: pre;
}

/* Маркированный список */
.lesson-content-body ul {
  list-style: none;
  padding: 0;
  margin: 12px 0 20px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.lesson-content-body ul li {
  display: flex;
  align-items: baseline;
  gap: 10px;
  color: var(--text-secondary);
  font-size: 0.9rem;
  line-height: 1.6;
}
.lesson-content-body ul li::before {
  content: '▸';
  color: var(--accent);
  font-size: 0.7em;
  flex-shrink: 0;
  margin-top: 2px;
}

/* Нумерованный список */
.lesson-content-body ol {
  list-style: none;
  counter-reset: lesson-ol;
  padding: 0;
  margin: 12px 0 20px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.lesson-content-body ol li {
  display: flex;
  align-items: baseline;
  gap: 12px;
  color: var(--text-secondary);
  font-size: 0.9rem;
  line-height: 1.6;
  counter-increment: lesson-ol;
}
.lesson-content-body ol li::before {
  content: counter(lesson-ol) '.';
  color: var(--accent);
  font-family: var(--mono);
  font-size: 0.8em;
  font-weight: 700;
  min-width: 18px;
  flex-shrink: 0;
}

/* Горизонтальная линия */
.lesson-content-body hr {
  border: none;
  border-top: 1px solid var(--border);
  margin: 32px 0;
}

/* Цитата / callout */
.lesson-content-body blockquote {
  border-left: 3px solid var(--accent-border);
  background: var(--accent-subtle);
  margin: 20px 0;
  padding: 14px 20px;
  border-radius: 0 var(--radius-md) var(--radius-md) 0;
  color: var(--text-secondary);
  font-style: italic;
}

/* Таблицы внутри урока */
.lesson-content-body table {
  width: 100%;
  border-collapse: collapse;
  margin: 20px 0;
  font-size: 0.875rem;
}
.lesson-content-body th {
  background: var(--surface);
  color: var(--text-primary);
  font-weight: 600;
  padding: 10px 14px;
  border: 1px solid var(--border);
  text-align: left;
}
.lesson-content-body td {
  padding: 9px 14px;
  border: 1px solid var(--border);
  color: var(--text-secondary);
}
.lesson-content-body tr:nth-child(even) td { background: rgba(255,255,255,0.015); }
.lesson-detail-layout { display: grid; grid-template-columns: 1fr 280px; gap: 24px; align-items: start; }

/* TABLE */
.table-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: var(--radius-md); }
.table-wrap--scroll { max-height: 540px; overflow-y: auto; overflow-x: auto; }
.table-wrap--scroll table { border-collapse: separate; border-spacing: 0; }
.table-wrap--scroll thead th {
  position: sticky;
  top: 0;
  z-index: 3;
  background: #0d1117;
  box-shadow: 0 1px 0 rgba(255,255,255,0.08);
}
table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
thead { border-bottom: 1px solid var(--border); background: var(--bg-alt); }
th { text-align: left; padding: 12px 20px; font-family: var(--mono); font-size: 0.68rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--accent); }
td { padding: 14px 20px; border-bottom: 1px solid var(--border); vertical-align: middle; font-size: 0.875rem; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: var(--surface); }

/* FOOTER */
.site-footer { border-top: 1px solid var(--border); text-align: center; padding: 24px; font-family: var(--mono); font-size: 0.75rem; color: var(--text-tertiary); position: relative; z-index: 1; }

/* CTA */
.cta-section { text-align: center; padding: 64px 32px; border: 1px solid var(--accent-border); border-radius: var(--radius-xl); background: var(--accent-subtle); margin-bottom: 40px; position: relative; overflow: hidden; }

/* AUTH LEGACY */
.auth-page { display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 58px); padding: 40px 24px; }
.auth-logo { font-family: var(--mono); font-size: 1.4rem; font-weight: 800; letter-spacing: -0.04em; margin-bottom: 4px; color: var(--accent); }
.auth-subtitle { font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 24px; }
.auth-footer { text-align: center; font-family: var(--mono); font-size: 0.75rem; color: var(--text-secondary); margin-top: 20px; }
.auth-footer a { color: var(--accent); }

/* MODAL */
.modal-overlay {
  position: fixed; inset: 0;
  background: rgba(0,0,0,0.8);
  backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
  z-index: 200;
  overflow-y: auto;
  opacity: 0; pointer-events: none;
  transition: opacity 0.25s ease;
}
.modal-overlay.active { opacity: 1; pointer-events: auto; }
.modal {
  background: var(--bg-alt);
  border: 1px solid var(--accent-border);
  border-radius: var(--radius-lg);
  width: calc(100% - 48px);
  max-width: 800px;
  margin: 80px auto 32px;
  transform: translateY(24px) scale(0.98);
  transition: transform 0.3s cubic-bezier(0.25,0.46,0.45,0.94);
  box-shadow: var(--glow-md), 0 24px 64px rgba(0,0,0,0.7);
}
.modal-overlay.active .modal { transform: translateY(0) scale(1); }
.modal-header { padding: 20px 24px 16px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; background: var(--bg-alt); border-radius: var(--radius-lg) var(--radius-lg) 0 0; z-index: 1; }
.modal-title { font-family: var(--mono); font-size: 1rem; font-weight: 700; letter-spacing: -0.02em; color: var(--text-primary); }
.modal-close { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--text-secondary); font-size: 0.875rem; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all var(--transition); }
.modal-close:hover { color: var(--danger); background: rgba(255,77,77,0.08); border-color: rgba(255,77,77,0.25); }
.modal-body { padding: 22px 24px 26px; }
.modal-footer { display: flex; gap: 10px; align-items: center; padding: 14px 24px; border-top: 1px solid var(--border); border-radius: 0 0 var(--radius-lg) var(--radius-lg); }
.modal-footer .btn-primary { flex: 1; }
.modal .form-control { background: var(--bg); border-color: var(--border); font-family: var(--mono); font-size: 0.875rem; }
.modal .form-control:focus { border-color: var(--accent-border); box-shadow: 0 0 0 3px var(--accent-glow); }
.modal::-webkit-scrollbar { width: 4px; }
.modal::-webkit-scrollbar-thumb { background: var(--border-hover); border-radius: 100px; }
.modal form { display: flex; flex-direction: column; }
.modal-header + form > .modal-body:first-child, .modal-header + .modal-body { padding-top: 22px; }
.modal .modal-body { padding: 22px 24px; }

/* EMPTY STATE */
.empty-state { text-align: center; padding: 64px 32px; color: var(--text-secondary); }
.empty-state-icon { font-size: 2.5rem; margin-bottom: 16px; }
.empty-state h3 { font-family: var(--mono); font-size: 1.1rem; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px; color: var(--text-primary); }
.empty-state p { font-size: 0.875rem; }

/* SEARCH */
.search-bar { display: flex; gap: 10px; flex-wrap: wrap; }
.search-input-wrap { position: relative; flex: 1; min-width: 200px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--accent); display: flex; opacity: 0.6; }
.search-input { width: 100%; padding: 10px 14px 10px 38px; background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--text-primary); font-family: var(--mono); font-size: 0.875rem; outline: none; transition: all var(--transition); }
.search-input:focus { border-color: var(--accent-border); background: var(--surface-hover); box-shadow: 0 0 0 3px var(--accent-glow); }
.search-input::placeholder { color: var(--text-tertiary); }

/* TABS */
.tabs { display: flex; gap: 2px; border-bottom: 1px solid var(--border); margin-bottom: 24px; }
.tab-btn { background: transparent; border: none; color: var(--text-secondary); font-family: var(--mono); font-size: 0.8rem; font-weight: 600; padding: 10px 18px; cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px; transition: all var(--transition); border-radius: var(--radius-sm) var(--radius-sm) 0 0; letter-spacing: 0.02em; }
.tab-btn:hover { color: var(--accent); background: var(--accent-subtle); }
.tab-btn.active { color: var(--accent); border-bottom-color: var(--accent); }
.tab-pane { display: none; }
.tab-pane.active { display: block; }

/* QUIZ */
.quiz-cta { background: var(--accent-subtle); border: 1px solid var(--accent-border); border-left: 3px solid var(--accent); border-radius: var(--radius-md); padding: 24px 28px; margin-bottom: 24px; }
.quiz-cta .quiz-icon { font-size: 1.5rem; margin-bottom: 10px; }
.quiz-cta h3 { font-size: 1rem; font-weight: 700; margin-bottom: 6px; font-family: var(--mono); }
.quiz-cta p  { font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 16px; }
.quiz-best-badge { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: var(--radius-sm); font-family: var(--mono); font-size: 0.7rem; font-weight: 700; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em; }
.quiz-best-badge.passed { background: rgba(0,255,136,0.08); color: var(--accent); border: 1px solid var(--accent-border); }
.quiz-best-badge.failed { background: rgba(255,77,77,0.08); color: var(--danger); border: 1px solid rgba(255,77,77,0.2); }
.quiz-wrap { max-width: 720px; margin: 0 auto; padding: 40px 16px 80px; }
.quiz-header { margin-bottom: 32px; }
.quiz-header h1 { font-family: var(--mono); font-size: 1.5rem; font-weight: 800; margin-bottom: 6px; letter-spacing: -0.03em; }
.quiz-progress-bar-wrap { height: 3px; background: var(--border); border-radius: 100px; margin-top: 20px; overflow: hidden; }
.quiz-progress-bar-fill { height: 100%; background: linear-gradient(90deg, var(--accent-dim), var(--accent)); border-radius: 100px; transition: width 0.4s; box-shadow: 0 0 8px rgba(0,255,136,0.4); }
.question-card { background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 24px 26px; margin-bottom: 16px; transition: border-color 0.2s ease; }
.question-card:focus-within { border-color: var(--accent-border); box-shadow: 0 0 0 1px var(--accent-border); }
.question-card.answered { border-color: var(--accent-border); }
.question-number { font-family: var(--mono); font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent); margin-bottom: 10px; }
.question-text { font-size: 1rem; font-weight: 600; line-height: 1.55; color: var(--text-primary); margin-bottom: 20px; letter-spacing: -0.01em; }
.option-label { display: flex; align-items: center; gap: 12px; padding: 11px 16px; border-radius: var(--radius-sm); border: 1px solid var(--border); margin-bottom: 8px; cursor: pointer; transition: background 0.15s ease, border-color 0.15s ease; background: var(--bg); user-select: none; font-family: var(--mono); }
.option-label:hover { background: var(--accent-subtle); border-color: var(--accent-border); }
.option-label input[type="radio"] { width: 15px; height: 15px; flex-shrink: 0; accent-color: var(--accent); cursor: pointer; }
.option-label span { font-size: 0.875rem; color: var(--text-secondary); transition: color 0.15s; }
.option-label:hover span { color: var(--text-primary); }
.option-label.selected { background: rgba(0,255,136,0.06); border-color: var(--accent-border); }
.option-label.selected span { color: var(--accent); font-weight: 600; }
.quiz-footer { display: flex; gap: 12px; margin-top: 28px; align-items: center; }
.quiz-footer .btn-ghost { flex-shrink: 0; }
.quiz-footer .btn-primary { flex: 1; padding: 14px 28px; font-size: 0.9375rem; font-weight: 700; }
.quiz-hint { text-align: center; font-family: var(--mono); font-size: 0.75rem; color: var(--text-tertiary); margin-top: 12px; }
.result-card { text-align: center; padding: 40px 32px; background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-md); margin-bottom: 28px; }
.result-score { font-family: var(--mono); font-size: 4rem; font-weight: 900; line-height: 1; margin-bottom: 6px; letter-spacing: -0.05em; }
.result-score.passed { color: var(--accent); text-shadow: 0 0 30px rgba(0,255,136,0.3); }
.result-score.failed { color: var(--danger); }
.result-label { font-family: var(--mono); font-size: 1rem; font-weight: 700; margin-bottom: 8px; }
.result-sub { font-size: 0.85rem; color: var(--text-secondary); }
.result-detail-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 28px; }
.result-detail-item { background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 16px; text-align: center; }
.result-detail-item .val { font-family: var(--mono); font-size: 1.4rem; font-weight: 800; margin-bottom: 4px; color: var(--accent); }
.result-detail-item .lbl { font-family: var(--mono); font-size: 0.68rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: .08em; }
.review-card { background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 20px 24px; margin-bottom: 14px; }
.review-card.correct { border-color: rgba(0,255,136,0.3); border-left: 3px solid var(--accent); }
.review-card.wrong   { border-color: rgba(255,77,77,0.3); border-left: 3px solid var(--danger); }
.review-q { font-size: 0.95rem; font-weight: 600; margin-bottom: 10px; }
.review-opt { font-family: var(--mono); font-size: 0.82rem; padding: 6px 10px; border-radius: var(--radius-sm); margin-bottom: 5px; }
.review-opt.correct-ans { background: rgba(0,255,136,0.08); color: var(--accent); font-weight: 600; }
.review-opt.user-wrong  { background: rgba(255,77,77,0.08); color: var(--danger); text-decoration: line-through; }
.attempts-list { margin-top: 12px; }
.attempt-row { display: flex; align-items: center; justify-content: space-between; padding: 8px 14px; border-radius: var(--radius-sm); font-family: var(--mono); font-size: 0.8rem; background: var(--bg-alt); border: 1px solid var(--border); margin-bottom: 6px; }
.attempt-score.pass { color: var(--accent); font-weight: 700; }
.attempt-score.fail { color: var(--danger); font-weight: 700; }
.quiz-action-bar { position: sticky; bottom: 0; background: rgba(10,12,14,0.95); backdrop-filter: blur(20px); border-top: 1px solid var(--accent-border); padding: 14px 16px; margin: 24px -16px -80px; z-index: 50; display: flex; gap: 10px; align-items: center; }
.quiz-action-bar .btn-ghost { flex-shrink: 0; padding: 10px 18px; }
.quiz-action-bar .btn-primary { flex: 1; padding: 12px 24px; }
.quiz-action-hint { text-align: center; font-family: var(--mono); font-size: 0.72rem; color: var(--text-tertiary); padding: 6px 0; margin: 0 -16px; background: rgba(10,12,14,0.95); }
.quiz-back-link { display: inline-flex; align-items: center; gap: 6px; font-family: var(--mono); font-size: 0.78rem; color: var(--text-tertiary); margin-bottom: 14px; transition: color 0.15s; }
.quiz-back-link:hover { color: var(--accent); opacity: 1; }
.quiz-meta { display: flex; align-items: center; gap: 16px; font-family: var(--mono); font-size: 0.78rem; color: var(--text-secondary); margin-top: 8px; flex-wrap: wrap; }
.quiz-meta-item { display: flex; align-items: center; gap: 5px; }
.quiz-meta-sep { color: var(--text-tertiary); }

/* ADMIN STATS */
.admin-stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 28px; }
.admin-stats-grid .admin-stat-card:nth-child(5) { grid-column: span 2; }
.admin-stats-grid .admin-stat-card:nth-child(6) { grid-column: span 2; }
.admin-stat-card { background: var(--bg-alt) !important; border: 1px solid var(--border) !important; border-radius: var(--radius-md) !important; padding: 22px !important; display: flex !important; flex-direction: column !important; gap: 5px !important; position: relative !important; overflow: hidden !important; transition: background var(--transition), border-color var(--transition), transform var(--transition) !important; }
.admin-stat-card:hover { background: var(--surface-hover) !important; border-color: var(--accent-border) !important; transform: translateY(-2px) !important; }
.admin-stat-icon { display: none !important; }
.admin-stat-card::after { content: ''; position: absolute; top: 16px; right: 16px; width: 6px; height: 6px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 6px rgba(0,255,136,0.5); }
.admin-stat-value { font-family: var(--mono) !important; font-size: 2rem !important; font-weight: 900 !important; letter-spacing: -0.05em !important; line-height: 1 !important; color: var(--accent) !important; margin-bottom: 2px !important; }
.admin-stat-label { font-family: var(--mono) !important; font-size: 0.7rem !important; font-weight: 500 !important; color: var(--text-secondary) !important; letter-spacing: 0.05em !important; text-transform: uppercase !important; }
.admin-stat-bar { height: 2px !important; background: var(--border) !important; border-radius: 100px !important; overflow: hidden !important; margin-top: 14px !important; }
.admin-stat-bar-fill { height: 100% !important; border-radius: 100px !important; background: linear-gradient(90deg, var(--accent-dim), var(--accent)) !important; box-shadow: 0 0 4px rgba(0,255,136,0.4) !important; }
.admin-stat-bar-quiz { background: linear-gradient(90deg, #00aa55, var(--accent)) !important; }

/* EDITOR */
.editor-toolbar { display: flex; flex-wrap: wrap; gap: 4px; padding: 8px; background: var(--bg); border-bottom: 1px solid var(--border); border-radius: var(--radius-sm) var(--radius-sm) 0 0; }
.editor-btn { padding: 4px 10px; border-radius: var(--radius-sm); font-family: var(--mono); font-size: 0.72rem; font-weight: 600; border: 1px solid var(--border); background: var(--bg-alt); cursor: pointer; color: var(--text-secondary); transition: all .15s; }
.editor-btn:hover { background: var(--accent); color: #000; border-color: var(--accent); }
.editor-area { border-radius: 0 0 var(--radius-sm) var(--radius-sm) !important; border-top: none !important; }

/* ── Rich Editor ─────────────────────────────────────────────── */
.rich-editor { border: 1px solid var(--border); border-radius: var(--radius-md); overflow: hidden; background: var(--bg); }

.rich-editor-toolbar {
  display: flex; align-items: center; flex-wrap: wrap; gap: 2px;
  padding: 8px 10px; background: var(--bg-alt);
  border-bottom: 1px solid var(--border);
}

.re-group { display: flex; align-items: center; gap: 2px; }
.re-divider { width: 1px; height: 20px; background: var(--border); margin: 0 6px; }

.re-btn {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 5px 9px; border-radius: 6px;
  border: 1px solid transparent;
  background: transparent;
  color: var(--text-secondary);
  font-size: 0.78rem; font-weight: 500;
  cursor: pointer; white-space: nowrap;
  transition: all .15s;
}
.re-btn:hover { background: rgba(255,255,255,0.06); color: var(--text-primary); border-color: var(--border); }
.re-btn.active, .re-tab.active { background: rgba(0,255,136,0.1); color: var(--accent); border-color: rgba(0,255,136,0.25); }
.re-docx-btn { background: rgba(96,165,250,0.08); color: #60a5fa !important; border-color: rgba(96,165,250,0.2) !important; }
.re-docx-btn:hover { background: rgba(96,165,250,0.18) !important; }

.re-status { font-size: 0.72rem; color: var(--text-secondary); }

.re-hints {
  display: flex; align-items: center; flex-wrap: wrap; gap: 6px;
  padding: 6px 12px; background: rgba(0,255,136,0.03);
  border-bottom: 1px solid var(--border);
  font-size: 0.72rem; color: var(--text-secondary);
}
.re-hints kbd {
  display: inline-block; padding: 1px 5px;
  border: 1px solid var(--border); border-radius: 4px;
  background: var(--bg-alt); font-size: 0.68rem;
  font-family: var(--mono); color: var(--accent);
}
.re-hints-sep { opacity: .3; }

.re-body { display: flex; min-height: 260px; }
.re-pane { flex: 1; display: flex; flex-direction: column; }
.re-code-pane { border-right: none; }
.re-split .re-code-pane { border-right: 1px solid var(--border); }

.re-textarea {
  flex: 1; width: 100%; min-height: 260px; max-height: 45vh;
  padding: 16px; border: none; outline: none;
  background: var(--bg); color: var(--text-primary);
  font-family: var(--mono); font-size: 0.82rem; line-height: 1.65;
  resize: vertical;
}
.re-textarea::placeholder { color: var(--text-secondary); opacity: .5; }

.re-preview-pane { background: var(--bg); overflow-y: auto; }
.re-preview-inner { padding: 24px; min-height: 260px; }
.quiz-count-badge { display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; background: var(--accent); color: #000; font-size: 0.65rem; font-weight: 700; margin-left: 5px; vertical-align: middle; }
.quiz-admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
.question-edit-card { background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 16px 20px; margin-bottom: 10px; }
.question-edit-card .q-text { font-family: var(--mono); font-size: 0.875rem; font-weight: 600; margin-bottom: 8px; }
.option-pill { display: inline-flex; align-items: center; gap: 5px; font-family: var(--mono); font-size: 0.7rem; padding: 3px 9px; border-radius: var(--radius-sm); margin: 2px; border: 1px solid var(--border); background: var(--bg); }
.option-pill.correct { background: rgba(0,255,136,0.08); border-color: var(--accent-border); color: var(--accent); font-weight: 700; }
.quiz-stats-row { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
.quiz-stat-pill { font-family: var(--mono); font-size: 0.75rem; padding: 4px 12px; border-radius: var(--radius-sm); background: var(--accent-subtle); color: var(--accent); border: 1px solid var(--accent-border); font-weight: 600; }
.form-label .form-label-badge { font-size: 0.7rem; color: var(--text-tertiary); font-weight: 400; margin-left: 6px; }
.page-subtitle { font-size: 0.9rem; color: var(--text-secondary); margin-top: 6px; }

/* UTILITIES */
.mb-8  { margin-bottom: 8px;  }
.mb-16 { margin-bottom: 16px; }
.mb-24 { margin-bottom: 24px; }
.mb-32 { margin-bottom: 32px; }
.mb-48 { margin-bottom: 48px; }
.mt-16 { margin-top: 16px; }
.mt-24 { margin-top: 24px; }
.text-sm { font-size: 0.875rem; }
.text-xs { font-size: 0.8125rem; }
.text-muted { color: var(--text-secondary); }
.text-center { text-align: center !important; }
.font-bold  { font-weight: 700; }
.font-black { font-weight: 900; }
.flex { display: flex; }
.flex-col { flex-direction: column; }
.items-center { align-items: center; }
.justify-between { justify-content: space-between; }
.gap-12 { gap: 12px; }
.divider { border: none; border-top: 1px solid var(--border); margin: 24px 0; }
.w-full { width: 100%; }

/* ANIMATIONS */
@keyframes fadeSlideUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
.animate-in { animation: fadeSlideUp 0.45s ease both; }
.animate-in:nth-child(1) { animation-delay: 0.04s; }
.animate-in:nth-child(2) { animation-delay: 0.08s; }
.animate-in:nth-child(3) { animation-delay: 0.12s; }
.animate-in:nth-child(4) { animation-delay: 0.16s; }
.animate-in:nth-child(5) { animation-delay: 0.20s; }
.animate-in:nth-child(6) { animation-delay: 0.24s; }

/* SCROLLBAR */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--border-hover); border-radius: 100px; }
::-webkit-scrollbar-thumb:hover { background: var(--accent-border); }

/* RESPONSIVE */
@media (max-width: 900px) { .lesson-detail-layout { grid-template-columns: 1fr; } }
@media (max-width: 768px) {
  .container { padding: 0 20px; }
  .header-inner { padding: 0 20px; gap: 16px; }
  .hero { padding: 64px 0 48px; }
  .hero h1 { font-size: 1.75rem; }
  .stats-strip { grid-template-columns: repeat(2, 1fr); }
  .lesson-grid { grid-template-columns: 1fr; }
  .nav { display: none; }
  th, td { padding: 10px 14px; }
  .admin-stats-grid { grid-template-columns: repeat(2, 1fr); }
  .admin-stats-grid .admin-stat-card:nth-child(5), .admin-stats-grid .admin-stat-card:nth-child(6) { grid-column: span 1; }
  .quiz-admin-grid { grid-template-columns: 1fr; }
}

/* =========================================================
   PROFILE PAGE
   ========================================================= */

.profile-hero-inner {
  display: flex;
  align-items: center;
  gap: 24px;
}

.profile-avatar-large {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent) 0%, var(--accent-hover) 100%);
  color: #fff;
  font-size: 1.5rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  letter-spacing: 1px;
  box-shadow: 0 0 0 3px rgba(99,102,241,0.25);
}

.profile-username {
  font-size: 1.4rem;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 8px;
  font-family: var(--font-mono);
}

.profile-meta {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.profile-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 32px;
  align-items: start;
}

.recent-lessons-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.recent-lesson-item .card-body {
  padding: 14px 18px;
}

/* Alert messages */
.alert {
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 0.85rem;
  border: 1px solid transparent;
}
.alert-success {
  background: rgba(74,222,128,0.08);
  color: var(--success);
  border-color: rgba(74,222,128,0.2);
}
.alert-error {
  background: rgba(239,68,68,0.08);
  color: var(--danger);
  border-color: rgba(239,68,68,0.2);
}

/* user-badge as link */
a.user-badge {
  cursor: pointer;
  transition: background 0.15s;
}
a.user-badge:hover {
  background: var(--surface-hover);
  border-color: var(--border-hover);
}

/* Helpers */
.mt-12 { margin-top: 12px; }
.mt-16 { margin-top: 16px; }
.mt-20 { margin-top: 20px; }
.mb-4  { margin-bottom: 4px; }
.mb-8  { margin-bottom: 8px; }
.mb-16 { margin-bottom: 16px; }
.mb-20 { margin-bottom: 20px; }

@media (max-width: 768px) {
  .profile-grid { grid-template-columns: 1fr; }
  .profile-avatar-large { width: 56px; height: 56px; font-size: 1.1rem; }
  .profile-username { font-size: 1.1rem; }
}


/* ================================================================
   CUSTOM ACCORDION — Animated smooth expand/collapse
   ================================================================ */
.accordion-body {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.38s cubic-bezier(0.4, 0, 0.2, 1),
              opacity 0.3s ease,
              padding 0.3s ease;
  opacity: 0;
  padding-top: 0;
  padding-bottom: 0;
}
.accordion-body.open {
  max-height: 2000px;
  opacity: 1;
  padding-top: 16px;
  padding-bottom: 16px;
}

/* Pulse the dot on open */
@keyframes accordionDotPop {
  0%   { transform: scale(1); }
  50%  { transform: scale(1.6); box-shadow: 0 0 12px rgba(0,255,136,0.9); }
  100% { transform: scale(1); }
}
.accordion-item.is-open .accordion-dot {
  animation: accordionDotPop 0.4s ease forwards;
}

/* Arrow transition */
.accordion-arrow {
  transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
  font-style: normal;
}
.accordion-item.is-open .accordion-arrow {
  transform: rotate(180deg) !important;
}

/* Trigger glow on open */
.accordion-item.is-open .accordion-trigger {
  background: linear-gradient(90deg, rgba(0,255,136,0.04) 0%, transparent 100%);
}

/* ================================================================
   CUSTOM CONFIRM MODAL
   ================================================================ */
#cl-confirm-overlay {
  display: none;
  position: fixed;
  inset: 0;
  z-index: 99999;
  background: rgba(0,0,0,0.72);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  align-items: center;
  justify-content: center;
  animation: clOverlayIn 0.2s ease;
}
#cl-confirm-overlay.active {
  display: flex;
}
@keyframes clOverlayIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}

#cl-confirm-box {
  background: #0d1117;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 16px;
  padding: 32px 28px 24px;
  max-width: 400px;
  width: calc(100% - 32px);
  box-shadow: 0 24px 80px rgba(0,0,0,0.8), 0 0 0 1px rgba(255,255,255,0.04);
  animation: clBoxIn 0.25s cubic-bezier(0.34,1.56,0.64,1);
  position: relative;
  text-align: center;
}
@keyframes clBoxIn {
  from { transform: scale(0.88) translateY(12px); opacity: 0; }
  to   { transform: scale(1) translateY(0);       opacity: 1; }
}

#cl-confirm-icon {
  font-size: 2.4rem;
  margin-bottom: 14px;
  display: block;
  filter: drop-shadow(0 0 12px rgba(255,77,77,0.6));
  animation: clIconPulse 1.5s ease infinite;
}
@keyframes clIconPulse {
  0%, 100% { filter: drop-shadow(0 0 8px rgba(255,77,77,0.5)); }
  50%       { filter: drop-shadow(0 0 18px rgba(255,77,77,0.9)); }
}

#cl-confirm-title {
  font-family: var(--mono);
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--text-tertiary);
  margin-bottom: 10px;
}

#cl-confirm-msg {
  font-family: var(--font);
  font-size: 0.95rem;
  color: var(--text-primary);
  line-height: 1.5;
  margin-bottom: 28px;
}

#cl-confirm-actions {
  display: flex;
  gap: 12px;
  justify-content: center;
}

.cl-confirm-btn {
  flex: 1;
  max-width: 160px;
  padding: 10px 20px;
  border-radius: 8px;
  font-family: var(--mono);
  font-size: 0.82rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  cursor: pointer;
  border: 1px solid transparent;
  transition: all 0.18s ease;
  outline: none;
}
.cl-confirm-btn-cancel {
  background: rgba(255,255,255,0.04);
  border-color: rgba(255,255,255,0.1);
  color: var(--text-secondary);
}
.cl-confirm-btn-cancel:hover {
  background: rgba(255,255,255,0.08);
  color: var(--text-primary);
}
.cl-confirm-btn-ok {
  background: rgba(255,77,77,0.18);
  border-color: rgba(255,77,77,0.5);
  color: #ff6b6b;
  font-weight: 700;
}
.cl-confirm-btn-ok:hover {
  background: rgba(255,77,77,0.32);
  border-color: #ff4d4d;
  color: #ff3333;
  box-shadow: 0 0 20px rgba(255,77,77,0.35);
  opacity: 1;
}

/* ================================================================
   CUSTOM ALERT TOASTS — upgraded
   ================================================================ */
#cl-alerts-container {
  position: fixed;
  top: 24px;
  right: 24px;
  z-index: 88888;
  display: flex;
  flex-direction: column;
  gap: 10px;
  pointer-events: none;
}

.cl-alert-toast {
  pointer-events: all;
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 14px 16px;
  border-radius: 12px;
  border: 1px solid transparent;
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  box-shadow: 0 8px 40px rgba(0,0,0,0.5);
  min-width: 280px;
  max-width: 380px;
  animation: clToastIn 0.35s cubic-bezier(0.34,1.56,0.64,1) forwards;
  position: relative;
  overflow: hidden;
}
.cl-alert-toast::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 3px;
  border-radius: 12px 0 0 12px;
}
.cl-alert-toast.toast-success { background: rgba(0,255,136,0.07); border-color: rgba(0,255,136,0.2); }
.cl-alert-toast.toast-success::before { background: #00ff88; }
.cl-alert-toast.toast-error   { background: rgba(255,77,77,0.07); border-color: rgba(255,77,77,0.2); }
.cl-alert-toast.toast-error::before   { background: #ff4d4d; }
.cl-alert-toast.toast-info    { background: rgba(56,189,248,0.07); border-color: rgba(56,189,248,0.2); }
.cl-alert-toast.toast-info::before    { background: #38bdf8; }
.cl-alert-toast.toast-warning { background: rgba(255,204,0,0.07); border-color: rgba(255,204,0,0.2); }
.cl-alert-toast.toast-warning::before { background: #ffcc00; }

@keyframes clToastIn {
  from { transform: translateX(60px); opacity: 0; }
  to   { transform: translateX(0);    opacity: 1; }
}
@keyframes clToastOut {
  from { transform: translateX(0);    opacity: 1; max-height: 200px; }
  to   { transform: translateX(60px); opacity: 0; max-height: 0; padding: 0; margin: 0; }
}
.cl-alert-toast.dismissing {
  animation: clToastOut 0.3s ease forwards;
}

.cl-toast-icon {
  font-size: 1.1rem;
  flex-shrink: 0;
  margin-top: 1px;
}
.cl-toast-body { flex: 1; }
.cl-toast-msg {
  font-family: var(--font);
  font-size: 0.87rem;
  color: var(--text-primary);
  line-height: 1.45;
}
.cl-toast-close {
  background: none;
  border: none;
  color: var(--text-tertiary);
  cursor: pointer;
  font-size: 0.8rem;
  padding: 2px 4px;
  border-radius: 4px;
  flex-shrink: 0;
  transition: color 0.15s;
}
.cl-toast-close:hover { color: var(--text-primary); }

/* Progress bar inside toast */
.cl-toast-progress {
  position: absolute;
  bottom: 0; left: 0;
  height: 2px;
  border-radius: 0 0 12px 12px;
  width: 100%;
  transform-origin: left;
  animation: clToastProgress 4s linear forwards;
}
.toast-success .cl-toast-progress { background: #00ff88; }
.toast-error   .cl-toast-progress { background: #ff4d4d; }
.toast-info    .cl-toast-progress { background: #38bdf8; }
.toast-warning .cl-toast-progress { background: #ffcc00; }
@keyframes clToastProgress {
  from { transform: scaleX(1); }
  to   { transform: scaleX(0); }
}

/* Static alert boxes (page-level, not toasts) */
.alert[data-autohide], .alert:not([data-autohide]) {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  border-radius: 10px;
  padding: 13px 16px;
  font-family: var(--mono);
  font-size: 0.8rem;
  font-weight: 500;
  position: relative;
  overflow: hidden;
}

/* ================================================================
   USER ROLE BLOCKS (admin.php tab-users)
   ================================================================ */
.users-role-section {
  margin-bottom: 32px;
}

.users-role-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 14px;
  padding-bottom: 10px;
  border-bottom: 1px solid var(--border);
}

.users-role-icon { font-size: 1.1rem; }

.users-role-title {
  font-family: var(--mono);
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--text-secondary);
}

.users-role-count {
  margin-left: auto;
  font-family: var(--mono);
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--text-tertiary);
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 2px 10px;
}

.users-role-grid {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

/* User card */
.user-card {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 18px;
  background: var(--bg-alt);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  transition: border-color 0.18s, background 0.18s;
}
.user-card:hover { background: var(--surface-hover); border-color: var(--border-hover); }

.user-card--admin  { border-left: 3px solid rgba(0,255,136,0.4); }
.user-card--teacher{ border-left: 3px solid rgba(99,102,241,0.4); }
.user-card--student{ border-left: 3px solid rgba(255,255,255,0.08); }

.user-card-avatar { flex-shrink: 0; }

.user-card-info {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.user-card-login {
  font-family: var(--mono);
  font-size: 0.875rem;
  font-weight: 700;
  color: var(--text-primary);
}

.user-card-name {
  font-size: 0.78rem;
  color: var(--text-secondary);
}

.user-card-date {
  font-family: var(--mono);
  font-size: 0.7rem;
  color: var(--text-tertiary);
}

/* Subject chips on teacher cards */
.user-card-subjects {
  display: flex;
  flex-wrap: wrap;
  gap: 5px;
  margin-top: 6px;
}

.user-subject-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: rgba(99,102,241,0.1);
  border: 1px solid rgba(99,102,241,0.25);
  border-radius: 20px;
  padding: 2px 10px;
  font-size: 0.73rem;
  color: #a5b4fc;
}

.user-subject-remove {
  background: none;
  border: none;
  cursor: pointer;
  padding: 0;
  color: rgba(165,180,252,0.45);
  font-size: 0.75rem;
  line-height: 1;
  transition: color 0.15s;
}
.user-subject-remove:hover { color: var(--danger); }

/* Role action buttons */
.user-card-actions { flex-shrink: 0; }

.user-role-btn {
  font-family: var(--mono);
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.03em;
  padding: 5px 12px;
  border-radius: var(--radius-sm);
  border: 1px solid transparent;
  cursor: pointer;
  transition: all 0.18s ease;
  white-space: nowrap;
}

.user-role-btn--promote {
  background: rgba(99,102,241,0.08);
  border-color: rgba(99,102,241,0.25);
  color: #a5b4fc;
}
.user-role-btn--promote:hover {
  background: rgba(99,102,241,0.18);
  border-color: rgba(99,102,241,0.5);
  color: #c7d2fe;
}

.user-role-btn--demote {
  background: rgba(255,255,255,0.04);
  border-color: rgba(255,255,255,0.1);
  color: var(--text-tertiary);
}
.user-role-btn--demote:hover {
  background: rgba(255,77,77,0.08);
  border-color: rgba(255,77,77,0.25);
  color: #ff6b6b;
}

@media (max-width: 640px) {
  .user-card { flex-wrap: wrap; }
  .user-card-actions { width: 100%; }
}
