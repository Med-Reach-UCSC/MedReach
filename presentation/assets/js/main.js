document.addEventListener('DOMContentLoaded', function () {
  var nav = document.querySelector('.mr-nav');
  var toggle = document.querySelector('.mr-nav__toggle');
  if (!nav || !toggle) return;

  toggle.addEventListener('click', function () {
    var isOpen = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });

  nav.querySelectorAll('.mr-nav__menu a, .mr-nav__menu button').forEach(function (link) {
    link.addEventListener('click', function () {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var sidebar = document.querySelector('.mr-sidebar');
  var toggle = document.querySelector('.mr-sidebar__toggle');
  var backdrop = document.querySelector('.mr-sidebar-backdrop');
  if (!sidebar || !toggle) return;

  function closeSidebar() {
    sidebar.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    if (backdrop) backdrop.classList.remove('is-open');
  }

  toggle.addEventListener('click', function () {
    var isOpen = sidebar.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    if (backdrop) backdrop.classList.toggle('is-open', isOpen);
  });

  sidebar.querySelectorAll('.mr-sidebar__menu a').forEach(function (link) {
    link.addEventListener('click', closeSidebar);
  });

  if (backdrop) backdrop.addEventListener('click', closeSidebar);
});

document.addEventListener('DOMContentLoaded', function () {
  var sidebar = document.querySelector('.mr-sidebar');
  var collapseBtn = document.querySelector('.mr-sidebar__collapse');
  if (!sidebar || !collapseBtn) return;

  var STORAGE_KEY = 'mr-sidebar-compact';

  function setCompact(isCompact) {
    sidebar.classList.toggle('is-compact', isCompact);
    collapseBtn.setAttribute('aria-pressed', isCompact ? 'true' : 'false');
  }

  setCompact(localStorage.getItem(STORAGE_KEY) === 'true');

  collapseBtn.addEventListener('click', function () {
    var isCompact = !sidebar.classList.contains('is-compact');
    setCompact(isCompact);
    localStorage.setItem(STORAGE_KEY, isCompact);
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var tabs = document.querySelector('.mr-auth-tabs');
  if (!tabs) return;

  var roleInput = document.querySelector('.mr-auth-form input[name="role"]');

  tabs.querySelectorAll('.mr-auth-tabs__btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      tabs.querySelectorAll('.mr-auth-tabs__btn').forEach(function (other) {
        other.classList.remove('is-active');
        other.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-selected', 'true');
      if (roleInput) roleInput.value = btn.dataset.role;
      mrShowRoleFields(document, btn.dataset.role);
    });
  });
});

function mrShowRoleFields(scope, role) {
  scope.querySelectorAll('[data-role-fields]').forEach(function (set) {
    var off = set.dataset.roleFields.split(' ').indexOf(role) === -1;
    set.hidden = off;
    if (set.tagName === 'FIELDSET') set.disabled = off;
  });
}

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('select[data-role-select]').forEach(function (select) {
    select.addEventListener('change', function () { mrShowRoleFields(select.form, select.value); });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var steps = document.querySelectorAll('.mr-signup-step');
  if (!steps.length) return;

  var form = steps[0].closest('form');
  var current = 0;

  function show(index) {
    current = index;
    steps.forEach(function (step, i) { step.hidden = i !== index; });
  }

  function next() {
    var fields = steps[current].querySelectorAll('input, select');
    for (var i = 0; i < fields.length; i++) {
      if (fields[i].willValidate && !fields[i].checkValidity()) {
        fields[i].reportValidity();
        return;
      }
    }
    show(current + 1);
    var first = steps[current].querySelector('input:enabled, select:enabled');
    if (first) first.focus();
  }

  form.querySelectorAll('[data-step-next]').forEach(function (btn) {
    btn.addEventListener('click', next);
  });
  form.querySelectorAll('[data-step-back]').forEach(function (btn) {
    btn.addEventListener('click', function () { show(current - 1); });
  });

  form.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.tagName === 'INPUT' && current < steps.length - 1) {
      e.preventDefault();
      next();
    }
  });

  show(0);
});

document.addEventListener('DOMContentLoaded', function () {
  var choices = document.querySelectorAll('[data-pay-choice]');
  function sync() {
    var picked = document.querySelector('[data-pay-choice]:checked');
    if (!picked) return;
    document.querySelectorAll('[data-pay-panel]').forEach(function (panel) {
      panel.hidden = panel.dataset.payPanel !== picked.value;
    });
    document.querySelectorAll('[data-pay-label]').forEach(function (el) { el.textContent = picked.dataset.payChoice; });
  }
  choices.forEach(function (c) { c.addEventListener('change', sync); });
  sync();
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-requires]').forEach(function (btn) {
    var box = btn.form && btn.form.elements[btn.dataset.requires];
    if (!box) return;
    var sync = function () { btn.disabled = !box.checked; };
    box.addEventListener('change', sync);
    sync();
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var filters = document.querySelector('.mr-resp-filters');
  var grid = document.querySelector('.mr-resp-grid');
  if (!filters || !grid) return;

  var cards = grid.querySelectorAll('[data-status]');
  var empty = grid.querySelector('.mr-resp-grid__empty');

  filters.querySelectorAll('.mr-resp-filters__btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var turningOn = !btn.classList.contains('is-active');

      filters.querySelectorAll('.mr-resp-filters__btn').forEach(function (other) {
        other.classList.remove('is-active');
      });

      var activeFilter = turningOn ? btn.dataset.filter : null;
      if (turningOn) btn.classList.add('is-active');

      var visibleCount = 0;
      cards.forEach(function (card) {
        var match = !activeFilter || card.dataset.status === activeFilter;
        card.hidden = !match;
        if (match) visibleCount++;
      });
      if (empty) empty.hidden = visibleCount !== 0;
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var list = document.querySelector('.mr-pharm-list');
  if (!list) return;

  var cards = list.querySelectorAll('.mr-pharm-card');
  var search = document.querySelector('.mr-pharm-search input');
  var filters = document.querySelector('.mr-pharm-filters');

  var info = document.querySelector('.mr-pharm-info');
  var detailName = document.querySelector('.mr-pharm-detail__name');
  var detailAddr = document.querySelector('.mr-pharm-detail__addr');
  var detailWait = document.querySelector('.mr-pharm-detail__wait');
  var detail = document.querySelector('.mr-pharm-detail');
  var infoClose = document.querySelector('.mr-pharm-info__close');
  var backdrop = document.querySelector('.mr-pharm-backdrop');
  var isMobile = window.matchMedia('(max-width: 992px)');

  function closeDetailModal() {
    if (info) info.classList.remove('is-open');
    if (backdrop) backdrop.classList.remove('is-open');
  }

  function selectCard(card) {
    cards.forEach(function (c) { c.classList.remove('is-selected'); });

    card.classList.add('is-selected');

    if (detailName) detailName.textContent = card.dataset.name;
    if (detailAddr) detailAddr.lastChild.textContent = ' ' + card.dataset.addr;
    if (detailWait) detailWait.textContent = card.dataset.wait;
    if (detail) detail.dataset.status = card.dataset.status;

    if (isMobile.matches && info && backdrop) {
      info.classList.add('is-open');
      backdrop.classList.add('is-open');
    }
  }

  cards.forEach(function (card) {
    card.addEventListener('click', function () { selectCard(card); });
  });

  if (infoClose) infoClose.addEventListener('click', closeDetailModal);
  if (backdrop) backdrop.addEventListener('click', closeDetailModal);

  if (search) {
    search.addEventListener('input', function () {
      var term = search.value.trim().toLowerCase();
      cards.forEach(function (card) {
        var match = (card.dataset.name + ' ' + card.dataset.addr).toLowerCase().indexOf(term) !== -1;
        card.hidden = !match;
      });
    });
  }

  if (filters) {
    filters.querySelectorAll('.mr-pharm-filters__btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var turningOn = !btn.classList.contains('is-active');

        filters.querySelectorAll('.mr-pharm-filters__btn').forEach(function (other) {
          other.classList.remove('is-active');
        });

        var activeFilter = turningOn ? btn.dataset.filter : null;
        if (turningOn) btn.classList.add('is-active');

        cards.forEach(function (card) {
          card.hidden = !!activeFilter && card.dataset.status !== activeFilter;
        });
      });
    });
  }
});

