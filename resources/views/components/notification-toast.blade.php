@auth
    <div id="notification-toasts"
         class="pointer-events-none fixed inset-x-0 top-3 z-[100] flex max-h-[calc(100vh-1.5rem)] flex-col items-center gap-2 overflow-y-auto px-3 sm:top-4 sm:px-4"
         aria-live="polite"
         aria-atomic="false"></div>

    <style>
        @keyframes notification-toast-progress {
            from { transform: scaleX(1); }
            to   { transform: scaleX(0); }
        }

        .notification-toast-progress {
            transform-origin: left;
            animation: notification-toast-progress 10s linear forwards;
        }

        [dir="rtl"] .notification-toast-progress {
            transform-origin: right;
        }

        @media (prefers-reduced-motion: reduce) {
            .notification-toast-progress { animation: none; }
        }
    </style>

    <script>
        (function () {
            const container = document.getElementById('notification-toasts');
            if (!container) return;

            const pollUrl = @json(route('notifications.dropdown'));
            const readUrlBase = @json(url('/notifications'));
            const csrfToken = @json(csrf_token());
            const newText = @json(__('notifications.new'));
            const dismissText = @json(__('notifications.dismiss'));

            // Per-page memory only. Unread toasts appear again after a reload.
            const seen = new Set();

            const reactionEmojis = {
                like: '👍',
                love: '❤️',
                laugh: '😂',
                wow: '😮',
                sad: '😢',
                angry: '😠',
            };

            const typeIcons = {
                new_comment: '💬',
                new_reaction: '❤️',
                new_follower: '👤',
            };

            function updateRow(notificationId) {
                const apply = function () {
                    const row = document.querySelector(
                        '[data-notification-row="' + notificationId + '"]'
                    );

                    if (!row) return;

                    row.removeAttribute('data-unread');

                    const link = row.querySelector('a');
                    if (link) {
                        link.classList.remove('bg-red-50/30');
                    }

                    const form = row.querySelector('form[data-mark-read-form]');
                    if (form) {
                        form.remove();
                    }
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', apply, { once: true });
                } else {
                    apply();
                }
            }

            function markAsRead(notificationId) {
                const url = readUrlBase + '/' + encodeURIComponent(notificationId) + '/read';

                // Update the notifications page immediately.
                updateRow(notificationId);

                // Ask for JSON so the controller returns JSON instead of
                // redirecting and flashing a "marked as read" message.
                if (typeof fetch === 'function') {
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        credentials: 'same-origin',
                        keepalive: true,
                    }).catch(function () {});

                    return;
                }

                // Fallback for very old browsers.
                if (navigator.sendBeacon) {
                    const data = new FormData();
                    data.append('_token', csrfToken);
                    navigator.sendBeacon(url, data);
                }
            }

            function dismiss(toast) {
                toast.classList.add('opacity-0', '-translate-y-2');
                window.setTimeout(() => toast.remove(), 250);
            }

            function showToast(notification) {
                const toast = document.createElement('div');
                toast.className = 'pointer-events-auto relative w-full max-w-md overflow-hidden rounded-2xl border border-amber-400/25 bg-[#1a0705]/95 text-amber-50 opacity-0 -translate-y-2 shadow-2xl shadow-black/50 backdrop-blur-xl transition duration-300';
                toast.setAttribute('role', 'status');

                const link = document.createElement('a');
                link.href = notification.url || '#';
                link.className = 'flex items-start gap-3 px-4 py-3 pe-10';

                const icon = document.createElement('span');
                icon.className = 'mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl border border-amber-400/20 bg-gradient-to-br from-red-700 to-red-950 text-lg';
                icon.setAttribute('aria-hidden', 'true');
                icon.textContent = notification.data && notification.data.type === 'new_reaction'
                    ? (reactionEmojis[notification.data.reaction_type] || '❤️')
                    : (typeIcons[notification.data && notification.data.type] || '🔔');

                const body = document.createElement('span');
                body.className = 'min-w-0 flex-1';

                const message = document.createElement('span');
                message.className = 'block text-sm leading-6 text-amber-50';
                message.textContent = notification.message
                    || (notification.data && notification.data.actor_name)
                    || newText;

                const time = document.createElement('span');
                time.className = 'mt-0.5 block text-[11px] text-amber-200/50';
                time.textContent = notification.created_at || '';

                body.appendChild(message);
                body.appendChild(time);
                link.appendChild(icon);
                link.appendChild(body);

                const close = document.createElement('button');
                close.type = 'button';
                close.className = 'absolute end-2 top-2 grid h-7 w-7 place-items-center rounded-full text-lg leading-none text-amber-200/60 transition hover:bg-white/10 hover:text-amber-100';
                close.setAttribute('aria-label', dismissText);
                close.textContent = '×';
                close.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    dismiss(toast);
                });

                const progress = document.createElement('span');
                progress.className = 'notification-toast-progress absolute bottom-0 start-0 h-0.5 w-full bg-gradient-to-r from-amber-400 via-red-500 to-amber-400';
                progress.setAttribute('aria-hidden', 'true');

                toast.appendChild(link);
                toast.appendChild(close);
                toast.appendChild(progress);
                container.appendChild(toast);

                // Mark the notification as read as soon as the toast is shown.
                markAsRead(notification.id);

                requestAnimationFrame(function () {
                    toast.classList.remove('opacity-0', '-translate-y-2');
                });

                window.setTimeout(function () {
                    dismiss(toast);
                }, 10000);
            }

            function fetchNotifications() {
                fetch(pollUrl, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                })
                    .then(function (response) {
                        return response.ok ? response.json() : null;
                    })
                    .then(function (data) {
                        if (!data || !Array.isArray(data.notifications)) return;

                        data.notifications
                            .filter(function (notification) {
                                return !notification.read_at;
                            })
                            .forEach(function (notification) {
                                if (seen.has(notification.id)) return;
                                showToast(notification);
                                seen.add(notification.id);
                            });
                    })
                    .catch(function () {});
            }

            fetchNotifications();
            window.setInterval(fetchNotifications, 15000);

            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'visible') {
                    fetchNotifications();
                }
            });
        })();
    </script>
@endauth
