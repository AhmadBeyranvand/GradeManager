/* public/assets/js/app.js */

(function () {
    'use strict';

    const APP_URL = document.documentElement.dataset.appUrl
                 || window.location.origin;

    // ── Dark Mode ────────────────────────────────────────────────────────────
    const darkToggle = document.getElementById('darkToggle');
    if (darkToggle) {
        darkToggle.addEventListener('click', function () {
            const isDark = document.body.classList.toggle('dark-mode');
            darkToggle.classList.toggle('on', isDark);

            // Persist preference via fetch (no page reload)
            fetch(`${APP_URL}/profile/update`, {
                method:  'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body:    `dark_mode=${isDark ? 1 : 0}&_token=${getCsrfToken()}&_field=dark_mode`,
            }).catch(() => {/* silent fail */});
        });
    }

    // ── Sidebar Toggle (mobile) ──────────────────────────────────────────────
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar       = document.getElementById('sidebar');
    const overlay       = document.createElement('div');
    overlay.id          = 'sidebarOverlay';
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;display:none;';
    document.body.appendChild(overlay);

    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay.style.display = 'none';
    }

    sidebarToggle?.addEventListener('click', () => {
        const isOpen = sidebar?.classList.toggle('open');
        overlay.style.display = isOpen ? 'block' : 'none';
    });
    overlay.addEventListener('click', closeSidebar);

    // ── Notifications ────────────────────────────────────────────────────────
    const notifBtn      = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifCount    = document.getElementById('notifCount');
    const notifList     = document.getElementById('notifList');
    const markAllRead   = document.getElementById('markAllRead');

    let notifOpen = false;

    if (notifBtn && notifDropdown) {
        // Bootstrap dropdown doesn't auto-init on non-.dropdown-toggle buttons
        notifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notifOpen = !notifOpen;
            notifDropdown.style.display = notifOpen ? 'block' : 'none';
            notifDropdown.style.position = 'absolute';
            notifDropdown.style.right = '0';
            notifDropdown.style.top   = '2.5rem';
            if (notifOpen) loadNotifications();
        });

        document.addEventListener('click', (e) => {
            if (!notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifOpen = false;
                notifDropdown.style.display = 'none';
            }
        });
    }

    function loadNotifications() {
        fetch(`${APP_URL}/notifications`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            renderNotifications(data.notifications || []);
            updateNotifBadge(data.unread || 0);
        })
        .catch(() => {});
    }

    function renderNotifications(items) {
        if (!notifList) return;
        if (!items.length) {
            notifList.innerHTML = '<p class="p-3 text-muted small mb-0">No new notifications.</p>';
            return;
        }
        notifList.innerHTML = items.map(n => `
            <div class="p-3 border-bottom notif-item ${n.is_read ? 'opacity-75' : ''}"
                 data-id="${n.id}" style="cursor:pointer;">
                <div class="d-flex gap-2">
                    <i class="bi bi-bell-fill text-primary mt-1 flex-shrink-0"></i>
                    <div>
                        <div class="small fw-semibold">${escHtml(n.title)}</div>
                        <div class="small text-muted">${escHtml(n.body)}</div>
                        <div class="fs-xs text-muted mt-1">${escHtml(n.sent_at)}</div>
                    </div>
                    ${!n.is_read ? '<span class="ms-auto"><span class="badge bg-primary rounded-pill">&bull;</span></span>' : ''}
                </div>
            </div>
        `).join('');

        // Mark individual as read on click
        notifList.querySelectorAll('.notif-item').forEach(el => {
            el.addEventListener('click', () => markOneRead(el.dataset.id));
        });
    }

    function updateNotifBadge(count) {
        if (!notifCount) return;
        if (count > 0) {
            notifCount.textContent = count > 99 ? '99+' : count;
            notifCount.classList.remove('d-none');
        } else {
            notifCount.classList.add('d-none');
        }
    }

    function markOneRead(id) {
        fetch(`${APP_URL}/notifications/${id}/read`, {
            method:  'POST',
            headers: { 'X-CSRF-TOKEN': getCsrfToken() }
        }).then(() => loadNotifications()).catch(() => {});
    }

    markAllRead?.addEventListener('click', (e) => {
        e.preventDefault();
        fetch(`${APP_URL}/notifications/read-all`, {
            method:  'POST',
            headers: { 'X-CSRF-TOKEN': getCsrfToken() }
        }).then(() => loadNotifications()).catch(() => {});
    });

    // Poll for new notifications every 90 seconds
    if (notifBtn) {
        loadNotifications();
        setInterval(loadNotifications, 90_000);
    }

    // ── Confirm delete ───────────────────────────────────────────────────────
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.dataset.confirm) {
            if (!window.confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        }
    });

    // ── Auto-dismiss alerts ──────────────────────────────────────────────────
    document.querySelectorAll('.alert').forEach(el => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert?.close();
        }, 5000);
    });

    // ── Helpers ──────────────────────────────────────────────────────────────
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value
            || '';
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // Expose for inline use
    window.GradeManager = { loadNotifications, updateNotifBadge };

})();