document.addEventListener('DOMContentLoaded', function () {
  var group = document.querySelector('[data-fulfillment]');
  if (!group) return;

  var methods = group.querySelectorAll('.mr-confirm-method');
  var subtotal = 3830;
  var feeValue = document.querySelector('[data-fee-value]');
  var totalValue = document.querySelector('[data-total-value]');

  function formatLkr(amount) {
    return 'LKR ' + amount.toLocaleString('en-US', { minimumFractionDigits: 2 });
  }

  function selectMethod(method) {
    methods.forEach(function (m) {
      m.classList.remove('is-selected');
      m.setAttribute('aria-pressed', 'false');
    });
    method.classList.add('is-selected');
    method.setAttribute('aria-pressed', 'true');

    var fee = Number(method.dataset.fee);
    if (feeValue) feeValue.textContent = fee === 0 ? 'Free' : formatLkr(fee);
    if (totalValue) totalValue.textContent = formatLkr(subtotal + fee);
  }

  methods.forEach(function (method) {
    method.addEventListener('click', function () { selectMethod(method); });
    method.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        selectMethod(method);
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var list = document.querySelector('.mr-history-list');
  if (!list) return;

  var cards = list.querySelectorAll('.mr-history-card');
  var listEmpty = list.querySelector('.mr-history-list__empty');
  var sidebarEmpty = document.querySelector('.mr-history-empty');
  var search = document.querySelector('.mr-history-toolbar .mr-pharm-search input');
  var filters = document.querySelector('.mr-history-filters');
  var activeFilter = null;

  function applyFilters() {
    var term = search ? search.value.trim().toLowerCase() : '';
    var visibleCount = 0;

    cards.forEach(function (card) {
      var matchesStatus = !activeFilter || card.dataset.status === activeFilter;
      var matchesSearch = !term || card.dataset.name.toLowerCase().indexOf(term) !== -1;
      var match = matchesStatus && matchesSearch;
      card.hidden = !match;
      if (match) visibleCount++;
    });

    if (listEmpty) listEmpty.hidden = visibleCount !== 0;
    if (sidebarEmpty) sidebarEmpty.hidden = visibleCount !== 0;
  }

  cards.forEach(function (card) {
    var toggle = card.querySelector('.mr-history-card__toggle');
    if (toggle) {
      toggle.addEventListener('click', function () {
        card.classList.toggle('is-open');
      });
    }

    card.querySelectorAll('.mr-star-rating__btn').forEach(function (star, index) {
      star.addEventListener('click', function () {
        var rating = index + 1;
        card.querySelectorAll('.mr-star-rating__btn').forEach(function (btn, i) {
          btn.classList.toggle('is-on', i < rating);
        });
        card.querySelector('.mr-star-rating').dataset.rating = rating;
      });
    });

    var submit = card.querySelector('.mr-history-card__submit');
    if (submit) {
      submit.addEventListener('click', function () {
        var stars = card.querySelector('.mr-star-rating');
        if (stars.dataset.rating === '0') {
          mrToast('Pick a star rating first.');
          return;
        }
        card.querySelectorAll('.mr-star-rating__btn, .mr-history-card__rate textarea').forEach(function (el) {
          el.disabled = true;
        });
        submit.disabled = true;
        submit.textContent = 'Rated';
        mrToast('Thanks — your rating was saved.');
      });
    }
  });

  if (search) search.addEventListener('input', applyFilters);

  if (filters) {
    filters.querySelectorAll('.mr-history-filters__btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var turningOn = !btn.classList.contains('is-active');

        filters.querySelectorAll('.mr-history-filters__btn').forEach(function (other) {
          other.classList.remove('is-active');
        });

        activeFilter = turningOn ? btn.dataset.filter : null;
        if (turningOn) btn.classList.add('is-active');

        applyFilters();
      });
    });
  }
});

document.addEventListener('DOMContentLoaded', function () {
  var markAll = document.getElementById('mr-notif-mark-all');
  var list = document.querySelector('.mr-notif-list');
  if (!markAll || !list) return;

  markAll.addEventListener('click', function () {
    list.querySelectorAll('.mr-notif-item.is-unread').forEach(function (item) {
      item.classList.remove('is-unread');
      var dot = item.querySelector('.mr-notif-item__dot');
      if (dot) dot.remove();
    });

    var sidebarDots = document.querySelectorAll('.mr-notif-btn__dot');
    sidebarDots.forEach(function (dot) { dot.remove(); });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.mr-pref-toggle');
  if (!toggle) return;

  toggle.querySelectorAll('[data-pref-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      toggle.querySelectorAll('[data-pref-toggle]').forEach(function (other) {
        other.classList.remove('is-active');
      });
      btn.classList.add('is-active');
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var openers = document.querySelectorAll('[data-modal-open]');
  if (!openers.length) return;

  openers.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      var modal = document.getElementById(btn.dataset.modalOpen);
      if (!modal) return;
      e.preventDefault();
      modal.querySelectorAll('[data-subject-slot]').forEach(function (slot) {
        slot.textContent = btn.dataset.subject || slot.dataset.subjectSlot;
      });
      var form = modal.querySelector('form');
      if (form && btn.dataset.fill) {
        var values = JSON.parse(btn.dataset.fill);
        Object.keys(values).forEach(function (name) {
          if (form.elements[name]) form.elements[name].value = values[name];
        });
      }
      modal.querySelectorAll('.mr-auth-notice').forEach(function (notice) { notice.remove(); });
      if (form) mrClearFieldErrors(form);
      modal.classList.add('is-open');
    });
  });

  document.querySelectorAll('.mr-modal').forEach(function (modal) {
    modal.querySelectorAll('[data-modal-close]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        modal.classList.remove('is-open');
      });
    });

    var form = modal.querySelector('form');
    if (form && form.dataset.toast) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        modal.classList.remove('is-open');
        if (form.dataset.toast) mrToast(form.dataset.toast);
        form.reset();
      });
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('.mr-modal.is-open').forEach(function (modal) {
      modal.classList.remove('is-open');
    });
  });
});

