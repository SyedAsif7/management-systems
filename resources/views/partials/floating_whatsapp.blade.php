@if(!\Illuminate\Support\Facades\Auth::check() || !\App\Helpers\Qs::userIsTeamSAT())
@php
    $rawPhone = env('ADMISSIONS_WHATSAPP', Qs::getSetting('phone') ?? '919076999639');
    $admissionsPhone = preg_replace('/[^0-9]/', '', (string)$rawPhone);
    if (strlen($admissionsPhone) === 10) {
        $admissionsPhone = '91' . $admissionsPhone;
    }
    if (empty($admissionsPhone)) {
        $admissionsPhone = '919076999639';
    }
    $waMessage = rawurlencode('Assalamu Alaikum, I would like to enquire about admissions at AL-TAQWA');
@endphp

<!-- Animated Floating WhatsApp Support & Admissions Pill -->
<div class="floating-whatsapp-container" id="admissionsWhatsAppWidget">
    <a href="https://wa.me/{{ $admissionsPhone }}?text={{ $waMessage }}" 
       class="floating-whatsapp-btn" 
       target="_blank" 
       rel="noopener noreferrer"
       aria-label="Chat with AL-TAQWA Admissions on WhatsApp">
        <span class="whatsapp-pulse-ring"></span>
        <span class="whatsapp-icon-wrap">
            <svg viewBox="0 0 24 24" class="whatsapp-svg" fill="currentColor">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 14.99 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67M8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7.02 8.48 7.02 9.69C7.02 10.9 7.9 12.07 8.02 12.23C8.14 12.4 9.75 14.89 12.21 15.96C12.8 16.21 13.25 16.36 13.61 16.48C14.2 16.67 14.74 16.64 15.17 16.58C15.65 16.51 16.64 15.98 16.85 15.39C17.05 14.8 17.05 14.3 16.99 14.19C16.93 14.09 16.79 14.03 16.58 13.93C16.37 13.82 15.34 13.31 15.15 13.24C14.96 13.17 14.82 13.14 14.68 13.35C14.54 13.56 14.14 14.03 14.02 14.17C13.9 14.31 13.78 14.33 13.57 14.22C13.36 14.12 12.69 13.9 11.89 13.19C11.27 12.63 10.85 11.94 10.73 11.73C10.61 11.52 10.72 11.41 10.82 11.31C10.92 11.21 11.03 11.07 11.14 10.95C11.24 10.83 11.28 10.74 11.35 10.6C11.42 10.46 11.39 10.33 11.33 10.23C11.28 10.13 10.76 8.85 10.55 8.33C10.34 7.82 10.13 7.89 9.98 7.88C9.83 7.88 9.66 7.88 9.5 7.88C9.33 7.88 9.06 7.94 8.83 8.19C8.6 8.44 8.53 7.33 8.53 7.33Z"/>
            </svg>
            <span class="online-indicator-dot"></span>
        </span>
        <span class="whatsapp-btn-text">
            <strong><span class="whatsapp-chat-prefix">Chat with </span>Admissions</strong>
            <small class="whatsapp-subtext">Online &bull; Instant Reply</small>
        </span>
    </a>
</div>

<style>
.floating-whatsapp-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 99998;
    display: flex;
    align-items: center;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

@media (max-width: 768px) {
    body.has-mobile-bottom-nav .floating-whatsapp-container {
        display: none !important;
    }
    .floating-whatsapp-container {
        bottom: calc(20px + env(safe-area-inset-bottom, 0px));
        right: 14px;
    }
    .floating-whatsapp-container.has-mobile-nav {
        bottom: calc(74px + env(safe-area-inset-bottom, 0px));
    }
    .whatsapp-btn-text {
        display: none !important;
    }
    .floating-whatsapp-btn {
        padding: 0 !important;
        width: 46px !important;
        height: 46px !important;
        justify-content: center !important;
        border-radius: 50% !important;
    }
    .whatsapp-icon-wrap {
        width: 24px !important;
        height: 24px !important;
    }
    .whatsapp-svg {
        width: 23px !important;
        height: 23px !important;
    }
}

.floating-whatsapp-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
    color: #FFFFFF !important;
    text-decoration: none !important;
    padding: 10px 18px 10px 14px;
    border-radius: 999px;
    border: 2px solid rgba(201, 163, 90, 0.6);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4), 0 2px 6px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    position: relative;
    user-select: none;
    -webkit-tap-highlight-color: transparent;
    transition: all 0.25s ease;
}

.floating-whatsapp-btn:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 10px 28px rgba(37, 211, 102, 0.55), 0 3px 8px rgba(0, 0, 0, 0.25);
    border-color: #C9A35A;
}

.floating-whatsapp-btn:active {
    transform: translateY(1px) scale(0.97);
}

.whatsapp-pulse-ring {
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    border-radius: 999px;
    border: 2px solid #25D366;
    animation: wa-pulse 2.2s infinite;
    pointer-events: none;
    opacity: 0.6;
}

@keyframes wa-pulse {
    0% {
        transform: scale(0.98);
        opacity: 0.8;
    }
    50% {
        transform: scale(1.05);
        opacity: 0;
    }
    100% {
        transform: scale(0.98);
        opacity: 0;
    }
}

.whatsapp-icon-wrap {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    flex-shrink: 0;
}

.whatsapp-svg {
    width: 26px;
    height: 26px;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.2));
}

.online-indicator-dot {
    position: absolute;
    bottom: -1px;
    right: -1px;
    width: 9px;
    height: 9px;
    background-color: #70FF8F;
    border: 2px solid #128C7E;
    border-radius: 50%;
    box-shadow: 0 0 6px #70FF8F;
}

.whatsapp-btn-text {
    display: flex;
    flex-direction: column;
    line-height: 1.15;
}

.whatsapp-btn-text strong {
    font-size: 13.5px;
    font-weight: 700;
    letter-spacing: 0.2px;
    color: #FFFFFF;
}

.whatsapp-subtext {
    font-size: 10.5px;
    color: #E6FFF0;
    font-weight: 500;
    letter-spacing: 0.2px;
}

@media (max-width: 480px) {
    .whatsapp-chat-prefix {
        display: none !important;
    }
    .whatsapp-subtext {
        display: none !important;
    }
    .floating-whatsapp-btn {
        padding: 8px 12px 8px 10px;
        gap: 6px;
    }
    .whatsapp-btn-text strong {
        font-size: 11.5px;
    }
    .whatsapp-svg {
        width: 20px;
        height: 20px;
    }
    .whatsapp-icon-wrap {
        width: 22px;
        height: 22px;
    }
}

/* Ensure mobile login & auth screens have scroll clearance above the floating pill */
@media (max-width: 768px) {
    .login-cover,
    .login-cover .content-wrapper {
        padding-bottom: 95px !important;
    }
}
</style>
@endif
