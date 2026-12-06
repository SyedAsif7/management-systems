<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageHeaderTitle }} — {{ $courseSubtitle }} | AL-Taqwa Institute</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background: linear-gradient(180deg, #06392B 0%, #04241A 100%);
            color: #FFFFFF;
            font-family: 'Outfit', system-ui, -apple-system, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        /* Header Bar (< Class Test with gold hairline border) */
        .ct-topbar {
            background: #063D2E;
            border-bottom: 1.5px solid #C9A35A;
            padding: 13px 18px;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .ct-topbar-inner {
            max-width: 680px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .ct-back-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: background 0.15s ease;
        }
        .ct-back-btn:hover {
            background: rgba(255, 255, 255, 0.16);
        }
        .ct-header-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0;
        }

        /* Workspace */
        .ct-main {
            max-width: 680px;
            margin: 0 auto;
            padding: 18px 16px 104px;
        }
        .ct-subtitle {
            color: #9BB8AC;
            font-size: 0.90rem;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .ct-progress-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }
        .ct-question-count {
            font-size: 0.96rem;
            font-weight: 700;
            color: #FFFFFF;
        }
        .ct-timer-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #D8ECE4;
            font-variant-numeric: tabular-nums;
        }
        .ct-timer-pill.low {
            background: rgba(220, 38, 38, 0.22);
            border-color: rgba(248, 113, 113, 0.55);
            color: #FECACA;
        }

        .ct-progress-track {
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            overflow: hidden;
            margin-bottom: 22px;
        }
        .ct-progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #10B981 0%, #DFBA6B 100%);
            transition: width 0.25s ease;
        }

        /* Question Card */
        .ct-question-card {
            background: #073628;
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 14px;
            padding: 20px 18px;
            font-size: 1.08rem;
            font-weight: 700;
            line-height: 1.45;
            color: #FFFFFF;
            margin-bottom: 16px;
        }

        /* Option Cards */
        .ct-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .ct-option-btn {
            width: 100%;
            background: #073628;
            border: 1.5px solid rgba(255, 255, 255, 0.10);
            border-radius: 12px;
            padding: 15px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            text-align: left;
            color: #F8FAFC;
            font-family: inherit;
            font-size: 0.98rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .ct-option-btn:hover {
            border-color: rgba(201, 163, 90, 0.55);
            background: #0A4030;
        }
        .ct-option-btn.selected {
            background: rgba(15, 122, 67, 0.35);
            border-color: #C9A35A;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }
        .ct-option-letter {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #B8D0C6;
            font-size: 0.80rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.16s ease;
        }
        .ct-option-btn.selected .ct-option-letter {
            background: #C9A35A;
            border-color: #C9A35A;
            color: #052E22;
            font-weight: 700;
        }
        .ct-option-text {
            flex: 1;
            line-height: 1.35;
        }

        /* Fixed Bottom Footer Bar */
        .ct-footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(4, 36, 26, 0) 0%, rgba(4, 36, 26, 0.96) 28%, #04241A 100%);
            padding: 16px 16px calc(16px + env(safe-area-inset-bottom, 0px));
            z-index: 25;
        }
        .ct-footer-inner {
            max-width: 680px;
            margin: 0 auto;
            display: flex;
            gap: 12px;
        }
        .ct-btn {
            flex: 1;
            border: none;
            border-radius: 12px;
            padding: 13px 16px;
            font-family: inherit;
            font-size: 0.97rem;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            transition: all 0.16s ease;
        }
        .ct-btn-prev {
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.22);
        }
        .ct-btn-prev:disabled {
            background: #8B9B95;
            color: #54645F;
            border-color: transparent;
            cursor: not-allowed;
        }
        .ct-btn-next {
            background: #0B6B46;
            color: #FFFFFF;
            border-bottom: 2.5px solid #C9A35A;
        }
        .ct-btn-next:hover {
            background: #0F7E53;
        }
        .ct-btn-next:disabled {
            opacity: 0.7;
            cursor: wait;
        }

        /* Leave Test Confirmation Dialog (matching Screenshot 4) */
        .ct-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(2, 18, 13, 0.74);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 100;
        }
        .ct-modal-backdrop.open {
            display: flex;
        }
        .ct-modal-box {
            background: #0C4233;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 18px;
            padding: 24px 20px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 20px 44px rgba(0, 0, 0, 0.5);
            text-align: center;
        }
        .ct-modal-msg {
            font-size: 1.02rem;
            font-weight: 600;
            line-height: 1.48;
            color: #FFFFFF;
            margin: 0 0 20px;
        }
        .ct-modal-actions {
            display: flex;
            gap: 12px;
        }
        .ct-btn-wapas {
            flex: 1;
            background: #FFFFFF;
            color: #C68B2C;
            border: none;
            border-radius: 12px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 0.94rem;
            font-weight: 700;
            cursor: pointer;
        }
        .ct-btn-leave {
            flex: 1;
            background: #0B6B46;
            color: #FFFFFF;
            border: none;
            border-bottom: 2.5px solid #C9A35A;
            border-radius: 12px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 0.94rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* Result Screen */
        .ct-result-card {
            display: none;
            background: #0B4031;
            border: 1px solid #C9A35A;
            border-radius: 18px;
            padding: 24px 20px;
        }
        .ct-result-card.visible {
            display: block;
        }
        .ct-score-ring {
            width: 96px;
            height: 96px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: rgba(201, 163, 90, 0.16);
            border: 3px solid #C9A35A;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .ct-score-main {
            font-size: 1.55rem;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.1;
        }
        .ct-score-pct {
            font-size: 0.78rem;
            color: #F3D17A;
            font-weight: 700;
        }
        .ct-review-list {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .ct-review-item {
            background: #073326;
            border-radius: 12px;
            padding: 13px 14px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .ct-review-item.correct {
            border-left: 4px solid #10B981;
        }
        .ct-review-item.wrong {
            border-left: 4px solid #EF4444;
        }
    </style>
</head>
<body>

<div class="ct-topbar">
    <div class="ct-topbar-inner">
        <button type="button" id="ctBackTrigger" class="ct-back-btn" aria-label="Back to Live Classes">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </button>
        <h1 class="ct-header-title">{{ $pageHeaderTitle }}</h1>
    </div>
</div>

<div class="ct-main">
    <div class="ct-subtitle">{{ $courseSubtitle }}</div>

    {{-- Active Quiz View --}}
    <div id="ctQuizStage">
        <div class="ct-progress-meta">
            <div class="ct-question-count" id="ctQuestionCounter">Question 1 of {{ count($questions) }}</div>
            <div class="ct-timer-pill" id="ctTimerPill">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span id="ctTimerText">{{ sprintf('%02d:00', $durationMinutes) }}</span>
            </div>
        </div>

        <div class="ct-progress-track">
            <div class="ct-progress-fill" id="ctProgressFill" style="width: {{ count($questions) > 0 ? round(100 / count($questions)) : 100 }}%;"></div>
        </div>

        <div class="ct-question-card" id="ctQuestionText">
            {{ $questions[0]['question'] ?? '' }}
        </div>

        <div class="ct-options" id="ctOptionsContainer">
            @foreach(($questions[0]['options'] ?? []) as $optIdx => $optLabel)
                <button type="button" class="ct-option-btn" data-option-index="{{ $optIdx }}">
                    <span class="ct-option-letter">{{ chr(65 + $optIdx) }}</span>
                    <span class="ct-option-text">{{ $optLabel }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Result View --}}
    <div id="ctResultCard" class="ct-result-card">
        <div style="text-align: center;">
            <div class="ct-score-ring">
                <span class="ct-score-main" id="ctScoreMain">0/0</span>
                <span class="ct-score-pct" id="ctScorePct">0%</span>
            </div>
            <h2 style="margin: 0 0 6px; font-size: 1.25rem;">Test Complete!</h2>
            <p style="margin: 0; color: #B8D0C6; font-size: 0.88rem;" id="ctResultSub">Aapka Class Test record kar liya gaya hai.</p>
        </div>

        <div class="ct-review-list" id="ctReviewList"></div>

        <div style="display: flex; gap: 12px; margin-top: 22px;">
            <button type="button" id="ctRetakeBtn" class="ct-btn ct-btn-prev">Retake Test</button>
            <a href="{{ $backUrl }}" class="ct-btn ct-btn-next" style="text-decoration: none;">Back to Classes</a>
        </div>
    </div>
</div>

{{-- Fixed Bottom Footer --}}
<div class="ct-footer" id="ctFooterBar">
    <div class="ct-footer-inner">
        <button type="button" id="ctPrevBtn" class="ct-btn ct-btn-prev" disabled>Previous</button>
        <button type="button" id="ctNextBtn" class="ct-btn ct-btn-next">Next</button>
    </div>
</div>

{{-- Leave Confirmation Modal --}}
<div class="ct-modal-backdrop" id="ctLeaveModal" role="dialog" aria-modal="true" aria-labelledby="ctLeaveMsg">
    <div class="ct-modal-box">
        <p class="ct-modal-msg" id="ctLeaveMsg">Test beech mein chhod dein? Aapke jawab save nahi honge.</p>
        <div class="ct-modal-actions">
            <button type="button" id="ctWapasBtn" class="ct-btn-wapas">Wapas</button>
            <a href="{{ $backUrl }}" id="ctConfirmLeaveBtn" class="ct-btn-leave">Chhod dein</a>
        </div>
    </div>
</div>

<script>
(function () {
    var questions = @json($questions);
    var totalSeconds = {{ (int) $durationMinutes * 60 }};
    var submitUrl = @json($submitUrl);
    var backUrl = @json($backUrl);
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    var currentIndex = 0;
    var answers = {};
    var isSubmitted = false;
    var remainingSeconds = totalSeconds;
    var timerInterval = null;

    var quizStageEl = document.getElementById('ctQuizStage');
    var footerBarEl = document.getElementById('ctFooterBar');
    var resultCardEl = document.getElementById('ctResultCard');
    var counterEl = document.getElementById('ctQuestionCounter');
    var progressFillEl = document.getElementById('ctProgressFill');
    var questionTextEl = document.getElementById('ctQuestionText');
    var optionsContainerEl = document.getElementById('ctOptionsContainer');
    var prevBtnEl = document.getElementById('ctPrevBtn');
    var nextBtnEl = document.getElementById('ctNextBtn');
    var timerTextEl = document.getElementById('ctTimerText');
    var timerPillEl = document.getElementById('ctTimerPill');
    var leaveModalEl = document.getElementById('ctLeaveModal');

    function formatClock(sec) {
        var m = Math.floor(sec / 60);
        var s = sec % 60;
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    }

    function startTimer() {
        clearInterval(timerInterval);
        remainingSeconds = totalSeconds;
        timerTextEl.textContent = formatClock(remainingSeconds);
        timerPillEl.classList.remove('low');
        timerInterval = setInterval(function () {
            if (isSubmitted) {
                clearInterval(timerInterval);
                return;
            }
            remainingSeconds = Math.max(0, remainingSeconds - 1);
            timerTextEl.textContent = formatClock(remainingSeconds);
            if (remainingSeconds <= 60) {
                timerPillEl.classList.add('low');
            }
            if (remainingSeconds === 0) {
                clearInterval(timerInterval);
                submitTest();
            }
        }, 1000);
    }

    function renderQuestion() {
        var q = questions[currentIndex];
        var total = questions.length;
        counterEl.textContent = 'Question ' + (currentIndex + 1) + ' of ' + total;
        progressFillEl.style.width = Math.round(((currentIndex + 1) / total) * 100) + '%';
        questionTextEl.textContent = q.question;

        optionsContainerEl.innerHTML = '';
        q.options.forEach(function (optLabel, idx) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ct-option-btn' + (answers[currentIndex] === idx ? ' selected' : '');
            btn.setAttribute('data-option-index', idx);

            var letterSpan = document.createElement('span');
            letterSpan.className = 'ct-option-letter';
            letterSpan.textContent = String.fromCharCode(65 + idx);

            var textSpan = document.createElement('span');
            textSpan.className = 'ct-option-text';
            textSpan.textContent = optLabel;

            btn.appendChild(letterSpan);
            btn.appendChild(textSpan);
            btn.addEventListener('click', function () {
                answers[currentIndex] = idx;
                renderQuestion();
            });
            optionsContainerEl.appendChild(btn);
        });

        prevBtnEl.disabled = currentIndex === 0;
        nextBtnEl.textContent = currentIndex === total - 1 ? 'Submit Test' : 'Next';
    }

    function renderResults(data) {
        isSubmitted = true;
        clearInterval(timerInterval);
        quizStageEl.style.display = 'none';
        footerBarEl.style.display = 'none';
        resultCardEl.classList.add('visible');

        document.getElementById('ctScoreMain').textContent = data.score + '/' + data.total;
        document.getElementById('ctScorePct').textContent = data.percentage + '%';

        var listEl = document.getElementById('ctReviewList');
        listEl.innerHTML = '';
        (data.breakdown || []).forEach(function (item, idx) {
            var row = document.createElement('div');
            row.className = 'ct-review-item ' + (item.is_correct ? 'correct' : 'wrong');

            var title = document.createElement('div');
            title.style.fontWeight = '700';
            title.style.fontSize = '0.92rem';
            title.style.marginBottom = '4px';
            title.textContent = (idx + 1) + '. ' + item.question;

            var meta = document.createElement('div');
            meta.style.fontSize = '0.82rem';
            meta.style.color = '#B8D0C6';
            var chosenText = item.chosen_index !== null && item.options[item.chosen_index] !== undefined
                ? item.options[item.chosen_index]
                : 'Not answered';
            var correctText = item.options[item.correct_index] || '';
            meta.textContent = 'Your answer: ' + chosenText + (item.is_correct ? ' ✓' : ' · Correct: ' + correctText);

            row.appendChild(title);
            row.appendChild(meta);
            listEl.appendChild(row);
        });
    }

    function submitTest() {
        nextBtnEl.disabled = true;
        nextBtnEl.textContent = 'Submitting...';

        fetch(submitUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ answers: answers })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            nextBtnEl.disabled = false;
            renderResults(data);
        })
        .catch(function () {
            nextBtnEl.disabled = false;
            nextBtnEl.textContent = 'Submit Test';
        });
    }

    prevBtnEl.addEventListener('click', function () {
        if (currentIndex > 0) {
            currentIndex--;
            renderQuestion();
        }
    });

    nextBtnEl.addEventListener('click', function () {
        if (currentIndex < questions.length - 1) {
            currentIndex++;
            renderQuestion();
        } else {
            submitTest();
        }
    });

    document.getElementById('ctBackTrigger').addEventListener('click', function () {
        if (isSubmitted) {
            window.location.href = backUrl;
            return;
        }
        leaveModalEl.classList.add('open');
    });

    document.getElementById('ctWapasBtn').addEventListener('click', function () {
        leaveModalEl.classList.remove('open');
    });

    document.getElementById('ctRetakeBtn').addEventListener('click', function () {
        currentIndex = 0;
        answers = {};
        isSubmitted = false;
        resultCardEl.classList.remove('visible');
        quizStageEl.style.display = 'block';
        footerBarEl.style.display = 'block';
        renderQuestion();
        startTimer();
    });

    renderQuestion();
    startTimer();
})();
</script>
</body>
</html>