function mrToast(message, isError) {
  var toast = document.querySelector('.mr-toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.className = 'mr-toast';
    toast.setAttribute('role', 'status');
    document.body.appendChild(toast);
  }
  toast.textContent = message;
  toast.classList.toggle('mr-toast--error', !!isError);
  toast.classList.add('is-visible');
  clearTimeout(toast.hideTimer);
  toast.hideTimer = setTimeout(function () {
    toast.classList.remove('is-visible');
  }, 2800);
}

function mrError(title, text) {
  var modal = document.getElementById('mr-error-modal');
  modal.querySelector('[data-error-title]').textContent = title || 'Something went wrong';
  modal.querySelector('[data-error-text]').textContent = text;
  modal.classList.add('is-open');
}

function mrFileError(input, file) {
  var ext = '.' + file.name.split('.').pop().toLowerCase();
  var allowed = input.accept.split(',').some(function (type) {
    type = type.trim().toLowerCase();
    if (type.charAt(0) === '.') return type === ext || (type === '.jpg' && ext === '.jpeg');
    if (type.slice(-2) === '/*') return file.type.indexOf(type.slice(0, -1)) === 0;
    return type === file.type;
  });
  var maxMb = Number(input.dataset.maxMb || 5);
  if (input.accept && !allowed) return file.name + " isn't a supported file type. Use " + input.accept.replace(/image\//g, '').replace(/,/g, ', ') + '.';
  if (file.size > maxMb * 1024 * 1024) return file.name + ' is larger than ' + maxMb + ' MB. Choose a smaller file.';
  return null;
}

window.addEventListener('offline', function () { mrToast("You're offline — changes won't be saved until you reconnect.", true); });
window.addEventListener('online', function () { mrToast('Back online.'); });

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-error]').forEach(function (el) {
    el.addEventListener('click', function () {
      mrError(el.dataset.errorTitle, el.dataset.error);
    });
  });

  document.querySelectorAll('[data-toast]:not(form)').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (el.tagName === 'A' && el.getAttribute('href') === '#') e.preventDefault();
      mrToast(el.dataset.toast);
    });
  });

  document.querySelectorAll('form[data-toast]').forEach(function (form) {
    if (form.closest('.mr-modal')) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      mrToast(form.dataset.toast);
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var buttons = document.querySelectorAll('.mr-table-menu-btn');
  if (!buttons.length) return;

  function closeAll() {
    document.querySelectorAll('.mr-row-menu').forEach(function (menu) { menu.hidden = true; });
    buttons.forEach(function (btn) { btn.setAttribute('aria-expanded', 'false'); });
  }

  buttons.forEach(function (btn) {
    var menu = btn.nextElementSibling;
    if (!menu || !menu.classList.contains('mr-row-menu')) return;
    btn.setAttribute('aria-haspopup', 'true');
    btn.setAttribute('aria-expanded', 'false');

    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var wasOpen = !menu.hidden;
      closeAll();
      if (!wasOpen) {
        var rect = btn.getBoundingClientRect();
        menu.hidden = false;
        var top = rect.bottom + 4;
        if (top + menu.offsetHeight > window.innerHeight - 8) top = Math.max(8, rect.top - menu.offsetHeight - 4);
        var left = Math.min(rect.right, window.innerWidth - 8) - menu.offsetWidth;
        left = Math.max(8, left);
        menu.style.top = top + 'px';
        menu.style.left = left + 'px';
        var placed = menu.getBoundingClientRect();
        menu.style.top = top - (placed.top - top) + 'px';
        menu.style.left = left - (placed.left - left) + 'px';
        btn.setAttribute('aria-expanded', 'true');
      }
    });

    menu.addEventListener('click', closeAll);
  });

  document.addEventListener('click', closeAll);
  window.addEventListener('scroll', closeAll, true);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAll();
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-decision]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var scope = btn.closest('[data-decision-scope]');
      if (!scope) return;
      var accepted = btn.dataset.decision === 'accept';
      var badge = scope.querySelector('[data-decision-badge]');

      if (badge) {
        badge.className = 'mr-badge mr-badge--case-normal ' + (accepted ? 'mr-badge--success' : 'mr-badge--danger');
        badge.textContent = btn.dataset.decisionLabel || (accepted ? 'Accepted' : 'Declined');
      }
      scope.querySelectorAll('[data-decision]').forEach(function (other) {
        other.disabled = true;
      });
      if (btn.dataset.decisionToast) mrToast(btn.dataset.decisionToast);
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-duty-toggle] input').forEach(function (input) {
    var label = input.closest('[data-duty-toggle]');
    input.addEventListener('change', function () {
      mrToast(input.checked ? label.dataset.onText : label.dataset.offText);
    });
  });

  document.querySelectorAll('.mr-switch:not([data-duty-toggle]) input').forEach(function (input) {
    if (input.form) return;
    input.addEventListener('change', function () { mrToast('Preference saved.'); });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-file-trigger]').forEach(function (btn) {
    var input = document.getElementById(btn.dataset.fileTrigger);
    if (!input) return;
    btn.addEventListener('click', function () {
      if ('capture' in btn.dataset) input.setAttribute('capture', 'environment');
      else input.removeAttribute('capture');
      input.click();
    });
    var zone = btn.closest('.mr-dropzone');
    if (zone && !zone.dataset.dropReady) {
      zone.dataset.dropReady = 'true';
      zone.addEventListener('dragover', function (e) { e.preventDefault(); });
      zone.addEventListener('drop', function (e) {
        e.preventDefault();
        if (!e.dataTransfer.files.length) return;
        var dt = new DataTransfer();
        dt.items.add(e.dataTransfer.files[0]);
        input.files = dt.files;
        input.dispatchEvent(new Event('change'));
      });
    }
    input.addEventListener('change', function () {
      var output = document.querySelector('[data-file-name]');
      var error = input.files.length && mrFileError(input, input.files[0]);
      var notice = document.querySelector('.mr-dropzone + .mr-auth-notice');
      if (notice) notice.remove();
      if (output) output.hidden = true;
      if (error) {
        input.value = '';
        mrError('File not attached', error);
        return;
      }
      if (output && input.files.length) {
        output.textContent = 'Attached: ' + input.files[0].name;
        output.hidden = false;
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-avatar-upload]').forEach(function (box) {
    var input = box.querySelector('input[type="file"]');
    var photo = box.querySelector('[data-avatar-photo]');
    var initials = box.querySelector('[data-avatar-initials]');
    var remove = box.querySelector('[data-avatar-remove]');

    function show(src) {
      if (photo.src) URL.revokeObjectURL(photo.src);
      photo.hidden = remove.hidden = !src;
      initials.hidden = !!src;
      if (src) photo.src = src; else photo.removeAttribute('src');
    }

    box.querySelector('.mr-avatar-upload__btn').addEventListener('click', function () { input.click(); });
    input.addEventListener('change', function () {
      if (!input.files.length) return;
      var error = mrFileError(input, input.files[0]);
      if (error) {
        mrError('Photo not updated', error);
      } else {
        show(URL.createObjectURL(input.files[0]));
        mrToast('Profile photo updated.');
      }
      input.value = '';
    });
    remove.addEventListener('click', function () {
      show(null);
      mrToast('Profile photo removed.');
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var list = document.querySelector('[data-request-list]');
  if (!list) return;

  var count = document.querySelector('[data-request-count]');
  var empty = document.querySelector('[data-request-empty]');

  function updateCount() {
    var remaining = list.querySelectorAll('.mr-request-card').length;
    if (count) count.textContent = remaining + ' new';
    if (empty) empty.hidden = remaining !== 0;
  }

  list.querySelectorAll('[data-request-action]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var card = btn.closest('.mr-request-card');
      if (card) card.remove();
      updateCount();
    });
  });
});

