<!-- AL-TAQWA Personalized Notification Toast System -->
@php
    $notifyType = session('notify_type');
    $notifyTitle = session('notify_title');
    $notifyMsg = session('notify_msg');
    $authUser = Auth::user();
    $authFirstName = $authUser && !empty($authUser->name)
        ? explode(' ', trim($authUser->name))[0]
        : null;
    $authRoleLabel = $authUser && !empty($authUser->user_type)
        ? ucwords(str_replace('_', ' ', $authUser->user_type))
        : null;

    // Auto-detect standard Laravel flash variables if custom notify session isn't explicitly set
    if (!$notifyType) {
        if (session('status')) {
            $notifyType = 'success';
            $notifyTitle = $authFirstName ? "Saved, {$authFirstName}!" : 'Notice';
            $notifyMsg = session('status');
        } elseif (session('flash_success') || session('pop_success')) {
            $notifyType = 'success';
            $notifyTitle = $authFirstName ? "Alhamdulillah, {$authFirstName}! Saved" : 'Alhamdulillah! Saved';
            $notifyMsg = session('flash_success') ?: session('pop_success');
        } elseif (session('flash_info')) {
            $notifyType = 'info';
            $notifyTitle = $authFirstName ? "Update for {$authFirstName}" : 'Notice';
            $notifyMsg = session('flash_info');
        } elseif (session('flash_danger') || session('flash_error') || session('pop_error')) {
            $notifyType = 'error';
            $notifyTitle = $authFirstName ? "Not Saved, {$authFirstName}" : 'Action Could Not Be Completed';
            $notifyMsg = session('flash_danger') ?: (session('flash_error') ?: session('pop_error'));
        } elseif (session('flash_warning') || session('pop_warning')) {
            $notifyType = 'warning';
            $notifyTitle = $authFirstName ? "Attention, {$authFirstName}" : 'Attention Required';
            $notifyMsg = session('flash_warning') ?: session('pop_warning');
        } elseif (isset($errors) && $errors->any()) {
            $notifyType = 'error';
            $notifyTitle = $authFirstName ? "Changes Not Saved, {$authFirstName}" : 'Please Check Your Input';
            $notifyMsg = $errors->first();
        }
    }
@endphp

