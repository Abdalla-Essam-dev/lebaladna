

const Toast = {
  container: null,

  init() {
    if (!this.container) {
      this.container = document.createElement('div');
      this.container.className = 'toast-container';
      document.body.appendChild(this.container);
    }
  },

  show(message, type = 'info', duration = 4000) {
    this.init();
    const icons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
      <span class="toast-icon">${icons[type] ?? 'ℹ️'}</span>
      <span class="toast-msg">${message}</span>
      <button class="toast-close" onclick="Toast.remove(this.parentElement)">×</button>
    `;
    this.container.appendChild(toast);
    if (duration > 0) {
      setTimeout(() => this.remove(toast), duration);
    }
    return toast;
  },

  remove(toast) {
    if (!toast || !toast.parentElement) return;
    toast.classList.add('removing');
    setTimeout(() => toast.remove(), 300);
  },

  success(msg, dur) { return this.show(msg, 'success', dur); },
  error(msg, dur)   { return this.show(msg, 'error',   dur); },
  info(msg, dur)    { return this.show(msg, 'info',    dur); },
  warning(msg, dur) { return this.show(msg, 'warning', dur); },
};

const Modal = {
  open(id) {
    const el = document.getElementById(id);
    if (el) { el.style.display = 'flex'; document.body.style.overflow = 'hidden'; }
  },

  close(id) {
    const el = document.getElementById(id);
    if (el) { el.style.display = 'none'; document.body.style.overflow = ''; }
  },

  confirm(message, onConfirm, title = 'Confirm Action') {
    const existing = document.getElementById('_confirmModal');
    if (existing) existing.remove();

    const modal = document.createElement('div');
    modal.id = '_confirmModal';
    modal.className = 'modal-overlay';
    modal.innerHTML = `
      <div class="modal" style="max-width:420px">
        <div class="modal-header">
          <h3>${title}</h3>
          <button class="modal-close" onclick="Modal.close('_confirmModal')">×</button>
        </div>
        <div class="modal-body">
          <p style="color:var(--text-secondary);font-size:15px">${message}</p>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline" onclick="Modal.close('_confirmModal')">Cancel</button>
          <button class="btn btn-danger" id="_confirmBtn">Confirm</button>
        </div>
      </div>`;
    document.body.appendChild(modal);
    document.getElementById('_confirmBtn').onclick = () => {
      Modal.close('_confirmModal');
      onConfirm();
    };
    modal.addEventListener('click', e => { if (e.target === modal) Modal.close('_confirmModal'); });
  },
};

function initSidebar() {
  const sidebar    = document.querySelector('.sidebar');
  const hamburger  = document.querySelector('.hamburger');
  if (!sidebar || !hamburger) return;

  hamburger.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    let overlay = document.getElementById('sidebarOverlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.className = 'sidebar-overlay';
      overlay.id = 'sidebarOverlay';
      overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.remove();
      });
      document.body.appendChild(overlay);
    } else {
      overlay.remove();
    }
  });
}

const Loader = {
  show(msg = 'Loading…') {
    const el = document.createElement('div');
    el.className = 'loading-overlay';
    el.id = '_globalLoader';
    el.innerHTML = `<div class="spinner"></div><p>${msg}</p>`;
    document.body.appendChild(el);
  },
  hide() {
    const el = document.getElementById('_globalLoader');
    if (el) el.remove();
  },
};

async function apiFetch(url, method = 'GET', body = null) {
  const opts = { method, headers: { 'X-Requested-With': 'XMLHttpRequest' } };
  if (body instanceof FormData) {
    opts.body = body;
  } else if (body) {
    opts.headers['Content-Type'] = 'application/json';
    opts.body = JSON.stringify(body);
  }
  const res  = await fetch(url, opts);
  const json = await res.json();
  if (!res.ok) throw new Error(json.error ?? 'Request failed');
  return json;
}

function initLiveSearch(inputSelector, rowSelector, textSelector = null) {
  const input = document.querySelector(inputSelector);
  if (!input) return;
  input.addEventListener('input', () => {
    const q = input.value.toLowerCase().trim();
    document.querySelectorAll(rowSelector).forEach(row => {
      const txt = (textSelector ? row.querySelector(textSelector) : row)?.textContent.toLowerCase() ?? '';
      row.style.display = (!q || txt.includes(q)) ? '' : 'none';
    });
  });
}

function statusBadge(status) {
  const map = {
    active:    ['badge-active',    '● Active'],
    draft:     ['badge-draft',     '○ Draft'],
    closed:    ['badge-closed',    '× Closed'],
    scheduled: ['badge-scheduled', '◷ Scheduled'],
    submitted: ['badge-submitted', '✓ Submitted'],
  };
  const [cls, label] = map[status] ?? ['badge-draft', status];
  return `<span class="badge ${cls}">${label}</span>`;
}

function formatDate(dateStr) {
  if (!dateStr) return '—';
  return new Date(dateStr).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
}

function initFlashMessages() {
  document.querySelectorAll('[data-flash]').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity 0.5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 4000);
  });
}

function initDeleteConfirm() {
  document.querySelectorAll('[data-confirm-delete]').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      const msg  = btn.dataset.confirmDelete || 'Are you sure you want to delete this?';
      const form = btn.closest('form') || document.getElementById(btn.dataset.formId);
      const href = btn.href;
      Modal.confirm(msg, () => {
        if (form)      form.submit();
        else if (href) window.location.href = href;
      }, 'Delete Confirmation');
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initSidebar();
  initFlashMessages();
  initDeleteConfirm();

  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) overlay.style.display = 'none';
    });
  });
});