function mrColor(name) {
  return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
}

function mrChartDefaults() {
  Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
  Chart.defaults.font.size = 12;
  Chart.defaults.color = mrColor('--mr-color-text-muted');
  var tip = Chart.defaults.plugins.tooltip;
  tip.backgroundColor = '#141A2E';
  tip.titleColor = '#FFFFFF';
  tip.bodyColor = '#E8EBF7';
  tip.padding = 10;
  tip.cornerRadius = 10;
  tip.displayColors = false;
  tip.titleFont = { weight: '600' };
}

function mrMoney(prefix) {
  return function (v) { return prefix ? prefix + Number(v).toLocaleString() : Number(v).toLocaleString(); };
}

// Bars: soft tint for every bar, full brand colour on the peak so the eye lands on it.
function mrBar(canvas, labels, data, maxBarThickness, prefix) {
  var peak = data.indexOf(Math.max.apply(null, data));
  return new Chart(canvas, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        data: data,
        backgroundColor: function (ctx) { return ctx.dataIndex === peak ? mrColor('--mr-color-primary') : mrColor('--mr-chart-soft'); },
        hoverBackgroundColor: mrColor('--mr-color-primary'),
        borderRadius: { topLeft: 8, topRight: 8 },
        borderSkipped: 'start',
        maxBarThickness: maxBarThickness
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: function (c) { return mrMoney(prefix)(c.parsed.y); } } }
      },
      scales: {
        x: { grid: { display: false }, border: { display: false } },
        y: {
          beginAtZero: true, suggestedMax: 4, border: { display: false },
          grid: { color: function () { return mrColor('--mr-color-border'); }, drawTicks: false },
          ticks: { padding: 8, precision: 0, maxTicksLimit: 5, callback: prefix ? function (v) { return v >= 1000 ? (v / 1000) + 'k' : v; } : undefined }
        }
      }
    }
  });
}

// Change over time: one smooth line with a fading area and a dot on the latest value.
function mrLine(canvas, labels, data, prefix) {
  return new Chart(canvas, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        data: data,
        borderColor: function () { return mrColor('--mr-color-primary'); },
        borderWidth: 2,
        tension: 0.35,
        fill: 'start',
        backgroundColor: function (ctx) {
          var area = ctx.chart.chartArea;
          if (!area) return 'transparent';
          var g = ctx.chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
          g.addColorStop(0, mrColor('--mr-chart-fill'));
          g.addColorStop(1, 'rgba(0,0,0,0)');
          return g;
        },
        pointRadius: function (ctx) { return ctx.dataIndex === data.length - 1 ? 5 : 0; },
        pointHoverRadius: 6,
        pointBackgroundColor: function () { return mrColor('--mr-color-primary'); },
        pointBorderColor: function () { return mrColor('--mr-surface'); },
        pointBorderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: function (c) { return mrMoney(prefix)(c.parsed.y); } } }
      },
      scales: {
        x: { grid: { display: false }, border: { display: false } },
        y: {
          beginAtZero: true, border: { display: false },
          grid: { color: function () { return mrColor('--mr-color-border'); }, drawTicks: false },
          ticks: { padding: 8, maxTicksLimit: 5, callback: function (v) { return v >= 1000 ? (v / 1000) + 'k' : v; } }
        }
      }
    }
  });
}

function mrDoughnut(canvas, data, colors, labels) {
  return new Chart(canvas, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{ data: data, backgroundColor: colors, borderWidth: 0, borderRadius: 8, spacing: data.length > 2 ? 3 : 0 }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '76%',
      plugins: { legend: { display: false }, tooltip: { enabled: !!labels && data.length > 2 } }
    }
  });
}

document.addEventListener('DOMContentLoaded', function () {
  if (typeof Chart === 'undefined') return;
  mrChartDefaults();

  var primary = mrColor('--mr-color-primary');
  var track = mrColor('--mr-color-muted-strong');
  var charts = {
    'mr-earnings-chart': function (canvas) {
      mrBar(canvas, ['8a', '10a', '12p', '2p', '4p', '6p'], [1200, 2600, 4800, 9400, 6100, 2400], 36, 'LKR ');
    },
    'mr-network-chart': function (canvas) {
      mrBar(canvas, canvas.dataset.labels.split('|'), canvas.dataset.values.split(',').map(Number), 40);
    },
    'mr-earnings-trend-chart': function (canvas) {
      mrLine(canvas, ['Week 1', 'Week 2', 'Week 3', 'Week 4'], canvas.dataset.values.split(',').map(Number), 'LKR ');
    },
    'mr-spend-chart': function (canvas) {
      mrDoughnut(canvas, [3650, 1200], [primary, track], ['Completed', 'Pending']);
    },
    'mr-earnings-target-chart': function (canvas) {
      var percent = Number(canvas.dataset.percent);
      mrDoughnut(canvas, [percent, 100 - percent], [primary, track], ['Earned', 'Remaining']);
    },
    'mr-role-chart': function (canvas) {
      mrDoughnut(canvas, canvas.dataset.values.split(',').map(Number), [primary, mrColor('--mr-color-cyan'), mrColor('--mr-color-violet'), mrColor('--mr-color-accent')], ['Patients', 'Pharmacists', 'Delivery', 'System admins']);
    },
  };

  var palette = [primary, mrColor('--mr-color-cyan'), mrColor('--mr-color-violet'), mrColor('--mr-color-accent')];
  document.querySelectorAll('canvas[data-chart]').forEach(function (canvas) {
    var labels = canvas.dataset.labels.split('|');
    var values = canvas.dataset.values.split(',').map(Number);
    charts[canvas.id] = canvas.dataset.chart === 'doughnut'
      ? function () { mrDoughnut(canvas, values, canvas.dataset.colors ? canvas.dataset.colors.split(',').map(mrColor) : palette.slice(0, values.length), labels); }
      : function () { mrBar(canvas, labels, values, 40, canvas.dataset.prefix || ''); };
  });

  Object.keys(charts).forEach(function (id) {
    var canvas = document.getElementById(id);
    if (!canvas) return;
    if (canvas.closest('.mr-spend-ring') === null) {
      var frame = document.createElement('div');
      frame.className = 'mr-chart';
      canvas.parentNode.insertBefore(frame, canvas);
      frame.appendChild(canvas);
    }
    charts[id](canvas);
  });
});

