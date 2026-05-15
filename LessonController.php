/**
 * main.js — LearnifyPro v2
 * Tabs · Modals · Progress bars · Alerts · Confirm · Custom Toast
 */

/* ================================================================
   CUSTOM TOAST / NOTIFICATION
================================================================ */
function showToast(message, type) {
  type = type || 'info';
  // Remove existing toasts
  document.querySelectorAll('.lp-toast').forEach(function(t) { t.remove(); });

  var icons = { info: '⚠️', success: '✓', error: '✗' };
  var colors = {
    info:    { bg: 'rgba(251,191,36,0.10)', border: 'rgba(251,191,36,0.30)', color: '#fbbf24' },
    success: { bg: 'rgba(74,222,128,0.10)', border: 'rgba(74,222,128,0.30)', color: '#4ade80' },
    error:   { bg: 'rgba(248,113,113,0.10)', border: 'rgba(248,113,113,0.30)', color: '#f87171' }
  };
  var c = colors[type] || colors.info;

  var toast = document.createElement('div');
  toast.className = 'lp-toast';
  toast.innerHTML =
    '<div class="lp-toast-icon">' + icons[type] + '</div>' +
    '<div class="lp-toast-msg">' + message + '</div>' +
    '<button class="lp-toast-close" onclick="this.parentNode.remove()">✕</button>';

  Object.assign(toast.style, {
    position: 'fixed',
    bottom: '32px',
    left: '50%',
    transform: 'translateX(-50%) translateY(20px)',
    zIndex: '9999',
    display: 'flex',
    alignItems: 'center',
    gap: '12px',
    padding: '14px 20px',
    background: c.bg,
    border: '1px solid ' + c.border,
    borderRadius: '12px',
    backdropFilter: 'blur(16px)',
    WebkitBackdropFilter: 'blur(16px)',
    color: c.color,
    fontFamily: 'Onest, sans-serif',
    fontSize: '0.9rem',
    fontWeight: '600',
    boxShadow: '0 8px 32px rgba(0,0,0,0.4)',
    opacity: '0',
    transition: 'opacity 0.3s ease, transform 0.3s ease',
    maxWidth: '480px',
    minWidth: '280px'
  });

  var icon = toast.querySelector('.lp-toast-icon');
  Object.assign(icon.style, { fontSize: '1.1rem', flexShrink: '0' });

  var msg = toast.querySelector('.lp-toast-msg');
  Object.assign(msg.style, { flex: '1', lineHeight: '1.4', color: '#f0f0f0' });

  var closeBtn = toast.querySelector('.lp-toast-close');
  Object.assign(closeBtn.style, {
    background: 'none', border: 'none', color: '#888',
    fontSize: '0.85rem', cursor: 'pointer', padding: '0 0 0 4px',
    flexShrink: '0', transition: 'color 0.15s'
  });

  document.body.appendChild(toast);
  requestAnimationFrame(function() {
    requestAnimationFrame(function() {
      toast.style.opacity = '1';
      toast.style.transform = 'translateX(-50%) translateY(0)';
    });
  });

  setTimeout(function() {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(-50%) translateY(10px)';
    setTimeout(function() { if (toast.parentNode) toast.remove(); }, 350);
  }, 4000);
}

window.showToast = showToast;

