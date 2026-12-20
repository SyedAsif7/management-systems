@extends('layouts.storefront')

@section('title', 'Tasbeeh & Durood Participation — AL-TAQWA Institute of Islamic Studies')

@section('content')

<style>
    .zikr-page-wrap {
        min-height: calc(100vh - 80px);
        background: linear-gradient(180deg, #052F23 0%, #032017 100%);
        padding: 24px 12px 92px;
        font-family: var(--font-sans, 'Inter', sans-serif);
    }

    .zikr-desktop-grid {
        max-width: 460px;
        margin: 0 auto;
    }

    .zk-desktop-side {
        display: none;
    }

    .zikr-shell-card {
        width: 100%;
        background: #052C20;
        border: 1.5px solid rgba(201, 163, 90, 0.45);
        border-radius: 22px;
        padding: 16px;
        box-shadow: 0 18px 42px rgba(0, 0, 0, 0.38);
        color: #FFFFFF;
    }

    @media (min-width: 992px) {
        .zikr-page-wrap {
            padding: 36px 24px 72px;
        }
        .zikr-desktop-grid {
            max-width: 1020px;
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.9fr);
            gap: 24px;
            align-items: start;
        }
        .zikr-shell-card {
            padding: 24px;
        }
        .zk-desktop-side {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .zk-side-card {
            background: #063829;
            border: 1.5px solid rgba(201, 163, 90, 0.42);
            border-radius: 20px;
            padding: 20px;
            color: #FFFFFF;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.28);
        }
        .zk-side-eyebrow {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #DFBA6B;
            margin-bottom: 6px;
        }
        .zk-side-title {
            font-family: var(--font-serif, Georgia, serif);
            font-size: 1.35rem;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0 0 6px;
        }
        .zk-side-sub {
            font-size: 0.85rem;
            color: #B4D0C4;
            margin: 0 0 16px;
            line-height: 1.5;
        }
        .zk-side-metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .zk-side-metric {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(201, 163, 90, 0.25);
            border-radius: 14px;
            padding: 12px 10px;
            text-align: center;
        }
        .zk-side-metric-val {
            font-size: 1.35rem;
            font-weight: 800;
            color: #DFBA6B;
            line-height: 1.15;
        }
        .zk-side-metric-lbl {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #A7C4B8;
            margin-top: 4px;
        }
        .zk-side-coins-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: linear-gradient(135deg, rgba(201, 163, 90, 0.16) 0%, rgba(12, 111, 65, 0.28) 100%);
            border: 1px solid rgba(201, 163, 90, 0.45);
            border-radius: 14px;
            padding: 14px 16px;
        }
        .zk-side-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 11px 16px;
            border-radius: 12px;
            background: linear-gradient(135deg, #C9A35A 0%, #DFBA6B 100%);
            color: #03251C !important;
            font-weight: 800;
            font-size: 0.88rem;
            text-decoration: none !important;
            margin-top: 12px;
        }
        .zk-side-cta:hover {
            filter: brightness(1.06);
        }
    }

    .zikr-shell-card.zk-scroll-reveal {
        opacity: 0;
        transform: translateY(36px) scale(0.97);
        filter: blur(4px);
        will-change: opacity, transform, filter;
    }
    .zikr-shell-card.zk-scroll-reveal.zk-reveal-ready {
        transition:
            opacity 0.82s ease,
            transform 0.82s cubic-bezier(0.22, 1, 0.36, 1),
            filter 0.82s ease;
    }
    .zikr-shell-card.zk-scroll-reveal.zk-in-view {
        opacity: 1;
        transform: translateY(0) scale(1);
        filter: blur(0);
    }
    .zk-side-card.zk-scroll-reveal {
        opacity: 0;
        transform: translateX(42px) scale(0.97);
        filter: blur(4px);
        will-change: opacity, transform, filter;
    }
    .zk-side-card.zk-scroll-reveal.zk-reveal-ready {
        transition:
            opacity 0.76s ease,
            transform 0.76s cubic-bezier(0.22, 1, 0.36, 1),
            filter 0.76s ease;
        transition-delay: var(--zk-reveal-delay, 0ms);
    }
    .zk-side-card.zk-scroll-reveal.zk-in-view {
        opacity: 1;
        transform: translateX(0) scale(1);
        filter: blur(0);
    }
    @media (prefers-reduced-motion: reduce) {
        .zikr-shell-card.zk-scroll-reveal,
        .zk-side-card.zk-scroll-reveal {
            opacity: 1;
            transform: none;
            filter: none;
            transition: none;
            will-change: auto;
        }
    }

    /* Top Segmented Switch: Tasbeeh | Durood Participation */
    .zk-tabs {
        display: flex;
        align-items: center;
        gap: 4px;
        background: #0B3F31;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 4px;
        margin-bottom: 16px;
    }
    .zk-tab-btn {
        flex: 1;
        border: none;
        background: transparent;
        color: #A9C7BA;
        font-size: 0.92rem;
        font-weight: 500;
        padding: 10px 10px;
        border-radius: 13px;
        cursor: pointer;
        text-align: center;
        transition: all 0.18s ease;
        outline: none !important;
        white-space: nowrap;
    }
    .zk-tab-btn:hover {
        color: #FFFFFF;
    }
    .zk-tab-btn.active {
        background: #0C6F41;
        color: #FFFFFF;
        font-weight: 700;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
    }

    .zk-panel {
        display: none;
    }
    .zk-panel.active {
        display: block;
    }

    /* ================== TASBEEH TAB ================== */
    .zk-phrase-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin-bottom: 18px;
    }
    .zk-pill {
        background: #0B4031;
        border: 1px solid rgba(255, 255, 255, 0.10);
        color: #E2F1EA;
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.16s ease;
        outline: none !important;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    .zk-pill:hover {
        border-color: rgba(201, 163, 90, 0.55);
        color: #FFFFFF;
    }
    .zk-pill.active {
        border: 1.5px solid #C9A35A;
        color: #DFBA6B;
        background: #07382A;
    }

    .zk-arabic-title {
        font-family: var(--font-arabic, 'Amiri', serif);
        font-size: clamp(2rem, 6.8vw, 2.55rem);
        color: #D9B24C;
        text-align: center;
        line-height: 1.45;
        min-height: 62px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 8px 0 20px;
        padding: 0 6px;
        direction: rtl;
    }

    .zk-tap-circle {
        width: 190px;
        height: 190px;
        border-radius: 50%;
        margin: 0 auto 24px;
        background: radial-gradient(circle at 36% 28%, #16B072 0%, #0B7A50 48%, #053A2A 100%);
        border: 3.5px solid #B59535;
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.36), inset 0 2px 12px rgba(255, 255, 255, 0.14);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        user-select: none;
        -webkit-user-select: none;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
        transition: transform 0.08s ease, box-shadow 0.15s ease;
        outline: none !important;
    }
    .zk-tap-circle:active {
        transform: scale(0.95);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4), inset 0 2px 14px rgba(255, 255, 255, 0.22);
    }
    .zk-tap-label {
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.14em;
        color: #CBE7DC;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .zk-tap-num {
        font-size: 2.85rem;
        font-weight: 800;
        color: #E6C05A;
        line-height: 1.05;
        font-variant-numeric: tabular-nums;
    }

    .zk-limits-row {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .zk-reset-wrap {
        text-align: center;
        margin-bottom: 16px;
    }
    .zk-reset-btn {
        background: #0B4031;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #FFFFFF;
        border-radius: 999px;
        padding: 8px 26px;
        font-size: 0.90rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease;
        outline: none !important;
    }
    .zk-reset-btn:hover {
        background: #105440;
    }

    .zk-total-footer {
        text-align: center;
        font-size: 0.92rem;
        color: #CBE0D6;
        margin: 0;
        padding-bottom: 4px;
    }
    .zk-total-footer strong {
        color: #FFFFFF;
        font-weight: 800;
    }

    /* ================== DUROOD PARTICIPATION TAB ================== */
    .zk-gold-hero {
        background: linear-gradient(135deg, #FCE48D 0%, #DFB343 52%, #C99116 100%);
        border-radius: 16px;
        padding: 22px 18px;
        text-align: center;
        color: #3A2506;
        margin-bottom: 14px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
    }
    .zk-gold-date {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.11em;
        text-transform: uppercase;
        color: rgba(58, 37, 6, 0.78);
    }
    .zk-gold-count {
        font-size: 2.75rem;
        font-weight: 800;
        line-height: 1.1;
        color: #2E1D04;
        margin: 8px 0 6px;
        font-variant-numeric: tabular-nums;
    }
    .zk-gold-sub {
        font-size: 0.92rem;
        font-weight: 500;
        color: rgba(58, 37, 6, 0.85);
    }

    .zk-durood-box {
        background: #07382A;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 14px;
    }
    .zk-durood-label {
        font-size: 0.96rem;
        font-weight: 500;
        color: #FFFFFF;
        margin-bottom: 12px;
        line-height: 1.35;
    }
    .zk-input-row {
        display: flex;
        align-items: stretch;
        gap: 10px;
    }
    .zk-durood-input {
        flex: 1;
        min-width: 0;
        background: #052B20;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 11px;
        padding: 11px 14px;
        font-size: 0.98rem;
        color: #FFFFFF;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .zk-durood-input::placeholder {
        color: #7DA092;
    }
    .zk-durood-input:focus {
        border-color: #C9A35A;
    }
    .zk-submit-btn {
        background: #0F7A43;
        color: #FFFFFF;
        border: none;
        border-radius: 11px;
        padding: 11px 22px;
        font-size: 0.96rem;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s ease;
    }
    .zk-submit-btn:hover {
        background: #128E4F;
    }
    .zk-submit-btn:disabled {
        opacity: 0.65;
        cursor: wait;
    }

    .zk-preset-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }
    .zk-preset-btn {
        background: #0B4031;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #E2F1EA;
        border-radius: 999px;
        padding: 6px 15px;
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .zk-preset-btn:hover,
    .zk-preset-btn.selected {
        border-color: #C9A35A;
        color: #DFBA6B;
    }

    .zk-stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .zk-stat-card {
        background: #07382A;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 14px 16px;
    }
    .zk-stat-label {
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #9BB8AC;
        margin-bottom: 6px;
    }
    .zk-stat-value {
        font-size: 1.50rem;
        font-weight: 800;
        color: #E6C05A;
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }

    /* Toast feedback */
    .zk-toast {
        position: fixed;
        bottom: 84px;
        left: 50%;
        transform: translateX(-50%) translateY(14px);
        background: #0B4031;
        color: #FFFFFF;
        border: 1px solid #C9A35A;
        border-radius: 999px;
        padding: 9px 18px;
        font-size: 0.84rem;
        font-weight: 600;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        opacity: 0;
        pointer-events: none;
        transition: all 0.2s ease;
        z-index: 99999;
    }
    .zk-toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    @media (min-width: 769px) {
        .zikr-page-wrap {
            padding: 36px 16px 64px;
        }
        .zk-toast {
            bottom: 28px;
        }
    }
</style>

<section class="zikr-page-wrap">
    @php
        $formatDuroodCount = function ($num) {
            $n = (int) $num;
            if ($n >= 100000) {
                $val = floor(($n / 100000) * 10) / 10;
                return (fmod($val, 1.0) == 0.0 ? (string) (int) $val : number_format($val, 1, '.', '')) . 'L';
            }
            if ($n >= 1000) {
                $val = floor(($n / 1000) * 10) / 10;
                return (fmod($val, 1.0) == 0.0 ? (string) (int) $val : number_format($val, 1, '.', '')) . 'K';
            }
            return (string) $n;
        };
    @endphp
    <div class="zikr-desktop-grid">
    <div class="zikr-shell-card">

        {{-- Top Segmented Tabs --}}
        <div class="zk-tabs" role="tablist" aria-label="Tasbeeh and Durood Modes">
            <button type="button"
                    class="zk-tab-btn {{ $activeTab === 'tasbeeh' ? 'active' : '' }}"
                    data-zk-tab="tasbeeh"
                    role="tab"
                    aria-selected="{{ $activeTab === 'tasbeeh' ? 'true' : 'false' }}">
                Tasbeeh
            </button>
            <button type="button"
                    class="zk-tab-btn {{ $activeTab === 'durood' ? 'active' : '' }}"
                    data-zk-tab="durood"
                    role="tab"
                    aria-selected="{{ $activeTab === 'durood' ? 'true' : 'false' }}">
                Durood Participation
            </button>
        </div>

        {{-- TAB 1: TASBEEH --}}
        <div class="zk-panel {{ $activeTab === 'tasbeeh' ? 'active' : '' }}" id="zk-panel-tasbeeh" role="tabpanel">
            <div class="zk-phrase-grid" id="zkPhraseGrid">
                <button type="button"
                        class="zk-pill active"
                        data-zikr="subhanallah"
                        data-arabic="سُبْحَانَ اللَّهِ">
                    SubhanAllah
                </button>
                <button type="button"
                        class="zk-pill"
                        data-zikr="alhamdulillah"
                        data-arabic="الْحَمْدُ لِلَّهِ">
                    Alhamdulillah
                </button>
                <button type="button"
                        class="zk-pill"
                        data-zikr="allahu_akbar"
                        data-arabic="اللَّهُ أَكْبَرُ">
                    Allahu Akbar
                </button>
                <button type="button"
                        class="zk-pill"
                        data-zikr="astaghfirullah"
                        data-arabic="أَسْتَغْفِرُ اللَّهَ">
                    Astaghfirullah
                </button>
                <button type="button"
                        class="zk-pill"
                        data-zikr="durood_sharif"
                        data-arabic="صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ">
                    Durood Shareef
                </button>
            </div>

            <div class="zk-arabic-title" id="zikrArabicDisplay">سُبْحَانَ اللَّهِ</div>

            <button type="button" class="zk-tap-circle" id="tasbeehTapBtn" aria-label="Tap to count Tasbeeh">
                <span class="zk-tap-label">COUNT</span>
                <span class="zk-tap-num" id="sessionCount">0</span>
            </button>

            <div class="zk-limits-row" id="zkLimitsRow">
                <button type="button" class="zk-pill active" data-limit="0">No limit</button>
                <button type="button" class="zk-pill" data-limit="33">33</button>
                <button type="button" class="zk-pill" data-limit="99">99</button>
                <button type="button" class="zk-pill" data-limit="100">100</button>
            </div>

            <div class="zk-reset-wrap">
                <button type="button" class="zk-reset-btn" id="resetTasbeehBtn">Reset</button>
            </div>

            <p class="zk-total-footer">
                Total today and before: <strong id="tasbeehAllTimeDisplay">{{ (int) $tasbeehTotal }}</strong>
            </p>
        </div>

        {{-- TAB 2: DUROOD PARTICIPATION --}}
        <div class="zk-panel {{ $activeTab === 'durood' ? 'active' : '' }}" id="zk-panel-durood" role="tabpanel">
            <div class="zk-gold-hero">
                <div class="zk-gold-date">TODAY &middot; {{ strtoupper(\Carbon\Carbon::now()->format('D j M')) }}</div>
                <div class="zk-gold-count" id="duroodTodayDisplay" title="{{ number_format((int) $duroodToday) }}">{{ $formatDuroodCount($duroodToday) }}</div>
                <div class="zk-gold-sub">Durood Shareef recited today</div>
            </div>

            <div class="zk-durood-box">
                <div class="zk-durood-label">How many Durood Shareef did you recite today?</div>
                <div class="zk-input-row">
                    <input type="number"
                           id="duroodInput"
                           class="zk-durood-input"
                           min="1"
                           max="100000"
                           placeholder="e.g. 500"
                           inputmode="numeric"
                           aria-label="How many Durood Shareef did you recite today">
                    <button type="button" id="duroodSubmitBtn" class="zk-submit-btn">Submit</button>
                </div>

                <div class="zk-preset-row">
                    <button type="button" class="zk-preset-btn" data-preset="100">100</button>
                    <button type="button" class="zk-preset-btn" data-preset="500">500</button>
                    <button type="button" class="zk-preset-btn" data-preset="1000">1000</button>
                    <button type="button" class="zk-preset-btn" data-preset="5000">5000</button>
                </div>
            </div>

            <div class="zk-stats-grid">
                <div class="zk-stat-card">
                    <div class="zk-stat-label">THIS MONTH</div>
                    <div class="zk-stat-value" id="duroodMonthDisplay" title="{{ number_format((int) $duroodMonth) }}">{{ $formatDuroodCount($duroodMonth) }}</div>
                </div>
                <div class="zk-stat-card">
                    <div class="zk-stat-label">ALL TIME</div>
                    <div class="zk-stat-value" id="duroodAllTimeDisplay" title="{{ number_format((int) $duroodAllTime) }}">{{ $formatDuroodCount($duroodAllTime) }}</div>
                </div>
            </div>
        </div>

    </div>

    {{-- Desktop / Laptop Companion Sanctuary Sidebar (Visible on >= 992px viewports) --}}
    <aside class="zk-desktop-side" aria-label="Zikr Progress & Rewards">
        <div class="zk-side-card">
            <div class="zk-side-eyebrow">AL-TAQWA Sanctuary</div>
            <h2 class="zk-side-title">Daily Zikr &amp; Durood Progress</h2>
            <p class="zk-side-sub">
                Track your daily remembrance and Salawat recitations live. Counts save automatically as you tap or submit batches.
            </p>

            <div class="zk-side-metrics">
                <div class="zk-side-metric">
                    <div class="zk-side-metric-val" id="tasbeehAllTimeDisplayDesktop">{{ (int) $tasbeehTotal }}</div>
                    <div class="zk-side-metric-lbl">Tasbeeh Total</div>
                </div>
                <div class="zk-side-metric">
                    <div class="zk-side-metric-val" id="duroodTodayDisplayDesktop">{{ $formatDuroodCount($duroodToday) }}</div>
                    <div class="zk-side-metric-lbl">Durood Today</div>
                </div>
                <div class="zk-side-metric">
                    <div class="zk-side-metric-val" id="duroodAllTimeDisplayDesktop">{{ $formatDuroodCount($duroodAllTime) }}</div>
                    <div class="zk-side-metric-lbl">Durood All Time</div>
                </div>
            </div>
        </div>

        <div class="zk-side-card">
            <div class="zk-side-eyebrow">Taqwa Coins Rewards</div>
            <div class="zk-side-coins-box">
                <div>
                    @auth
                        <div style="font-size: 0.78rem; color: #B4D0C4;">Your Wallet Balance</div>
                        <div style="font-size: 1.35rem; font-weight: 800; color: #FFFFFF;" id="desktopWalletCoins">
                            {{ number_format((int) $userCoins) }} <span style="color: #DFBA6B; font-size: 0.9rem;">Coins</span>
                        </div>
                    @else
                        <div style="font-size: 0.85rem; font-weight: 700; color: #FFFFFF;">Earn +10 Coins per 100 Zikr</div>
                        <div style="font-size: 0.76rem; color: #B4D0C4;">Sign in as a student to collect daily rewards</div>
                    @endauth
                </div>
                @include('partials.coin_icon', ['size' => 34])
            </div>
            <p class="zk-side-sub" style="margin: 12px 0 0; font-size: 0.8rem;">
                Students earn <strong>10 Taqwa Coins</strong> for every 100 Zikr or Durood logged (up to 100 Coins per day), redeemable on courses &amp; the Digital Store.
            </p>
            <a href="{{ route('storefront.leaderboard') }}" class="zk-side-cta">
                View Taqwa Coins Leaderboard ↗
            </a>
        </div>
    </aside>
    </div>
</section>

<div id="zkToast" class="zk-toast" role="status" aria-live="polite"></div>

<script>
var zikrRevealObserver = null;

function initializeZikrReveal() {
    var revealTargets = document.querySelectorAll(".zikr-shell-card, .zk-desktop-side .zk-side-card");
    var prefersReducedMotion = window.matchMedia &&
        window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (!revealTargets.length || prefersReducedMotion || !("IntersectionObserver" in window)) {
        return;
    }

    if (zikrRevealObserver) {
        zikrRevealObserver.disconnect();
    }

    var sideCardIndex = 0;
    revealTargets.forEach(function (card) {
        card.classList.add("zk-scroll-reveal");
        card.classList.remove("zk-in-view");
        card.classList.remove("zk-reveal-ready");

        if (card.classList.contains("zk-side-card")) {
            card.style.setProperty("--zk-reveal-delay", (sideCardIndex * 120) + "ms");
            sideCardIndex++;
        }

        card.getBoundingClientRect();
    });

    window.requestAnimationFrame(function () {
        revealTargets.forEach(function (card) {
            card.classList.add("zk-reveal-ready");
        });

        window.requestAnimationFrame(function () {
            zikrRevealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    entry.target.classList.toggle("zk-in-view", entry.isIntersecting);
                });
            }, { threshold: 0.1 });

            revealTargets.forEach(function (card) {
                zikrRevealObserver.observe(card);
            });
        });
    });
}