function mrRosterTable(name, filterKey) {
  var table = document.getElementById('mr-' + name + '-table');
  if (!table) return;

  var tbody = table.querySelector('tbody');
  var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
  var search = document.getElementById('mr-' + name + '-search');
  var filter = document.getElementById('mr-' + name + '-' + filterKey + '-filter');
  var empty = document.querySelector('.mr-roster-empty');
  var count = document.getElementById('mr-' + name + '-count');

  function applyFilters() {
    var term = search ? search.value.trim().toLowerCase() : '';
    var value = filter ? filter.value : '';
    var visible = 0;

    rows.forEach(function (row) {
      var matchesSearch = !term || (row.dataset.name + ' ' + (row.dataset.location || '')).indexOf(term) !== -1;
      var matchesFilter = !value || row.dataset[filterKey] === value;
      var match = matchesSearch && matchesFilter;
      row.hidden = !match;
      if (match) visible++;
    });

    if (empty) empty.hidden = visible !== 0;
    if (count) count.textContent = 'Showing ' + (visible ? '1-' + visible : '0') + ' of ' + rows.length;
  }

  if (search) search.addEventListener('input', applyFilters);
  if (filter) filter.addEventListener('change', applyFilters);

  table.querySelectorAll('th[data-sort]').forEach(function (th) {
    th.addEventListener('click', function () {
      var key = th.dataset.sort;
      var ascending = th.getAttribute('aria-sort') !== 'ascending';

      table.querySelectorAll('th[data-sort]').forEach(function (other) {
        other.removeAttribute('aria-sort');
      });
      th.setAttribute('aria-sort', ascending ? 'ascending' : 'descending');

      rows.sort(function (a, b) {
        var valA = key === 'age' ? parseInt(a.dataset.age, 10) : a.dataset[key];
        var valB = key === 'age' ? parseInt(b.dataset.age, 10) : b.dataset[key];
        if (valA < valB) return ascending ? -1 : 1;
        if (valA > valB) return ascending ? 1 : -1;
        return 0;
      });

      rows.forEach(function (row) { tbody.appendChild(row); });
    });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  mrRosterTable('patient', 'status');
  mrRosterTable('pharmacy', 'status');
  mrRosterTable('user', 'role');
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.mr-stepper').forEach(function (stepper) {
    var valueEl = stepper.querySelector('.mr-stepper__value');
    if (!valueEl) return;
    var step = parseFloat(stepper.dataset.step || '1');
    var decimals = (stepper.dataset.step || '1').split('.')[1]?.length || 0;

    stepper.querySelectorAll('[data-stepper-action]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var current = parseFloat(valueEl.textContent);
        var next = btn.dataset.stepperAction === 'inc' ? current + step : current - step;
        valueEl.textContent = next.toFixed(decimals);
      });
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  function wireRoutingGauge(canvasId, sliderId, max, colorToken, suffix) {
    var canvas = document.getElementById(canvasId);
    var slider = document.getElementById(sliderId);
    if (!canvas || !slider || typeof Chart === 'undefined') return;

    var value = parseFloat(slider.value);
    var chart = mrDoughnut(canvas, [value, max - value], [mrColor(colorToken), mrColor('--mr-color-muted-strong')]);

    var label = canvas.closest('.mr-spend-ring').querySelector('.mr-spend-ring__inner strong');

    slider.addEventListener('input', function () {
      value = parseFloat(slider.value);
      chart.data.datasets[0].data = [value, max - value];
      chart.update();
      if (label) label.textContent = value + suffix;
    });
  }

  wireRoutingGauge('mr-radius-gauge-chart', 'mr-radius-slider', 100, '--mr-color-primary', ' km');
  wireRoutingGauge('mr-timeout-gauge-chart', 'mr-timeout-slider', 180, '--mr-color-accent', 's');
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-row-filter]').forEach(function (select) {
    var table = document.getElementById(select.dataset.rowFilter);
    if (!table) return;
    select.addEventListener('change', function () {
      table.querySelectorAll('tbody tr').forEach(function (row) {
        row.hidden = !!select.value && row.dataset.filterValue !== select.value;
      });
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-once]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.textContent = btn.dataset.once;
      btn.disabled = true;
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var list = document.querySelector('[data-stage-list]');
  if (!list) return;

  var tabs = document.querySelectorAll('[data-stage-tab]');
  var title = document.querySelector('[data-stage-title]');
  var count = document.querySelector('[data-stage-count]');
  var empty = list.querySelector('[data-stage-empty]');
  var current = 'preparing';

  function show(stage) {
    current = stage;
    var visible = 0;
    list.querySelectorAll('[data-stage]').forEach(function (order) {
      order.hidden = order.dataset.stage !== stage;
      if (!order.hidden) visible++;
    });
    tabs.forEach(function (tab) {
      var active = tab.dataset.stageTab === stage;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', active ? 'true' : 'false');
      if (active && title) title.textContent = tab.textContent;
    });
    if (count) count.textContent = visible + (visible === 1 ? ' order' : ' orders');
    if (empty) empty.hidden = visible !== 0;
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () { show(tab.dataset.stageTab); });
  });

  list.querySelectorAll('[data-stage-move]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.closest('[data-stage]').dataset.stage = btn.dataset.stageMove;
      btn.disabled = true;
      show(current);
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var search = document.getElementById('mr-settings-search');
  if (!search) return;
  var cards = document.querySelectorAll('#mr-settings-form > section');

  search.addEventListener('input', function () {
    var term = search.value.trim().toLowerCase();
    cards.forEach(function (card) {
      card.hidden = term !== '' && card.textContent.toLowerCase().indexOf(term) === -1;
    });
  });
});

var MR_PATTERNS = {
  email: '[A-Za-z0-9._%+\\-]+@[A-Za-z0-9\\-]+(\\.[A-Za-z0-9\\-]+)*\\.[A-Za-z]{2,}',
  tel: '(\\+94 ?|0)[1-9][0-9]( ?[0-9]){7}'
};

function mrFieldMessage(el) {
  var v = el.validity;
  if (v.valueMissing) {
    if (el.type === 'checkbox') return 'Tick this box to continue.';
    return el.tagName === 'SELECT' ? 'Choose an option.' : 'This field is required.';
  }
  if (v.customError) return el.validationMessage;
  if (el.type === 'email') return 'Enter a valid email address, e.g. nimal@example.com.';
  if (el.type === 'tel') return 'Enter a valid phone number, e.g. 071 234 5678.';
  if (v.patternMismatch && el.title) return el.title;
  if (v.tooShort) return 'Use at least ' + el.minLength + ' characters.';
  if (v.rangeOverflow || v.rangeUnderflow) return 'Enter a date or number within the allowed range.';
  return el.validationMessage;
}

function mrClearFieldError(el) {
  el.removeAttribute('aria-invalid');
  var error = el.errorNode;
  if (error) error.remove();
  el.errorNode = null;
}

function mrClearFieldErrors(form) {
  Array.prototype.forEach.call(form.elements, mrClearFieldError);
}