<div id="altaqwaToastContainer" class="altaqwa-toast-container" aria-live="polite" aria-atomic="true">
    @if($notifyType && $notifyMsg)
        @php
            $toastSvgMap = [
                'login_success' => ['bg' => 'icon-bg-login', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>'],
                'logout_success' => ['bg' => 'icon-bg-logout', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>'],
                'signup_success' => ['bg' => 'icon-bg-signup', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>'],
                'course_enrolled' => ['bg' => 'icon-bg-enroll', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>'],
                'payment_done' => ['bg' => 'icon-bg-payment', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>'],
                'success' => ['bg' => 'icon-bg-enroll', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>'],
                'error' => ['bg' => 'icon-bg-error', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'],
                'warning' => ['bg' => 'icon-bg-warning', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>'],
            ];
            $toastIconMeta = $toastSvgMap[$notifyType] ?? ['bg' => 'icon-bg-default', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'];
        @endphp
        <div class="altaqwa-toast-item toast-{{ $notifyType }}" id="serverFlashToast" data-duration="5500" role="alert">
            <div class="altaqwa-toast-body">
                <div class="altaqwa-toast-icon-wrap">
                    <div class="toast-icon-circle {{ $toastIconMeta['bg'] }}">
                        {!! $toastIconMeta['svg'] !!}
                    </div>
                </div>

                <div class="altaqwa-toast-content">
                    <div class="altaqwa-toast-header">
                        <strong class="altaqwa-toast-title">{{ $notifyTitle ?: 'AL-TAQWA Institute' }}</strong>
                        <button type="button" class="altaqwa-toast-close" onclick="AltaqwaNotify.dismiss(this.closest('.altaqwa-toast-item'))" aria-label="Close notification">
                            &times;
                        </button>
                    </div>
                    <div class="altaqwa-toast-message">
                        {!! $notifyMsg !!}
                    </div>
                </div>
            </div>
            <div class="altaqwa-toast-progress">
                <div class="altaqwa-toast-progress-bar"></div>
            </div>
        </div>
    @endif
</div>

<style>
/* Toast Container Positioning */
.altaqwa-toast-container {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 999999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-width: 420px;
    width: 100%;
    pointer-events: none;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Inter", sans-serif;
}

/* Base Toast Item */
.altaqwa-toast-item {
    pointer-events: auto;
    background: #FFFFFF;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(6, 61, 46, 0.15), 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1.5px solid #E5E7EB;
    overflow: hidden;
    position: relative;
    transform: translateX(120%);
    opacity: 0;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
}

.altaqwa-toast-item.toast-visible {
    transform: translateX(0);
    opacity: 1;
}

.altaqwa-toast-item.toast-hiding {
    transform: translateX(120%);
    opacity: 0;
}

.altaqwa-toast-body {
    display: flex;
    align-items: flex-start;
    padding: 14px 16px 12px;
    gap: 12px;
}

/* Icon Styles */
.altaqwa-toast-icon-wrap {
    flex-shrink: 0;
    margin-top: 2px;
}

.toast-icon-circle {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.icon-bg-login {
    background: linear-gradient(135deg, #063D2E 0%, #0F5A44 100%);
    color: #DFBA6B;
}

.icon-bg-logout {
    background: #FEF3C7;
    color: #B45309;
}

.icon-bg-signup {
    background: linear-gradient(135deg, #063D2E 0%, #0B4F3B 100%);
    color: #FBBF24;
}

.icon-bg-enroll {
    background: linear-gradient(135deg, #15803D 0%, #16A34A 100%);
    color: #FFFFFF;
}

.icon-bg-payment {
    background: linear-gradient(135deg, #047857 0%, #10B981 100%);
    color: #FFFFFF;
}

.icon-bg-error {
    background: #FEE2E2;
    color: #DC2626;
}

.icon-bg-warning {
    background: #FEF3C7;
    color: #D97706;
}

.icon-bg-default {
    background: #E0E7FF;
    color: #4338CA;
}

/* Content Area */
.altaqwa-toast-content {
    flex: 1;
    min-width: 0;
}

.altaqwa-toast-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 3px;
}

.altaqwa-toast-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #111827;
    letter-spacing: -0.2px;
}

.altaqwa-toast-close {
    background: transparent;
    border: none;
    font-size: 18px;
    line-height: 1;
    color: #9CA3AF;
    cursor: pointer;
    padding: 0 0 0 8px;
    transition: color 0.15s ease;
}

.altaqwa-toast-close:hover {
    color: #111827;
}

.altaqwa-toast-message {
    font-size: 12.5px;
    color: #4B5563;
    line-height: 1.45;
}

/* Left Accent Borders according to type */
.toast-login_success { border-left: 4px solid #063D2E; }
.toast-logout_success { border-left: 4px solid #D4AF37; }
.toast-signup_success { border-left: 4px solid #DFBA6B; }
.toast-course_enrolled { border-left: 4px solid #16A34A; }
.toast-payment_done { border-left: 4px solid #10B981; }
.toast-error { border-left: 4px solid #EF4444; }
.toast-danger { border-left: 4px solid #EF4444; }
.toast-warning { border-left: 4px solid #F59E0B; }
.toast-success { border-left: 4px solid #16A34A; }
.toast-info { border-left: 4px solid #C9A35A; }

/* Progress Bar */
.altaqwa-toast-progress {
    height: 3px;
    background: rgba(0, 0, 0, 0.05);
    width: 100%;
    overflow: hidden;
}

.altaqwa-toast-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #063D2E 0%, #D4AF37 100%);
    width: 100%;
    transform-origin: left;
    transition: width linear;
}

.toast-error .altaqwa-toast-progress-bar {
    background: #EF4444;
}

@media (max-width: 600px) {
    .altaqwa-toast-container {
        top: 14px;
        right: 14px;
        left: 14px;
        max-width: none;
        width: auto;
    }
}
</style>

<script>
window.AltaqwaNotifyUser = {!! json_encode(['authenticated' => (bool) $authUser, 'name' => $authUser ? $authUser->name : null, 'firstName' => $authFirstName, 'role' => $authRoleLabel]) !!};

window.AltaqwaNotify = {
    personalize: function(type, rawMessage, sectionLabel) {
        const u = window.AltaqwaNotifyUser || {};
        const first = u.firstName || '';
        const ctx = (sectionLabel || '').trim();
        let title = 'AL-TAQWA Institute';
        let message = rawMessage || '';

        if (type === 'success') {
            title = first ? ('Saved, ' + first + '!') : 'Changes Saved';
            if (!message || /^(Record Updated Successfully|Record Created Successfully|Updated Successfully)$/i.test(message.trim())) {
                message = ctx
                    ? ('Your changes to "' + ctx + '" have been saved successfully.')
                    : 'Your changes have been saved successfully.';
            }
        } else if (type === 'error' || type === 'danger') {
            title = first ? ('Not Saved, ' + first) : 'Not Saved — Error';
            if (!message) {
                message = ctx
                    ? ('Could not save your changes to "' + ctx + '". Please check the highlighted fields.')
                    : 'Could not save your changes. Please try again.';
            }
        } else if (type === 'warning') {
            title = first ? ('Attention, ' + first) : 'Attention Required';
        } else {
            title = first ? ('Update for ' + first) : 'AL-TAQWA Notice';
        }

        return this.show({ type: type, title: title, message: message });
    },

    // Show a dynamic toast notification from JavaScript or AJAX responses
    show: function(options) {
        if (typeof options === 'string') {
            options = {
                type: options,
                title: arguments[1] || 'AL-TAQWA Institute',
                message: arguments[2] || '',
                duration: arguments[3] || 5500
            };
        }
        const type = options.type || 'info';
        const title = options.title || 'AL-TAQWA Institute';
        const message = options.message || '';
        const duration = options.duration || 5500;

        const svgMap = {
            login: { bg: 'icon-bg-login', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>' },
            logout: { bg: 'icon-bg-logout', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>' },
            signup: { bg: 'icon-bg-signup', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>' },
            enroll: { bg: 'icon-bg-enroll', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>' },
            payment: { bg: 'icon-bg-payment', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>' },
            success: { bg: 'icon-bg-enroll', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>' },
            error: { bg: 'icon-bg-error', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' },
            warning: { bg: 'icon-bg-warning', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>' },
            info: { bg: 'icon-bg-default', svg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>' }
        };
        const typeAliases = {
            login_success: 'login', logout_success: 'logout', signup_success: 'signup',
            course_enrolled: 'enroll', payment_done: 'payment', danger: 'error'
        };
        const chosen = svgMap[typeAliases[type] || type] || svgMap.info;
        const iconHtml = chosen.svg;
        const iconClass = chosen.bg;

        const container = document.getElementById('altaqwaToastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'altaqwa-toast-item toast-' + type;
        toast.setAttribute('role', 'alert');

        const iconWrap = document.createElement('div');
        iconWrap.className = 'altaqwa-toast-icon-wrap';
        iconWrap.innerHTML = `<div class="toast-icon-circle ${iconClass}">${iconHtml}</div>`;

        const contentEl = document.createElement('div');
        contentEl.className = 'altaqwa-toast-content';

        const headerEl = document.createElement('div');
        headerEl.className = 'altaqwa-toast-header';
        const titleEl = document.createElement('strong');
        titleEl.className = 'altaqwa-toast-title';
        titleEl.textContent = title || 'AL-TAQWA Institute';
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'altaqwa-toast-close';
        closeBtn.setAttribute('aria-label', 'Close');
        closeBtn.innerHTML = '&times;';
        closeBtn.addEventListener('click', function() {
            AltaqwaNotify.dismiss(toast);
        });
        headerEl.appendChild(titleEl);
        headerEl.appendChild(closeBtn);

        const msgEl = document.createElement('div');
        msgEl.className = 'altaqwa-toast-message';
        msgEl.textContent = message || '';

        contentEl.appendChild(headerEl);
        contentEl.appendChild(msgEl);

        const bodyEl = document.createElement('div');
        bodyEl.className = 'altaqwa-toast-body';
        bodyEl.appendChild(iconWrap);
        bodyEl.appendChild(contentEl);

        const progEl = document.createElement('div');
        progEl.className = 'altaqwa-toast-progress';
        progEl.innerHTML = '<div class="altaqwa-toast-progress-bar"></div>';

        toast.appendChild(bodyEl);
        toast.appendChild(progEl);

        container.appendChild(toast);
        this.initToast(toast, duration);
    },

    // Animate and auto-dismiss
    initToast: function(toast, duration) {
        setTimeout(() => {
            toast.classList.add('toast-visible');
        }, 50);

        const progressBar = toast.querySelector('.altaqwa-toast-progress-bar');
        if (progressBar) {
            progressBar.style.transitionDuration = duration + 'ms';
            setTimeout(() => {
                progressBar.style.width = '0%';
            }, 60);
        }

        let timeoutId = setTimeout(() => {
            this.dismiss(toast);
        }, duration);

        // Pause countdown on hover
        toast.addEventListener('mouseenter', () => {
            clearTimeout(timeoutId);
            if (progressBar) {
                progressBar.style.transitionPlayState = 'paused';
            }
        });

        toast.addEventListener('mouseleave', () => {
            timeoutId = setTimeout(() => {
                this.dismiss(toast);
            }, 2000);
            if (progressBar) {
                progressBar.style.transitionPlayState = 'running';
            }
        });
    },

    // Dismiss animation
    dismiss: function(toast) {
        if (!toast) return;
        toast.classList.remove('toast-visible');
        toast.classList.add('toast-hiding');
        setTimeout(() => {
            toast.remove();
        }, 400);
    }
};

document.addEventListener('DOMContentLoaded', function() {
    const serverToast = document.getElementById('serverFlashToast');
    if (serverToast) {
        const duration = parseInt(serverToast.getAttribute('data-duration') || '5500', 10);
        AltaqwaNotify.initToast(serverToast, duration);
    }

    @auth
    (function () {
        const pollUrl = "{{ route('notifications.poll') }}";
        const badgeEls = document.querySelectorAll('.topbar-push-badge');

        function updateBadges(count) {
            badgeEls.forEach(function(el) {
                if (count > 0) {
                    el.textContent = count > 99 ? '99+' : String(count);
                    el.classList.remove('d-none');
                } else {
                    el.textContent = '0';
                    el.classList.add('d-none');
                }
            });
        }

        function triggerNativePush(item) {
            if (!('Notification' in window) || Notification.permission !== 'granted') return;
            const opts = {
                body: item.message || '',
                icon: "{{ asset('assets/images/icons/icon-192x192.png') }}",
                badge: "{{ asset('assets/images/icons/icon-192x192.png') }}",
                tag: 'altaqwa-push-' + item.recipient_id,
                data: { url: item.action_url || '/notifications' }
            };
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.ready.then(function(reg) {
                    if (reg && reg.showNotification) {
                        reg.showNotification(item.title, opts);
                    }
                }).catch(function() {});
            } else {
                try {
                    new Notification(item.title, opts);
                } catch (e) {}
            }
        }

        let pollIntervalId = null;

        function pollNotifications() {
            if (document.hidden) return;
            fetch(pollUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) {
                if (r.status === 401 || r.status === 419) {
                    if (pollIntervalId) {
                        clearInterval(pollIntervalId);
                        pollIntervalId = null;
                    }
                    return null;
                }
                return r.ok ? r.json() : null;
            })
            .then(function(data) {
                if (!data || !data.success) return;
                updateBadges(data.unread_count || 0);
                if (Array.isArray(data.unpushed)) {
                    data.unpushed.forEach(function(item) {
                        const toastType = item.priority === 'urgent' ? 'warning' : (item.priority === 'important' ? 'success' : 'info');
                        AltaqwaNotify.show({ type: toastType, title: item.title, message: item.message, duration: 7500 });
                        triggerNativePush(item);
                    });
                }
            })
            .catch(function() {});
        }

        setTimeout(pollNotifications, 900);
        pollIntervalId = setInterval(pollNotifications, 20000);
    })();
    @endauth
});
</script>