window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        initializeZikrReveal();
    }
});

document.addEventListener("DOMContentLoaded", function () {
    initializeZikrReveal();

    var submitUrl = "{{ route('storefront.zikr_submit') }}";
    var csrfToken = "{{ csrf_token() }}";

    var sessionCount = 0;
    var limitTarget = 0; // 0 = No limit
    var currentZikr = "subhanallah";
    var unsavedCount = 0;
    var persistedTasbeehTotal = {{ (int) $tasbeehTotal }};
    var syncTimer = null;
    var toastTimer = null;

    var tabButtons = document.querySelectorAll(".zk-tab-btn");
    var panels = document.querySelectorAll(".zk-panel");
    var phraseBtns = document.querySelectorAll("#zkPhraseGrid .zk-pill");
    var limitBtns = document.querySelectorAll("#zkLimitsRow .zk-pill");
    var arabicDisplay = document.getElementById("zikrArabicDisplay");
    var sessionCountEl = document.getElementById("sessionCount");
    var tasbeehTotalEl = document.getElementById("tasbeehAllTimeDisplay");
    var tapBtn = document.getElementById("tasbeehTapBtn");
    var resetBtn = document.getElementById("resetTasbeehBtn");
    var duroodInput = document.getElementById("duroodInput");
    var duroodSubmitBtn = document.getElementById("duroodSubmitBtn");
    var duroodTodayEl = document.getElementById("duroodTodayDisplay");
    var duroodMonthEl = document.getElementById("duroodMonthDisplay");
    var duroodAllTimeEl = document.getElementById("duroodAllTimeDisplay");
    var presetBtns = document.querySelectorAll(".zk-preset-btn");
    var toastEl = document.getElementById("zkToast");

    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add("show");
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toastEl.classList.remove("show");
        }, 2500);
    }

    function formatDuroodCount(num) {
        var n = parseInt(num, 10) || 0;
        if (n >= 100000) {
            var lVal = Math.floor((n / 100000) * 10) / 10;
            return (lVal % 1 === 0 ? lVal.toFixed(0) : lVal.toFixed(1)) + "L";
        }
        if (n >= 1000) {
            var kVal = Math.floor((n / 1000) * 10) / 10;
            return (kVal % 1 === 0 ? kVal.toFixed(0) : kVal.toFixed(1)) + "K";
        }
        return String(n);
    }

    function updateTasbeehDisplay() {
        var totalVal = persistedTasbeehTotal + unsavedCount;
        sessionCountEl.textContent = sessionCount;
        tasbeehTotalEl.textContent = totalVal;
        var deskTasbeeh = document.getElementById("tasbeehAllTimeDisplayDesktop");
        if (deskTasbeeh) deskTasbeeh.textContent = totalVal;
    }

    // Tab switching
    tabButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            var targetTab = btn.getAttribute("data-zk-tab");
            tabButtons.forEach(function (b) {
                var active = b.getAttribute("data-zk-tab") === targetTab;
                b.classList.toggle("active", active);
                b.setAttribute("aria-selected", active ? "true" : "false");
            });
            panels.forEach(function (p) {
                p.classList.toggle("active", p.id === "zk-panel-" + targetTab);
            });
            if (window.history && window.history.replaceState) {
                var url = new URL(window.location.href);
                url.searchParams.set("tab", targetTab);
                window.history.replaceState({}, "", url.toString());
            }
        });
    });

    function syncZikrWithServer(overrideZikr, overrideCount, callback) {
        var zikrKey = overrideZikr || currentZikr;
        var countToSend = typeof overrideCount === "number" ? overrideCount : unsavedCount;
        if (countToSend <= 0) {
            if (callback) callback(null);
            return;
        }
        if (typeof overrideCount !== "number") {
            unsavedCount = 0;
        }

        fetch(submitUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify({
                zikr_type: zikrKey,
                count: countToSend
            })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data && data.success) {
                if (typeof data.tasbeeh_all_time === "number") {
                    persistedTasbeehTotal = data.tasbeeh_all_time;
                    updateTasbeehDisplay();
                }
                if (typeof data.durood_today === "number" && duroodTodayEl) {
                    var formattedToday = formatDuroodCount(data.durood_today);
                    duroodTodayEl.textContent = formattedToday;
                    duroodTodayEl.setAttribute("title", data.durood_today.toLocaleString());
                    var deskToday = document.getElementById("duroodTodayDisplayDesktop");
                    if (deskToday) deskToday.textContent = formattedToday;
                }
                if (typeof data.durood_month === "number" && duroodMonthEl) {
                    duroodMonthEl.textContent = formatDuroodCount(data.durood_month);
                    duroodMonthEl.setAttribute("title", data.durood_month.toLocaleString());
                }
                if (typeof data.durood_all_time === "number" && duroodAllTimeEl) {
                    var formattedAll = formatDuroodCount(data.durood_all_time);
                    duroodAllTimeEl.textContent = formattedAll;
                    duroodAllTimeEl.setAttribute("title", data.durood_all_time.toLocaleString());
                    var deskAll = document.getElementById("duroodAllTimeDisplayDesktop");
                    if (deskAll) deskAll.textContent = formattedAll;
                }
                if (typeof data.coins_balance === "number") {
                    var deskCoins = document.getElementById("desktopWalletCoins");
                    if (deskCoins) {
                        deskCoins.innerHTML = data.coins_balance.toLocaleString() + ' <span style="color: #DFBA6B; font-size: 0.9rem;">Coins</span>';
                    }
                }
            }
            if (callback) callback(data);
        })
        .catch(function () {
            if (callback) callback(null);
        });
    }

    // Tasbeeh tap
    function handleTap() {
        sessionCount++;
        unsavedCount++;
        updateTasbeehDisplay();

        if (navigator.vibrate) {
            navigator.vibrate(20);
        }

        if (limitTarget > 0 && sessionCount === limitTarget) {
            if (navigator.vibrate) navigator.vibrate([40, 30, 40]);
            showToast("SubhanAllah! Completed " + limitTarget + " count.");
        }

        clearTimeout(syncTimer);
        syncTimer = setTimeout(function () {
            syncZikrWithServer();
        }, 1200);
    }

    tapBtn.addEventListener("click", handleTap);
    tapBtn.addEventListener("keydown", function (e) {
        if (e.key === " " || e.key === "Enter") {
            e.preventDefault();
            handleTap();
        }
    });

    // Phrase switching
    phraseBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
            if (unsavedCount > 0) {
                syncZikrWithServer(currentZikr, unsavedCount);
                unsavedCount = 0;
            }
            phraseBtns.forEach(function (b) { b.classList.remove("active"); });
            btn.classList.add("active");
            currentZikr = btn.getAttribute("data-zikr");
            arabicDisplay.textContent = btn.getAttribute("data-arabic");
        });
    });

    // Target Limit Pills
    limitBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
            limitBtns.forEach(function (b) { b.classList.remove("active"); });
            btn.classList.add("active");
            limitTarget = parseInt(btn.getAttribute("data-limit"), 10) || 0;
        });
    });

    // Reset Circle
    resetBtn.addEventListener("click", function () {
        if (unsavedCount > 0) {
            syncZikrWithServer();
        }
        sessionCount = 0;
        updateTasbeehDisplay();
    });

    // Durood Preset Pills
    presetBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
            presetBtns.forEach(function (b) { b.classList.remove("selected"); });
            btn.classList.add("selected");
            duroodInput.value = btn.getAttribute("data-preset");
            duroodInput.focus();
        });
    });

    // Durood Manual Submit
    function submitDuroodBatch() {
        var val = parseInt(duroodInput.value, 10);
        if (!val || val < 1) {
            showToast("Please enter a valid number of Durood Shareef.");
            duroodInput.focus();
            return;
        }
        duroodSubmitBtn.disabled = true;
        duroodSubmitBtn.textContent = "Saving...";

        syncZikrWithServer("durood_sharif", val, function (data) {
            duroodSubmitBtn.disabled = false;
            duroodSubmitBtn.textContent = "Submit";
            if (data && data.success) {
                duroodInput.value = "";
                presetBtns.forEach(function (b) { b.classList.remove("selected"); });
                var msg = "MashaAllah! " + val + " Durood Shareef recorded.";
                if (data.coins_earned > 0) {
                    msg += " +" + data.coins_earned + " Coins earned!";
                }
                showToast(msg);
            } else {
                showToast("Could not save right now. Please try again.");
            }
        });
    }

    duroodSubmitBtn.addEventListener("click", submitDuroodBatch);
    duroodInput.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            submitDuroodBatch();
        }
    });

    updateTasbeehDisplay();
});
</script>

@endsection