document.addEventListener('invalid', function (e) {
  var el = e.target;
  e.preventDefault();
  mrClearFieldError(el);
  var error = document.createElement('p');
  error.className = 'mr-field__error';
  error.id = (el.id || el.name || 'field') + '-error';
  error.textContent = mrFieldMessage(el);
  var field = el.closest('.mr-field');
  if (field) field.appendChild(error);
  else (el.closest('label') || el).insertAdjacentElement('afterend', error);
  el.errorNode = error;
  el.setAttribute('aria-invalid', 'true');
  el.setAttribute('aria-describedby', error.id);
  var active = document.activeElement;
  if (!mrBlurCheck && (!active || !active.matches(':invalid'))) el.focus();
}, true);

var mrBlurCheck = false;

// Check a field when the user leaves it, but only once they've typed something.
document.addEventListener('focusout', function (e) {
  var el = e.target;
  if (!el.form || !el.willValidate || el.type === 'checkbox' || !el.value) return;
  mrBlurCheck = true;
  el.checkValidity();
  mrBlurCheck = false;
});

['input', 'change'].forEach(function (type) {
  document.addEventListener(type, function (e) {
    var el = e.target;
    if (!el.form) return;
    el.form.querySelectorAll('[data-match]').forEach(function (confirm) {
      confirm.setCustomValidity(confirm.value === el.form.elements[confirm.dataset.match].value ? '' : 'Passwords do not match.');
      if (confirm.errorNode && confirm.checkValidity()) mrClearFieldError(confirm);
    });
    if (el.errorNode && el.checkValidity()) mrClearFieldError(el);
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('input[type="email"]:not([pattern])').forEach(function (el) { el.pattern = MR_PATTERNS.email; });
  document.querySelectorAll('input[type="tel"]:not([pattern])').forEach(function (el) { el.pattern = MR_PATTERNS.tel; });

  document.querySelectorAll('[data-flash-toast]').forEach(function (el) {
    mrToast(el.dataset.flashToast, el.dataset.flashError === 'true');
  });
});

document.addEventListener('click', function (e) {
  var el = e.target.closest('[data-confirm]');
  if (!el || el.confirmed) return;
  e.preventDefault();
  e.stopImmediatePropagation();
  var modal = document.getElementById('mr-confirm-modal');
  modal.querySelector('[data-confirm-title]').textContent = el.dataset.confirm;
  modal.querySelector('[data-confirm-text]').textContent = el.dataset.confirmText || "This can't be undone.";
  var ok = modal.querySelector('[data-confirm-ok]');
  ok.textContent = el.dataset.confirmLabel || 'Confirm';
  ok.onclick = function () {
    modal.classList.remove('is-open');
    el.confirmed = true;
    el.click();
    el.confirmed = false;
  };
  modal.classList.add('is-open');
}, true);

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.mr-field__input input[type="password"]').forEach(function (input) {
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'mr-field__reveal';
    btn.setAttribute('aria-pressed', 'false');
    btn.setAttribute('aria-label', 'Show password');
    btn.innerHTML = mrIcon('visible');
    btn.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.innerHTML = mrIcon(show ? 'hide' : 'visible');
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
    input.after(btn);
    input.classList.add('mr-field__input--has-reveal');
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var time = document.querySelector('[data-clock-time]');
  var date = document.querySelector('[data-clock-date]');
  var since = document.querySelectorAll('[data-elapsed-since]');

  function tick() {
    var now = new Date();
    if (time) time.textContent = now.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
    if (date) date.textContent = now.toLocaleDateString([], { weekday: 'short', day: 'numeric', month: 'short' });
    since.forEach(function (el) {
      var mins = Math.max(0, Math.floor((now / 1000 - el.dataset.elapsedSince) / 60));
      el.textContent = mins < 60 ? mins + ' min' : Math.floor(mins / 60) + ' h ' + (mins % 60) + ' min';
    });
  }

  if (time || since.length) {
    tick();
    setInterval(tick, 15000);
  }
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-task-checks]').forEach(function (list) {
    var count = list.closest('section').querySelector('[data-check-count]');
    var boxes = list.querySelectorAll('input');
    var key = 'mr-checks-' + list.dataset.taskChecks;
    var saved = [];
    try { saved = JSON.parse(localStorage.getItem(key)) || []; } catch (err) {}

    var gate = document.querySelector('[data-checks-gate="' + list.dataset.taskChecks + '"]');

    function update() {
      var done = list.querySelectorAll('input:checked').length;
      if (count) count.textContent = done + '/' + boxes.length;
      if (gate) gate.disabled = done < boxes.length;
    }

    boxes.forEach(function (box, i) { box.checked = saved[i] === true; });
    update();
    list.addEventListener('change', function () {
      update();
      try {
        localStorage.setItem(key, JSON.stringify(Array.prototype.map.call(boxes, function (b) { return b.checked; })));
      } catch (err) {}
    });
  });
});

// Runs after per-form handlers, so forms that cancel their own submit are skipped.
document.addEventListener('submit', function (e) {
  var form = e.target;
  if (e.defaultPrevented) return;
  if (form.dataset.busy) {
    e.preventDefault();
    return;
  }
  form.dataset.busy = 'true';
  var btn = e.submitter || form.querySelector('[type="submit"]');
  if (btn) {
    btn.classList.add('is-loading');
    btn.setAttribute('aria-busy', 'true');
  }
  setTimeout(function () { mrResetBusy(form); }, 10000);
});

function mrResetBusy(form) {
  delete form.dataset.busy;
  form.querySelectorAll('.is-loading').forEach(function (btn) {
    btn.classList.remove('is-loading');
    btn.removeAttribute('aria-busy');
  });
}

window.addEventListener('pageshow', function () {
  document.querySelectorAll('form[data-busy]').forEach(mrResetBusy);
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('img[data-skeleton]').forEach(function (img) {
    if (img.complete) return;
    var box = img.parentElement;
    box.classList.add('mr-skeleton');
    img.addEventListener('load', function () { box.classList.remove('mr-skeleton'); });
    img.addEventListener('error', function () { box.classList.remove('mr-skeleton'); });
  });
});

function mrTokens() {
  var style = getComputedStyle(document.documentElement);
  var out = {};
  Array.prototype.forEach.call(style, function (name) {
    if (name.indexOf('--mr-color-') === 0 && name !== '--mr-color-primary-text') out[name] = style.getPropertyValue(name).trim();
  });
  return out;
}

// Charts read token colours once at draw time, so swap old values for new ones on theme change.
function mrRecolorCharts(before, after) {
  if (typeof Chart === 'undefined') return;
  var map = {};
  Object.keys(before).forEach(function (k) { map[before[k]] = after[k]; });
  function swap(v) {
    if (Array.isArray(v)) return v.map(swap);
    return typeof v === 'string' && map[v] ? map[v] : v;
  }
  Object.values(Chart.instances).forEach(function (chart) {
    chart.data.datasets.forEach(function (ds) {
      ds.backgroundColor = swap(ds.backgroundColor);
      ds.hoverBackgroundColor = swap(ds.hoverBackgroundColor);
    });
    Object.values(chart.options.scales || {}).forEach(function (scale) {
      if (scale.ticks) scale.ticks.color = swap(scale.ticks.color);
      if (scale.grid) scale.grid.color = swap(scale.grid.color);
    });
    chart.update('none');
  });
}

