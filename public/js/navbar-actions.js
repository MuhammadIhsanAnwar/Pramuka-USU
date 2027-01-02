(() => {
    const csrfToken = (element) => element.dataset.csrf || document.querySelector('meta[name="csrf-token"]')?.content || '';

    const updateBadge = (center, count) => {
        const badge = center.querySelector('[data-notification-count]');
        if (!badge) return;

        badge.textContent = count > 99 ? '99+' : String(count);
        badge.hidden = count < 1;
        badge.style.display = count < 1 ? 'none' : 'inline-flex';
        badge.setAttribute('aria-label', `${count} notifikasi belum dibaca`);
        center.dataset.unreadCount = String(count);
    };

    const renderNotifications = (center, notifications) => {
        const list = center.querySelector('[data-notification-list]');
        const status = center.querySelector('[data-notification-status]');
        list.replaceChildren();

        if (!notifications.length) {
            status.textContent = 'Belum ada notifikasi.';
            status.hidden = false;
            return;
        }

        status.hidden = true;
        notifications.forEach((notification) => {
            const item = document.createElement('article');
            item.className = `border-b border-slate-100 px-4 py-3 ${notification.is_read ? 'bg-white' : 'bg-amber-50/70'}`;
            item.style.cssText = `padding:12px 16px; border-bottom:1px solid #eee8e1; background:${notification.is_read ? '#fff' : '#fff9ef'};`;

            const heading = document.createElement('p');
            heading.className = 'text-sm font-semibold text-slate-900';
            heading.style.cssText = 'margin:0; color:#3e271a; font-size:13px; line-height:1.45; font-weight:700;';
            heading.textContent = notification.title;

            const body = document.createElement('p');
            body.className = 'mt-1 text-sm text-slate-700';
            body.style.cssText = 'margin:4px 0 0; color:#5f554e; font-size:13px; line-height:1.5; overflow-wrap:anywhere;';
            body.textContent = notification.body;

            const time = document.createElement('p');
            time.className = 'mt-1 text-xs text-slate-500';
            time.style.cssText = 'margin:6px 0 0; color:#8b8178; font-size:11px; line-height:1.4;';
            time.textContent = notification.created_at || '';

            const actions = document.createElement('div');
            actions.className = 'mt-2 flex items-center gap-3';
            actions.style.cssText = 'display:flex; align-items:center; flex-wrap:wrap; gap:12px; margin-top:9px;';

            if (notification.url) {
                const link = document.createElement('a');
                const target = new URL(notification.url, window.location.origin);
                if (target.origin === window.location.origin) {
                    link.href = target.toString();
                    link.className = 'text-xs font-semibold text-[#5D4037] hover:underline';
                    link.style.cssText = 'color:#704b38; font-size:12px; font-weight:700; text-decoration:none;';
                    link.textContent = 'Buka';
                    actions.append(link);
                }
            }

            if (!notification.is_read) {
                const readButton = document.createElement('button');
                readButton.type = 'button';
                readButton.className = 'text-xs font-semibold text-slate-600 hover:underline';
                readButton.style.cssText = 'padding:0; border:0; background:transparent; color:#6b625c; font-family:inherit; font-size:12px; font-weight:600; cursor:pointer;';
                readButton.textContent = 'Tandai telah dibaca';
                readButton.addEventListener('click', async () => {
                    await mutateNotification(center, notification.id, 'read');
                });
                actions.append(readButton);
            }

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'text-xs font-semibold text-red-700 hover:underline';
            deleteButton.style.cssText = 'padding:0; border:0; background:transparent; color:#a23f36; font-family:inherit; font-size:12px; font-weight:600; cursor:pointer;';
            deleteButton.textContent = 'Hapus';
            deleteButton.addEventListener('click', async () => {
                await mutateNotification(center, notification.id, 'delete');
            });
            actions.append(deleteButton);

            item.append(heading, body, time, actions);
            list.append(item);
        });
    };

    const loadNotifications = async (center, { silent = false } = {}) => {
        if (center.dataset.loading === 'true') return;

        center.dataset.loading = 'true';
        const status = center.querySelector('[data-notification-status]');
        const popover = center.querySelector('[data-notification-popover]');
        if (!silent) {
            status.hidden = false;
            status.textContent = 'Memuat notifikasi…';
        }

        try {
            const response = await fetch(center.dataset.notificationsUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
            });
            if (!response.ok) throw new Error('Notification request failed.');

            const payload = await response.json();
            if (!Array.isArray(payload.notifications)) throw new Error('Notification response is invalid.');
            updateBadge(center, Number(payload.unread_count || 0));
            if (!popover.hidden) renderNotifications(center, payload.notifications);
        } catch {
            if (!silent || !popover.hidden) {
                status.hidden = false;
                status.textContent = 'Notifikasi belum dapat dimuat. Coba muat ulang.';
            }
        } finally {
            center.dataset.loading = 'false';
        }
    };

    const mutateNotification = async (center, id, action) => {
        const urlTemplate = action === 'read' ? center.dataset.readUrl : center.dataset.deleteUrl;
        const url = urlTemplate.replace('__NOTIFICATION__', encodeURIComponent(id));

        try {
            const response = await fetch(url, {
                method: action === 'read' ? 'POST' : 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(center),
                },
                credentials: 'same-origin',
            });
            if (!response.ok) throw new Error('Notification update failed.');

            await loadNotifications(center);
        } catch {
            const status = center.querySelector('[data-notification-status]');
            status.hidden = false;
            status.textContent = 'Perubahan notifikasi gagal disimpan. Coba lagi.';
        }
    };

    const confirmDeleteAllNotifications = () => new Promise((resolve) => {
        const dialog = document.createElement('dialog');
        dialog.className = 'notification-confirm-dialog';
        dialog.setAttribute('aria-labelledby', 'notification-confirm-title');
        dialog.innerHTML = `
            <div class="notification-confirm-dialog__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 7h16M10 11v6m4-6v6M5.5 7l1 14h11l1-14M9 7V4h6v3" />
                </svg>
            </div>
            <h2 id="notification-confirm-title">Hapus semua notifikasi?</h2>
            <p>Semua notifikasi di akun ini akan dihapus dan tidak dapat dipulihkan.</p>
            <div class="notification-confirm-dialog__actions">
                <button type="button" data-confirm-cancel>Batal</button>
                <button type="button" data-confirm-delete>Hapus semua</button>
            </div>
        `;

        const style = document.createElement('style');
        style.textContent = `
            .notification-confirm-dialog { width:min(420px,calc(100vw - 32px)); padding:26px; border:1px solid #eadfd5; border-radius:22px; background:#fff; color:#3e271a; box-shadow:0 24px 70px rgba(38,25,17,.24); }
            .notification-confirm-dialog::backdrop { background:rgba(30,22,17,.48); backdrop-filter:blur(3px); }
            .notification-confirm-dialog__icon { display:grid; width:48px; height:48px; place-items:center; border:1px solid #f1d9d3; border-radius:16px; background:#fff4f1; color:#a23f36; }
            .notification-confirm-dialog__icon svg { width:23px; height:23px; }
            .notification-confirm-dialog h2 { margin:17px 0 0; color:#3e271a; font-size:18px; font-weight:750; line-height:1.35; }
            .notification-confirm-dialog p { margin:8px 0 0; color:#76685d; font-size:14px; line-height:1.55; }
            .notification-confirm-dialog__actions { display:flex; justify-content:flex-end; flex-wrap:wrap; gap:9px; margin-top:22px; }
            .notification-confirm-dialog__actions button { min-height:40px; padding:9px 15px; border:1px solid #e7ded3; border-radius:12px; background:#fff; color:#5d4037; font-family:inherit; font-size:13px; font-weight:600; line-height:1.2; cursor:pointer; }
            .notification-confirm-dialog__actions [data-confirm-delete] { border-color:#a23f36; background:#a23f36; color:#fff; }
            .notification-confirm-dialog__actions button:focus-visible { outline:3px solid rgba(201,162,39,.45); outline-offset:2px; }
        `;
        document.head.append(style);
        document.body.append(dialog);

        const finish = (confirmed) => {
            if (dialog.open) dialog.close();
            dialog.remove();
            style.remove();
            resolve(confirmed);
        };

        dialog.querySelector('[data-confirm-cancel]').addEventListener('click', () => finish(false));
        dialog.querySelector('[data-confirm-delete]').addEventListener('click', () => finish(true));
        dialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            finish(false);
        });
        dialog.showModal();
        dialog.querySelector('[data-confirm-cancel]').focus();
    });

    const mutateAllNotifications = async (center, action) => {
        if (action === 'delete' && !await confirmDeleteAllNotifications()) return;

        const button = center.querySelector(action === 'read'
            ? '[data-notification-read-all]'
            : '[data-notification-delete-all]');
        const status = center.querySelector('[data-notification-status]');
        const url = action === 'read' ? center.dataset.readAllUrl : center.dataset.deleteAllUrl;
        button.disabled = true;

        try {
            const response = await fetch(url, {
                method: action === 'read' ? 'POST' : 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(center),
                },
                credentials: 'same-origin',
            });
            if (!response.ok) throw new Error('Bulk notification update failed.');

            await loadNotifications(center);
            status.hidden = false;
            status.textContent = action === 'read'
                ? 'Semua notifikasi telah ditandai dibaca.'
                : 'Semua notifikasi telah dihapus.';
        } catch {
            status.hidden = false;
            status.textContent = 'Perubahan notifikasi gagal disimpan. Coba lagi.';
        } finally {
            button.disabled = false;
        }
    };

    const initializeNotificationCenter = (center) => {
        if (center.dataset.notificationInitialized === 'true') return;
        const toggle = center.querySelector('[data-notification-toggle]');
        const popover = center.querySelector('[data-notification-popover]');
        const refresh = center.querySelector('[data-notification-refresh]');
        const readAll = center.querySelector('[data-notification-read-all]');
        const deleteAll = center.querySelector('[data-notification-delete-all]');
        if (!toggle || !popover || !refresh) return;

        center.dataset.notificationInitialized = 'true';
        const positionPopover = () => {
            if (popover.hidden) return;
            const bounds = toggle.getBoundingClientRect();
            const width = Math.min(380, Math.max(240, window.innerWidth - 24));
            const left = Math.max(12, Math.min(bounds.right - width, window.innerWidth - width - 12));
            popover.style.width = `${width}px`;
            popover.style.left = `${Math.round(left)}px`;
            popover.style.right = 'auto';
            popover.style.top = `${Math.round(bounds.bottom + 8)}px`;
        };
        toggle.addEventListener('click', () => {
            const willOpen = popover.hidden;
            popover.hidden = !willOpen;
            popover.style.display = willOpen ? 'block' : 'none';
            toggle.setAttribute('aria-expanded', String(willOpen));
            if (willOpen) {
                positionPopover();
                loadNotifications(center);
            }
        });
        window.addEventListener('resize', positionPopover);
        window.addEventListener('scroll', positionPopover, true);
        refresh.addEventListener('click', () => loadNotifications(center));
        readAll?.addEventListener('click', () => mutateAllNotifications(center, 'read'));
        deleteAll?.addEventListener('click', () => mutateAllNotifications(center, 'delete'));
        document.addEventListener('click', (event) => {
            if (!center.contains(event.target) && !popover.contains(event.target)) {
                popover.hidden = true;
                popover.style.display = 'none';
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        if (center.getClientRects().length > 0) {
            loadNotifications(center, { silent: true });
        }
    };

    const initializeNotificationCenters = () => {
        document.querySelectorAll('[data-notification-center]').forEach(initializeNotificationCenter);
    };
    initializeNotificationCenters();

    // Filament can insert or replace topbar hook markup after this script loads.
    // Rebind new notification centers so the bell remains interactive after navigation.
    const notificationCenterObserver = new MutationObserver(initializeNotificationCenters);
    notificationCenterObserver.observe(document.documentElement, { childList: true, subtree: true });

    const refreshVisibleNotificationCenter = () => {
        if (document.visibilityState !== 'visible') return;

        const center = Array.from(document.querySelectorAll('[data-notification-center]'))
            .find((item) => item.getClientRects().length > 0);
        if (center) loadNotifications(center, { silent: true });
    };

    if (document.querySelector('[data-notification-center]')) {
        refreshVisibleNotificationCenter();
        window.setInterval(refreshVisibleNotificationCenter, 15000);
        document.addEventListener('visibilitychange', refreshVisibleNotificationCenter);
    }

    document.querySelectorAll('[data-panel-search-dialog]').forEach((dialog) => {
        const root = dialog.parentElement;
        const openButton = root.querySelector('[data-panel-search-open]');
        const closeButton = dialog.querySelector('[data-panel-search-close]');
        const form = dialog.querySelector('[data-panel-search-form]');
        const input = dialog.querySelector('[data-panel-search-input]');
        const status = dialog.querySelector('[data-panel-search-status]');
        const results = dialog.querySelector('[data-panel-search-results]');
        let activeRequest;
        let timer;

        openButton.addEventListener('click', () => {
            dialog.showModal();
            input.focus();
        });
        closeButton.addEventListener('click', () => dialog.close());

        const search = async () => {
            const query = input.value.trim();
            if (activeRequest) activeRequest.abort();
            results.replaceChildren();
            if (query.length < 2) {
                status.textContent = 'Ketik minimal 2 karakter untuk mencari.';
                return;
            }

            activeRequest = new AbortController();
            const url = new URL(form.action, window.location.origin);
            url.searchParams.set('q', query);
            status.textContent = 'Mencari konten yang relevan…';

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                    signal: activeRequest.signal,
                });
                if (!response.ok) {
                    const message = response.status === 401 || response.status === 403
                        ? 'Akses pencarian ditolak. Muat ulang panel dan masuk kembali.'
                        : response.status === 429
                            ? 'Terlalu banyak pencarian. Tunggu sebentar lalu coba kembali.'
                            : `Pencarian gagal (HTTP ${response.status}). Coba lagi.`;
                    throw new Error(message);
                }
                const payload = await response.json();
                if (!Array.isArray(payload.results)) throw new Error('Format hasil pencarian tidak valid.');
                payload.results.forEach((result) => {
                    const target = new URL(result.url, window.location.origin);
                    if (target.origin !== window.location.origin) return;

                    const link = document.createElement('a');
                    link.href = target.toString();
                    link.className = 'panel-search-result';
                    const section = document.createElement('span');
                    section.className = 'panel-search-result__section';
                    section.textContent = result.section;
                    const title = document.createElement('span');
                    title.className = 'panel-search-result__title';
                    title.textContent = result.title;
                    const excerpt = document.createElement('span');
                    excerpt.className = 'panel-search-result__excerpt';
                    excerpt.textContent = result.excerpt;
                    link.append(section, title, excerpt);
                    results.append(link);
                });
                status.textContent = payload.total ? `${payload.total} hasil paling relevan` : 'Belum ada hasil yang cocok.';
            } catch (error) {
                if (error.name !== 'AbortError') status.textContent = error.message || 'Pencarian belum dapat diproses. Silakan coba lagi.';
            }
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            search();
        });
        input.addEventListener('input', () => {
            window.clearTimeout(timer);
            timer = window.setTimeout(search, 250);
        });
        dialog.addEventListener('close', () => activeRequest?.abort());
    });
})();
