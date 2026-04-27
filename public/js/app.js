// ─── TaskFlow App JS ─────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {

    // ── Sidebar toggle (mobile) ──────────────────────────────────
    const sidebar = document.getElementById('sidebar');
    const topbarToggle = document.getElementById('topbarToggle');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (topbarToggle) {
        topbarToggle.addEventListener('click', () => sidebar?.classList.toggle('open'));
    }
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => sidebar?.classList.remove('open'));
    }

    // Close sidebar on outside click (mobile)
    document.addEventListener('click', e => {
        if (sidebar?.classList.contains('open') &&
            !sidebar.contains(e.target) &&
            e.target !== topbarToggle) {
            sidebar.classList.remove('open');
        }
    });

    // ── Flash message dismiss ────────────────────────────────────
    document.querySelectorAll('.flash-close').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.flash')?.remove();
        });
    });

    // Auto-dismiss flash after 5s
    document.querySelectorAll('.flash').forEach(f => {
        setTimeout(() => f.style.opacity = '0', 4500);
        setTimeout(() => f.remove(), 5000);
    });

    // ── Password toggle ──────────────────────────────────────────
    document.querySelectorAll('.input-eye').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.target);
            if (!target) return;
            const isPass = target.type === 'password';
            target.type = isPass ? 'text' : 'password';
            btn.querySelector('i').className = isPass ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    });

    // ── Notifications ────────────────────────────────────────────
    const notifBtn      = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifDot      = document.getElementById('notifDot');
    const notifList     = document.getElementById('notifList');
    const markAllRead   = document.getElementById('markAllRead');

    if (notifBtn && notifDropdown) {
        notifBtn.addEventListener('click', e => {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
            if (!notifDropdown.classList.contains('hidden')) {
                loadNotifications();
            }
        });

        document.addEventListener('click', e => {
            if (!document.getElementById('notifWrap')?.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });
    }

    function loadNotifications() {
        if (!notifList) return;
        fetch('/notifications')
            .then(r => r.json())
            .then(data => {
                if (!data.length) {
                    notifList.innerHTML = '<div class="notif-empty">Nenhuma notificação</div>';
                    return;
                }
                const unread = data.filter(n => !n.read_at);
                if (unread.length > 0) {
                    notifDot?.classList.remove('hidden');
                } else {
                    notifDot?.classList.add('hidden');
                }
                notifList.innerHTML = data.map(n => `
                    <div class="notif-item ${n.read_at ? '' : 'unread'}" data-id="${n.id}">
                        <div class="notif-item-body">
                            <strong>${escHtml(n.title)}</strong>
                            <p>${escHtml(n.body || '')}</p>
                            <span>${timeAgo(n.created_at)}</span>
                        </div>
                    </div>
                `).join('');
            })
            .catch(() => {});
    }

    if (markAllRead) {
        markAllRead.addEventListener('click', () => {
            fetch('/notifications/read-all', { method: 'POST', headers: csrfHeaders() })
                .then(() => { loadNotifications(); notifDot?.classList.add('hidden'); });
        });
    }

    // ── Inline forms confirmation ────────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

    // ── Search form debounce ─────────────────────────────────────
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        let debounce;
        searchInput.addEventListener('input', () => {
            clearTimeout(debounce);
            debounce = setTimeout(() => {
                searchInput.closest('form')?.submit();
            }, 500);
        });
    }

    // ── Helpers ──────────────────────────────────────────────────
    function escHtml(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    function timeAgo(dateStr) {
        const diff = Math.floor((Date.now() - new Date(dateStr)) / 1000);
        if (diff < 60)   return 'agora mesmo';
        if (diff < 3600) return `${Math.floor(diff/60)}min atrás`;
        if (diff < 86400) return `${Math.floor(diff/3600)}h atrás`;
        return `${Math.floor(diff/86400)}d atrás`;
    }

    function csrfHeaders() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': meta?.content || ''
        };
    }

    // ── Tag checkboxes visual ────────────────────────────────────
    document.querySelectorAll('.tag-check input').forEach(cb => {
        const tagColor = cb.closest('.tag-check')?.style.getPropertyValue('--tag-color') || '#6366f1';
        cb.addEventListener('change', () => {
            const span = cb.nextElementSibling;
            if (!span) return;
            if (cb.checked) {
                span.style.background = `color-mix(in srgb, ${tagColor} 20%, transparent)`;
                span.style.color      = tagColor;
                span.style.borderColor = `color-mix(in srgb, ${tagColor} 40%, transparent)`;
            } else {
                span.style.background  = '';
                span.style.color       = '';
                span.style.borderColor = '';
            }
        });
    });

    // ── Tooltip (title fallback) ──────────────────────────────── 
    // Just keep native title for now

    // ── Active nav badge (task count) ────────────────────────────
    const taskCountEl = document.getElementById('myTaskCount');
    if (taskCountEl) {
        fetch('/api/stats')
            .then(r => r.json())
            .then(d => { taskCountEl.textContent = d.my_tasks ?? ''; })
            .catch(() => { taskCountEl.textContent = ''; });
    }

});