function mrSetTheme(theme, save) {
  var before = mrTokens();
  document.documentElement.dataset.theme = theme;
  if (save) {
    try { localStorage.setItem('mr-theme', theme); } catch (e) {}
  }
  document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
    btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
  });
  mrRecolorCharts(before, mrTokens());
}

document.addEventListener('DOMContentLoaded', function () {
  mrSetTheme(document.documentElement.dataset.theme, false);
  document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      mrSetTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark', true);
    });
  });

  matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
    var saved = null;
    try { saved = localStorage.getItem('mr-theme'); } catch (err) {}
    if (!saved) mrSetTheme(e.matches ? 'dark' : 'light', false);
  });
});

// Builds a PDF whose pages are JPEG images; DCTDecode lets the JPEG bytes go in unchanged.
function mrJpegPdf(images) {
  var enc = new TextEncoder();
  var parts = [];
  var offsets = [];
  var length = 0;
  function push(x) {
    var bytes = typeof x === 'string' ? enc.encode(x) : x;
    parts.push(bytes);
    length += bytes.length;
  }
  function obj(n, body) {
    offsets[n] = length;
    push(n + ' 0 obj\n');
    body();
    push('\nendobj\n');
  }
  var kids = images.map(function (im, i) { return (3 + i * 3) + ' 0 R'; });
  push('%PDF-1.4\n');
  obj(1, function () { push('<< /Type /Catalog /Pages 2 0 R >>'); });
  obj(2, function () { push('<< /Type /Pages /Kids [' + kids.join(' ') + '] /Count ' + images.length + ' >>'); });
  images.forEach(function (im, i) {
    var n = 3 + i * 3;
    var w = 595;
    var h = Math.round(595 * im.height / im.width);
    var draw = 'q ' + w + ' 0 0 ' + h + ' 0 0 cm /Im0 Do Q';
    obj(n, function () {
      push('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + w + ' ' + h + '] /Resources << /XObject << /Im0 ' + (n + 2) + ' 0 R >> >> /Contents ' + (n + 1) + ' 0 R >>');
    });
    obj(n + 1, function () { push('<< /Length ' + draw.length + ' >>\nstream\n' + draw + '\nendstream'); });
    obj(n + 2, function () {
      push('<< /Type /XObject /Subtype /Image /Width ' + im.width + ' /Height ' + im.height + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + im.bytes.length + ' >>\nstream\n');
      push(im.bytes);
      push('\nendstream');
    });
  });
  var xref = length;
  var total = 3 + images.length * 3;
  push('xref\n0 ' + total + '\n0000000000 65535 f \n');
  for (var k = 1; k < total; k++) push(String(offsets[k]).padStart(10, '0') + ' 00000 n \n');
  push('trailer\n<< /Size ' + total + ' /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF');
  return new Blob(parts, { type: 'application/pdf' });
}

function mrPhotoToJpeg(file) {
  return new Promise(function (resolve, reject) {
    var img = new Image();
    img.onload = function () {
      var scale = Math.min(1, 1600 / Math.max(img.naturalWidth, img.naturalHeight));
      var canvas = document.createElement('canvas');
      canvas.width = Math.round(img.naturalWidth * scale);
      canvas.height = Math.round(img.naturalHeight * scale);
      var ctx = canvas.getContext('2d');
      ctx.fillStyle = '#fff';
      ctx.fillRect(0, 0, canvas.width, canvas.height);
      ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      URL.revokeObjectURL(img.src);
      canvas.toBlob(function (blob) {
        blob.arrayBuffer().then(function (buf) {
          resolve({ bytes: new Uint8Array(buf), width: canvas.width, height: canvas.height });
        });
      }, 'image/jpeg', 0.82);
    };
    img.onerror = reject;
    img.src = URL.createObjectURL(file);
  });
}

