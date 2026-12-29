@php
    $currentUiLocale = app()->getLocale() === 'roman' ? 'roman' : 'en';
@endphp

@once
<style>
    .altaqwa-lang-pill {
        display: inline-flex;
        align-items: center;
        background: rgba(3, 37, 28, 0.72);
        border: 1.5px solid rgba(201, 163, 90, 0.65);
        border-radius: 9999px;
        padding: 2px;
        gap: 2px;
        flex-shrink: 0;
        height: 34px;
        box-sizing: border-box;
    }
    .altaqwa-lang-btn {
        border: none !important;
        background: transparent;
        color: #E2EEE8 !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        padding: 4px 9px;
        border-radius: 9999px;
        line-height: 1.2;
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
        text-decoration: none !important;
        outline: none !important;
    }
    .altaqwa-lang-btn:hover {
        color: #FFFFFF !important;
        background: rgba(255, 255, 255, 0.08);
    }
    .altaqwa-lang-btn.is-active {
        background: linear-gradient(135deg, #C9A35A 0%, #DFBA6B 100%) !important;
        color: #03251C !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
    }
    @media (max-width: 480px) {
        .altaqwa-lang-pill {
            height: 28px;
        }
        .altaqwa-lang-btn {
            font-size: 0.64rem;
            padding: 3px 6px;
        }
    }
</style>
@endonce

<div class="altaqwa-lang-pill" data-no-translate="1" role="group" aria-label="Language Selector">
    <button type="button"
            class="altaqwa-lang-btn {{ $currentUiLocale === 'en' ? 'is-active' : '' }}"
            data-set-locale="en"
            title="Switch to English">EN</button>
    <button type="button"
            class="altaqwa-lang-btn {{ $currentUiLocale === 'roman' ? 'is-active' : '' }}"
            data-set-locale="roman"
            title="Roman Urdu mein dekhein">Roman</button>
</div>