document.addEventListener('DOMContentLoaded', function () {

  // ================================================================
  // PROGRESS BARS (data-width)
  // ================================================================
  document.querySelectorAll('.progress-bar[data-width]').forEach(function (bar) {
    var w = parseInt(bar.dataset.width, 10) || 0;
    setTimeout(function () { bar.style.width = w + '%'; }, 80);
  });

  // ================================================================
  // TABS — persist active tab in URL ?tab=
  // ================================================================
  var tabBtns  = document.querySelectorAll('.tab-btn');
  var tabPanes = document.querySelectorAll('.tab-pane');

  function activateTab(tabId) {
    tabBtns.forEach(function (b) { b.classList.toggle('active', b.dataset.tab === tabId); });
    tabPanes.forEach(function (p) { p.classList.toggle('active', p.id === tabId); });
  }

  // Read from URL on load
  var urlParams = new URLSearchParams(window.location.search);
  var urlTab    = urlParams.get('tab');
  if (urlTab && document.getElementById(urlTab)) {
    activateTab(urlTab);
  }

  tabBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      activateTab(btn.dataset.tab);
      var url = new URL(window.location.href);
      url.searchParams.set('tab', btn.dataset.tab);
      history.replaceState(null, '', url.toString());
    });
  });

  // ================================================================
  // MODALS
  // ================================================================
  function openModal(id) {
    var overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.add('active');
    setTimeout(function () {
      var first = overlay.querySelector('input:not([type=hidden]):not([readonly]), textarea, select');
      if (first) first.focus();
    }, 80);
  }

  function closeAllModals() {
    document.querySelectorAll('.modal-overlay.active').forEach(function (o) {
      o.classList.remove('active');
    });
  }

  document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      // data-edit-lesson buttons are handled by admin.php inline JS
      if (btn.hasAttribute('data-edit-lesson')) return;
      // data-modal-open="modalEditQuiz" buttons are handled by admin.php inline JS
      if (btn.dataset.modalOpen === 'modalEditQuiz') return;
      openModal(btn.dataset.modalOpen);
    });
  });

  document.querySelectorAll('[data-modal-close]').forEach(function (el) {
    el.addEventListener('click', closeAllModals);
  });

  document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeAllModals();
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAllModals();
  });

  // Expose for inline scripts
  window.openModal      = openModal;
  window.closeAllModals = closeAllModals;

  // ================================================================
  // CUSTOM CONFIRM MODAL
  // ================================================================
  // ================================================================
  // CUSTOM CONFIRM MODAL
  // ================================================================
  (function setupConfirmModal() {
    var overlay = document.createElement('div');
    overlay.id = 'cl-confirm-overlay';
    overlay.innerHTML =
      '<div id="cl-confirm-box">' +
        '<span id="cl-confirm-icon">⚠️</span>' +
        '<div id="cl-confirm-title">Подтверждение</div>' +
        '<div id="cl-confirm-msg"></div>' +
        '<div id="cl-confirm-actions">' +
          '<button class="cl-confirm-btn cl-confirm-btn-cancel" id="cl-confirm-cancel">Отмена</button>' +
          '<button class="cl-confirm-btn cl-confirm-btn-ok" id="cl-confirm-ok">Подтвердить</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    var pendingCallback = null;

    function showConfirm(msg, okLabel, iconText, cb) {
      document.getElementById('cl-confirm-msg').textContent = msg;
      document.getElementById('cl-confirm-ok').textContent  = okLabel || 'Подтвердить';
      document.getElementById('cl-confirm-icon').textContent = iconText || '⚠️';
      overlay.classList.add('active');
      pendingCallback = cb;
      setTimeout(function() { document.getElementById('cl-confirm-cancel').focus(); }, 50);
    }

    function closeConfirm() {
      overlay.classList.remove('active');
      pendingCallback = null;
    }

    document.getElementById('cl-confirm-cancel').addEventListener('click', closeConfirm);
    document.getElementById('cl-confirm-ok').addEventListener('click', function() {
      var cb = pendingCallback;
      closeConfirm();
      if (typeof cb === 'function') cb();
    });
    overlay.addEventListener('click', function(e) { if (e.target === overlay) closeConfirm(); });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && overlay.classList.contains('active')) closeConfirm();
      if (e.key === 'Enter'  && overlay.classList.contains('active')) {
        var cb = pendingCallback; closeConfirm(); if (typeof cb === 'function') cb();
      }
    });

    window.clConfirm = showConfirm;

    // Helper: determine icon/label from message text
    function confirmMeta(msg) {
      var isDanger = /удалить|убрать|открепить|remove|delete/i.test(msg);
      return {
        icon:    isDanger ? '🗑' : '⚠️',
        okLabel: isDanger ? '🗑 Удалить' : 'Подтвердить'
      };
    }

    // Helper: execute the confirmed action for an element
    function execConfirmedAction(el) {
      // data-form-submit: button is type=button but belongs to a form
      if (el.hasAttribute('data-form-submit')) {
        var form = el.closest('form');
        if (form) { form.submit(); return; }
      }
      // Regular submit button inside a form
      if (el.type === 'submit') {
        var form = el.closest('form');
        if (form) {
          // Pass the button itself so its name/value is included in the submission
          if (form.requestSubmit) { form.requestSubmit(el); } else { el.click(); }
          return;
        }
      }
      // Link
      if (el.tagName === 'A' && el.href) {
        window.location.href = el.href;
        return;
      }
      // Fallback
      el.click();
    }

    // Bind all [data-confirm] elements
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
      el.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var msg  = el.dataset.confirm;
        var meta = confirmMeta(msg);
        showConfirm(msg, meta.okLabel, meta.icon, function() {
          execConfirmedAction(el);
        });
      });
    });

    // Safety net: override window.confirm so any remaining native calls show our modal
    // (returns false synchronously to block the action; our modal handles it async)
    window.confirm = function() { return false; };

  })();

  // ================================================================
  // CUSTOM ALERT TOASTS
  // ================================================================
  (function setupAlerts() {
    if (!document.getElementById('cl-alerts-container')) {
      var container = document.createElement('div');
      container.id = 'cl-alerts-container';
      document.body.appendChild(container);
    }

    var typeConfig = {
      success: { icon: '✓', cls: 'toast-success' },
      error:   { icon: '✕', cls: 'toast-error'   },
      info:    { icon: 'ℹ', cls: 'toast-info'    },
      warning: { icon: '⚠', cls: 'toast-warning' }
    };

    function showAlertToast(msg, type) {
      var cfg = typeConfig[type] || typeConfig.info;
      var container = document.getElementById('cl-alerts-container');
      var toast = document.createElement('div');
      toast.className = 'cl-alert-toast ' + cfg.cls;
      toast.innerHTML =
        '<span class="cl-toast-icon">' + cfg.icon + '</span>' +
        '<div class="cl-toast-body"><div class="cl-toast-msg">' + msg + '</div></div>' +
        '<button class="cl-toast-close" title="Закрыть">✕</button>' +
        '<div class="cl-toast-progress"></div>';
      container.appendChild(toast);

      var timer;
      function startTimer(delay) {
        timer = setTimeout(function() { dismissToast(toast); }, delay);
      }
      toast.querySelector('.cl-toast-close').addEventListener('click', function() { dismissToast(toast); });
      toast.addEventListener('mouseenter', function() {
        clearTimeout(timer);
        var bar = toast.querySelector('.cl-toast-progress');
        if (bar) bar.style.animationPlayState = 'paused';
      });
      toast.addEventListener('mouseleave', function() {
        var bar = toast.querySelector('.cl-toast-progress');
        if (bar) bar.style.animationPlayState = 'running';
        startTimer(2000);
      });
      startTimer(4500);
    }

    function dismissToast(toast) {
      if (toast.classList.contains('dismissing')) return;
      toast.classList.add('dismissing');
      setTimeout(function() { if (toast.parentNode) toast.remove(); }, 320);
    }

    window.showAlertToast = showAlertToast;

    // Convert ONLY alerts marked with data-autohide to toasts (not static form errors)
    document.querySelectorAll('[data-autohide]').forEach(function(alertEl) {
      var type = 'info';
      if (alertEl.classList.contains('alert-success')) type = 'success';
      else if (alertEl.classList.contains('alert-error') || alertEl.classList.contains('alert-danger')) type = 'error';
      else if (alertEl.classList.contains('alert-warning')) type = 'warning';
      var msg = alertEl.textContent.trim().replace(/^[✓⚠️✕⚠\s]+/, '').trim();
      if (msg) showAlertToast(msg, type);
      alertEl.remove();
    });
  })();

  // ================================================================
  // ANIMATE-IN on scroll
  // ================================================================
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.style.animationPlayState = 'running';
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.06 });

    document.querySelectorAll('.animate-in').forEach(function (el) {
      el.style.animationPlayState = 'paused';
      io.observe(el);
    });
  }

  // ================================================================
  // LESSON CONTENT NORMALIZER
  // ================================================================
  normalizeLessonContent(document);
  // Повторный вызов после полной загрузки на случай динамического контента
  window.addEventListener('load', function() {
    normalizeLessonContent(document);
  });

});