document.addEventListener('DOMContentLoaded', function () {
  var root = document.querySelector('[data-rx-upload]');
  if (!root) return;
  var MAX = 5;
  var input = root.querySelector('input[type="file"]');
  var zone = root.querySelector('[data-rx-zone]');
  var list = root.querySelector('[data-rx-pages]');
  var count = root.querySelector('[data-rx-count]');
  var form = document.getElementById(input.getAttribute('form'));
  var pages = [];
  var ready = false;

  function isPdf(file) { return file.type === 'application/pdf' || /\.pdf$/i.test(file.name); }

  function render() {
    list.innerHTML = '';
    pages.forEach(function (page, i) {
      var li = document.createElement('li');
      li.className = 'mr-rx-page';
      li.innerHTML = (page.pdf
        ? '<span class="mr-rx-page__pdf">PDF</span>'
        : '<img src="' + page.url + '" alt="">') +
        '<span class="mr-rx-page__label"></span>' +
        '<div class="mr-rx-page__actions">' +
        '<a class="mr-rx-page__btn" href="' + page.url + '" target="_blank" rel="noopener">View</a>' +
        '<button type="button" class="mr-rx-page__btn mr-rx-page__btn--danger">Remove</button>' +
        '</div>';
      li.querySelector('.mr-rx-page__label').textContent = page.pdf ? page.file.name : 'Page ' + (i + 1);
      li.querySelector('button').setAttribute('aria-label', 'Remove ' + (page.pdf ? page.file.name : 'page ' + (i + 1)));
      li.querySelector('button').addEventListener('click', function () {
        URL.revokeObjectURL(page.url);
        pages.splice(i, 1);
        render();
      });
      list.appendChild(li);
    });
    if (pages.length && !pages[0].pdf && pages.length < MAX) {
      var more = document.createElement('li');
      more.innerHTML = '<button type="button" class="mr-rx-page mr-rx-page--add"><span>+</span>Add page</button>';
      more.querySelector('button').addEventListener('click', function () {
        input.removeAttribute('capture');
        input.click();
      });
      list.appendChild(more);
    }
    list.hidden = !pages.length;
    zone.hidden = pages.length > 0;
    count.textContent = !pages.length ? 'No pages yet'
      : pages[0].pdf ? '1 PDF attached'
      : pages.length + (pages.length === 1 ? ' page attached' : ' pages attached');
  }

  function add(files) {
    Array.prototype.forEach.call(files, function (file) {
      var error = mrFileError(input, file);
      var hasPdf = pages.length && pages[0].pdf;
      if (!error && isPdf(file) && (pages.length || files.length > 1)) error = 'Upload a PDF on its own, or use photos instead.';
      if (!error && hasPdf) error = 'Remove the PDF first to add photos.';
      if (!error && pages.length >= MAX) error = 'You can add up to ' + MAX + ' photos.';
      if (error) {
        mrError('File not added', error);
        return;
      }
      pages.push({ file: file, url: URL.createObjectURL(file), pdf: isPdf(file) });
    });
    render();
  }

  root.querySelectorAll('[data-rx-add]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if ('capture' in btn.dataset) input.setAttribute('capture', 'environment');
      else input.removeAttribute('capture');
      input.click();
    });
  });
  input.addEventListener('change', function () {
    if (ready) return;
    add(input.files);
    input.value = '';
  });
  zone.addEventListener('dragover', function (e) {
    e.preventDefault();
    zone.classList.add('is-over');
  });
  zone.addEventListener('dragleave', function () { zone.classList.remove('is-over'); });
  zone.addEventListener('drop', function (e) {
    e.preventDefault();
    zone.classList.remove('is-over');
    add(e.dataTransfer.files);
  });

  form.addEventListener('submit', function (e) {
    if (ready) return;
    e.preventDefault();
    if (!pages.length) {
      mrError('No prescription attached', 'Add a photo or a PDF of the prescription first.');
      return;
    }
    var dt = new DataTransfer();
    var done = function (file) {
      if (file.size > 5 * 1024 * 1024) {
        mrError('File too large', 'The combined file is over 5 MB. Remove a page or retake the photos closer.');
        return;
      }
      dt.items.add(file);
      ready = true;
      input.files = dt.files;
      form.requestSubmit(e.submitter);
    };
    if (pages.length === 1) {
      done(pages[0].file);
      return;
    }
    Promise.all(pages.map(function (p) { return mrPhotoToJpeg(p.file); })).then(function (images) {
      done(new File([mrJpegPdf(images)], 'prescription.pdf', { type: 'application/pdf' }));
    }).catch(function () {
      mrError('Photos could not be combined', 'One of the photos could not be read. Remove it and try again.');
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-queue-toolbar]').forEach(function (bar) {
    var list = document.getElementById(bar.dataset.queueToolbar);
    var none = list.parentElement.querySelector('[data-queue-none]');
    var search = bar.querySelector('[data-queue-search]');
    var status = '';

    function apply() {
      var term = search.value.trim().toLowerCase();
      var shown = 0;
      list.querySelectorAll('[data-status]').forEach(function (row) {
        var ok = (!status || row.dataset.status === status) && row.dataset.search.indexOf(term) !== -1;
        row.hidden = !ok;
        if (ok) shown++;
      });
      if (none) none.hidden = shown > 0;
    }

    search.addEventListener('input', apply);
    bar.querySelectorAll('[data-queue-filter]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        status = btn.dataset.queueFilter;
        bar.querySelectorAll('[data-queue-filter]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        apply();
      });
    });
    var initial = bar.querySelector('[data-queue-filter].is-active');
    if (initial) initial.click();
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var viewer = document.querySelector('[data-rx-viewer]');
  if (!viewer) return;
  var img = viewer.querySelector('img');
  var zoom = document.querySelector('[data-rx-zoom]');
  var angle = 0;

  function setZoom(on) {
    viewer.classList.toggle('is-zoomed', on);
    if (zoom) zoom.setAttribute('aria-pressed', on ? 'true' : 'false');
  }

  if (img) img.addEventListener('click', function () { setZoom(!viewer.classList.contains('is-zoomed')); });
  if (zoom) zoom.addEventListener('click', function () { setZoom(!viewer.classList.contains('is-zoomed')); });
  var rotate = document.querySelector('[data-rx-rotate]');
  if (rotate) rotate.addEventListener('click', function () {
    angle = (angle + 90) % 360;
    img.style.transform = angle ? 'rotate(' + angle + 'deg)' : '';
  });
});

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-quote-form]').forEach(function (form) {
    var items = form.querySelector('[name="quoted_items"]');
    var total = form.querySelector('[name="quoted_total"]');
    var edited = total.value !== '';
    total.addEventListener('input', function () { edited = total.value !== ''; });
    items.addEventListener('input', function () {
      if (edited) return;
      var sum = 0;
      items.value.split('\n').forEach(function (line) {
        var prices = line.match(/\d[\d,]*(?:\.\d+)?/g);
        if (prices && /LKR|Rs/i.test(line)) sum += parseFloat(prices[prices.length - 1].replace(/,/g, ''));
      });
      total.value = sum ? sum.toFixed(2) : '';
    });
  });
});

document.addEventListener('scroll', function (e) {
  if (e.target === document || !e.target.closest) return;
  document.querySelectorAll('.mr-row-menu:not([hidden])').forEach(function (menu) { menu.hidden = true; });
}, true);

function mrIcon(name) {
  return '<svg class="mr-i" aria-hidden="true"><use href="presentation/assets/images/icons.svg#' + name + '"/></svg>';
}

// Temporary hero-shape preview switcher on the landing page.
document.addEventListener('DOMContentLoaded', function () {
  var shape = document.querySelector('.mr-shape');
  var buttons = document.querySelectorAll('[data-shape-pick]');
  if (!shape || !buttons.length) return;
  function pick(name) {
    shape.dataset.shape = name;
    buttons.forEach(function (b) { b.classList.toggle('is-active', b.dataset.shapePick === name); });
    try { localStorage.setItem('mr-hero-shape', name); } catch (e) {}
  }
  buttons.forEach(function (b) { b.addEventListener('click', function () { pick(b.dataset.shapePick); }); });
  var saved = null;
  try { saved = localStorage.getItem('mr-hero-shape'); } catch (e) {}
  if (saved) pick(saved);
});

function mrDownload(name, href) {
  var a = document.createElement('a');
  a.href = href;
  a.download = name;
  document.body.appendChild(a);
  a.click();
  a.remove();
}

function mrCsvCell(text) {
  text = String(text).replace(/\s+/g, ' ').trim();
  return /[",]/.test(text) ? '"' + text.replace(/"/g, '""') + '"' : text;
}

document.addEventListener('click', function (e) {
  var png = e.target.closest('[data-export-png]');
  if (png) {
    var src = document.getElementById(png.dataset.exportPng);
    var out = document.createElement('canvas');
    out.width = src.width;
    out.height = src.height;
    var ctx = out.getContext('2d');
    ctx.fillStyle = getComputedStyle(document.body).backgroundColor || '#fff';
    ctx.fillRect(0, 0, out.width, out.height);
    ctx.drawImage(src, 0, 0);
    mrDownload(png.dataset.exportName || 'chart.png', out.toDataURL('image/png'));
    return;
  }
  var csv = e.target.closest('[data-export-csv]');
  if (!csv) return;
  var table = document.getElementById(csv.dataset.exportCsv);
  var rows = Array.prototype.filter.call(table.querySelectorAll('tr'), function (tr) { return !tr.hidden; });
  var text = rows.map(function (tr) {
    return Array.prototype.filter.call(tr.children, function (cell) { return !cell.hasAttribute('data-no-export'); })
      .map(function (cell) {
        var copy = cell.cloneNode(true);
        copy.querySelectorAll('[data-no-export]').forEach(function (el) { el.remove(); });
        return mrCsvCell(copy.textContent);
      }).join(',');
  }).join('\r\n');
  mrDownload(csv.dataset.exportName || 'export.csv', URL.createObjectURL(new Blob(['\ufeff' + text], { type: 'text/csv' })));
});