function normalizeLessonContent(root) {
  root.querySelectorAll('.lesson-content-body').forEach(function(body) {

    // 1. <p><strong>Заголовок</strong></p> → <h3>
    body.querySelectorAll('p').forEach(function(p) {
      var kids = Array.from(p.childNodes).filter(function(n) {
        return !(n.nodeType === 3 && n.textContent.trim() === '');
      });
      var isHeading = (
        (kids.length === 1 && kids[0].nodeType === 1 &&
         (kids[0].tagName === 'STRONG' || kids[0].tagName === 'B')) ||
        p.classList.contains('bold-heading')
      );
      if (!isHeading) return;
      var h3 = document.createElement('h3');
      h3.textContent = p.textContent.trim();
      p.parentNode.replaceChild(h3, p);
    });

    // 2. Инлайн-код в параграфах
    body.querySelectorAll('p').forEach(function(p) {
      if (p.querySelector('code')) return;
      // Только параграфы с кириллицей — это объяснения где могут быть термины
      if (!/[\u0400-\u04ff]/.test(p.textContent)) return;

      var kids = Array.from(p.childNodes).filter(function(n) {
        return !(n.nodeType === 3 && n.textContent.trim() === '');
      });
      var html = p.innerHTML;

      // <strong>/<b> внутри смешанного текста → <code>
      if (kids.length > 1) {
        html = html.replace(/<(?:strong|b)>([^<]+)<\/(?:strong|b)>/gi, function(m, txt) {
          if (/^[\u0400-\u04ff\s]+$/.test(txt.trim())) return m;
          return '<code>' + txt.trim() + '</code>';
        });
      }

      // Универсальный паттерн технических выражений в тексте
      // Порядок важен: сначала длинные паттерны, потом короткие
      var CODE_RE = new RegExp(
        '(?:' +
          // 1. PHP/JS переменные: $var, $arr["key"], $obj[0]["name"]
          '\\$[a-zA-Z_]\\w*(?:\\[[^\\]]*\\])*' +
        '|' +
          // 2. Функции с аргументами: sort(), count($arr), array_push($a, $b), repeat(3, 1fr)
          '[a-zA-Z_][\\w]*\\([^)]{0,80}\\)' +
        '|' +
          // 3. Индексный/ассоциативный доступ: arr[0], obj["key"], items[i]
          '[a-zA-Z_][\\w]*(?:\\[[^\\]]{0,40}\\])+' +
        '|' +
          // 4. Kebab-case (CSS свойства и значения): grid-template-columns, border-radius, z-index
          '(?:[a-z][a-z0-9]*-)+[a-z][a-z0-9]+' +
        '|' +
          // 5. Операторы и символы: =>, ==, ===, !=, !==, >=, <=, ->, ::, ...
          '(?:===|!==|==|!=|>=|<=|=>|->|::|\\.\\.\\.)' +
        '|' +
          // 6. Ключевые слова всех языков
          '\\b(?:' +
            // JS/TS
            'var|let|const|function|return|if|else|switch|case|default|break|continue|' +
            'for|while|do|foreach|in|of|new|delete|typeof|instanceof|void|' +
            'class|extends|super|this|import|export|from|as|async|await|try|catch|finally|throw|' +
            'true|false|null|undefined|NaN|Infinity|' +
            // PHP
            'echo|print|require|include|require_once|include_once|' +
            'array|list|isset|empty|unset|die|exit|' +
            'public|private|protected|static|abstract|interface|trait|namespace|use|' +
            // Python
            'def|lambda|pass|with|yield|global|nonlocal|assert|del|raise|except|elif|' +
            // SQL
            'SELECT|INSERT|UPDATE|DELETE|FROM|WHERE|GROUP|ORDER|BY|HAVING|JOIN|' +
            'LEFT|RIGHT|INNER|OUTER|ON|AS|DISTINCT|LIMIT|OFFSET|INTO|VALUES|SET|' +
            // CSS значения
            'display|flex|grid|block|inline|none|relative|absolute|fixed|sticky|' +
            'auto|inherit|initial|unset|normal|bold|italic|' +
            'center|left|right|top|bottom|middle|' +
            'wrap|nowrap|column|row|reverse|' +
            'hidden|visible|scroll|overflow|' +
            // HTML теги как термины
            'div|span|section|article|header|footer|nav|main|aside|' +
            'input|button|form|label|select|option|textarea|' +
            'href|src|alt|class|id|style|type|name|value|placeholder|' +
            // Git
            'git|commit|push|pull|merge|branch|checkout|clone|init|add|status|log|diff|' +
            // Типы данных
            'int|string|float|bool|boolean|array|object|void|any|number|' +
            // Bash
            'sudo|npm|pip|node|python|php|composer|' +
            // HTTP
            'GET|POST|PUT|PATCH|DELETE|HEAD|OPTIONS|' +
            'JSON|XML|HTML|CSS|API|URL|URI|HTTP|HTTPS|' +
            // Прочее
            'console|document|window|process|module|exports|prototype|constructor' +
          ')\\b' +
        ')',
        'g'
      );
      html = html.replace(CODE_RE, function(match) {
        return '<code>' + match + '</code>';
      });
      // Убираем двойные обёртки
      html = html.replace(/<code><code>/g, '<code>').replace(/<\/code><\/code>/g, '</code>');

      p.innerHTML = html;
    });
    // 3. <li>: оборачиваем ключевое слово/выражение до тире в <code>
    body.querySelectorAll('li').forEach(function(li) {
      if (li.querySelector('code')) return;

      var text = li.textContent;

      // Найдём em-dash или en-dash (не обычный дефис)
      var dashIdx = -1;
      for (var i = 0; i < text.length; i++) {
        var c = text.charCodeAt(i);
        if (c === 8212 || c === 8211) { dashIdx = i; break; }
      }
      if (dashIdx < 1) return;

      var before = text.substring(0, dashIdx).trim();
      if (!before) return;

      // Пропускаем чисто кириллические тексты
      if (/^[Ѐ-ӿ\s\-]+$/.test(before)) return;

      // Ищем "before" в начале innerHTML
      // innerHTML может иметь &nbsp; там где textContent имеет  
      // Просто ищем before напрямую (совпадает если нет &nbsp;)
      // или ищем с заменой   → &nbsp;
      var html = li.innerHTML;
      var searchA = before; // прямой поиск
      var searchB = before.replace(/ /g, '&nbsp;'); // с заменой nbsp

      var foundLen = -1;
      if (html.substring(0, searchA.length) === searchA) {
        foundLen = searchA.length;
      } else if (html.substring(0, searchB.length) === searchB) {
        foundLen = searchB.length;
      } else if (html.indexOf('<strong>') === 0) {
        // <strong>before</strong>...
        var closeTag = html.indexOf('</strong>');
        if (closeTag > 0) {
          var inner = html.substring(8, closeTag); // between <strong> and </strong>
          if (inner.trim() === before) {
            li.innerHTML = '<code>' + inner + '</code>' + html.substring(closeTag + 9);
            return;
          }
        }
      } else if (html.indexOf('<b>') === 0) {
        var closeTag2 = html.indexOf('</b>');
        if (closeTag2 > 0) {
          var inner2 = html.substring(3, closeTag2);
          if (inner2.trim() === before) {
            li.innerHTML = '<code>' + inner2 + '</code>' + html.substring(closeTag2 + 4);
            return;
          }
        }
      }

      if (foundLen > 0) {
        li.innerHTML = '<code>' + html.substring(0, foundLen) + '</code>' + html.substring(foundLen);
      }
    });

  });
}
