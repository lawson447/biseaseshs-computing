(function () {
    'use strict';

    const questions = EXAM_DATA.questions;
    const answers = {}; // { questionId: selectedIndex }
    let violations = 0;
    let submitted = false;
    let timerInterval = null;
    let remaining = EXAM_DATA.remainingSeconds;

    const el = (id) => document.getElementById(id);

    // ---------------------------------------------------------
    // Render questions
    // ---------------------------------------------------------
    function renderQuestions() {
        const container = el('questions-container');
        const frag = document.createDocumentFragment();

        questions.forEach((q, idx) => {
            const card = document.createElement('div');
            card.className = 'question-card';
            card.dataset.qid = q.id;

            const qTitle = document.createElement('div');
            qTitle.className = 'question-title';
            qTitle.textContent = `${idx + 1}. ${q.q}`;
            card.appendChild(qTitle);

            const optWrap = document.createElement('div');
            optWrap.className = 'options-wrap';

            q.options.forEach((optText, optIdx) => {
                const label = document.createElement('label');
                label.className = 'option-label';

                const input = document.createElement('input');
                input.type = 'radio';
                input.name = `q_${q.id}`;
                input.value = optIdx;
                input.addEventListener('change', () => {
                    answers[q.id] = optIdx;
                    updateProgress();
                    highlightSelected(card, optIdx);
                });

                const span = document.createElement('span');
                span.className = 'option-text';
                span.textContent = optText;

                label.appendChild(input);
                label.appendChild(span);
                optWrap.appendChild(label);
            });

            card.appendChild(optWrap);
            frag.appendChild(card);
        });

        container.appendChild(frag);
        updateProgress();
    }

    function highlightSelected(card, selectedIdx) {
        const labels = card.querySelectorAll('.option-label');
        labels.forEach((lab, i) => {
            lab.classList.toggle('selected', i === selectedIdx);
        });
    }

    function updateProgress() {
        const answeredCount = Object.keys(answers).length;
        const total = questions.length;
        el('answered-count').textContent = `${answeredCount} of ${total} answered`;
        const pct = total > 0 ? (answeredCount / total) * 100 : 0;
        el('progress-bar-inner').style.width = pct + '%';
    }

    // ---------------------------------------------------------
    // Timer
    // ---------------------------------------------------------
    function formatTime(secs) {
        const m = Math.floor(secs / 60).toString().padStart(2, '0');
        const s = Math.floor(secs % 60).toString().padStart(2, '0');
        return `${m}:${s}`;
    }

    function startTimer() {
        updateTimerDisplay();
        timerInterval = setInterval(() => {
            remaining--;
            updateTimerDisplay();
            if (remaining <= 0) {
                clearInterval(timerInterval);
                doSubmit(true, 'Time is up — your exam was submitted automatically.');
            } else if (remaining === 60) {
                showBanner('One minute remaining!', 'warn');
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        const t = el('timer');
        t.textContent = formatTime(Math.max(0, remaining));
        t.classList.toggle('timer-danger', remaining <= 60);
    }

    // ---------------------------------------------------------
    // Anti-cheat
    // ---------------------------------------------------------
    function showBanner(msg, type) {
        const banner = el('alert-banner');
        banner.textContent = msg;
        banner.className = 'alert-banner show ' + (type || '');
        clearTimeout(showBanner._t);
        showBanner._t = setTimeout(() => { banner.classList.remove('show'); }, 4000);
    }

    function registerViolation(reason) {
        if (submitted) return;
        violations++;
        el('violation-badge').style.display = 'inline-flex';
        el('violation-count').textContent = violations;

        if (violations >= EXAM_DATA.maxViolations) {
            doSubmit(true, `Your exam was auto-submitted after repeated violations (${reason}).`);
        } else {
            showBanner(`Warning ${violations}/${EXAM_DATA.maxViolations}: ${reason}. Further violations will auto-submit your exam.`, 'warn');
        }
    }

    function attachAntiCheat() {
        // Tab switch / minimise detection
        document.addEventListener('visibilitychange', () => {
            if (document.hidden && !submitted) {
                registerViolation('you switched tabs or minimised the window');
            }
        });

        // Window blur (e.g. alt-tab) as a secondary signal
        window.addEventListener('blur', () => {
            if (!submitted && document.hidden === false) {
                // Only count if not already caught by visibilitychange (avoid double count on some browsers)
            }
        });

        // Fullscreen exit detection
        document.addEventListener('fullscreenchange', () => {
            if (!document.fullscreenElement && !submitted && examStarted) {
                registerViolation('you exited full-screen mode');
            }
        });

        // Block common devtools / copy shortcuts
        document.addEventListener('keydown', (e) => {
            const blockedKeys = ['F12'];
            const blockedCombo =
                (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key.toUpperCase())) ||
                (e.ctrlKey && ['u', 'U', 's', 'S', 'p', 'P'].includes(e.key)) ||
                blockedKeys.includes(e.key);
            if (blockedCombo) {
                e.preventDefault();
                showBanner('That shortcut is disabled during the exam.', 'warn');
            }
        });

        // Block copy/cut/paste to discourage sharing questions
        ['copy', 'cut', 'paste'].forEach(evt => {
            document.addEventListener(evt, (e) => e.preventDefault());
        });

        // Warn before closing/refreshing the tab
        window.addEventListener('beforeunload', (e) => {
            if (!submitted) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    }

    // ---------------------------------------------------------
    // Submission
    // ---------------------------------------------------------
    async function doSubmit(auto, message) {
        if (submitted) return;
        submitted = true;
        clearInterval(timerInterval);

        el('submit-btn').disabled = true;
        el('submit-btn').textContent = 'Submitting...';

        if (document.fullscreenElement) {
            try { await document.exitFullscreen(); } catch (e) {}
        }

        try {
            const res = await fetch('api/submit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ answers, violations, auto_submitted: auto })
            });
            const json = await res.json();
            showResult(json, message);
        } catch (err) {
            showResult({ status: 'error', message: 'Could not reach the server. If you have internet access, please tell your teacher immediately — do not retake the exam without confirming your submission status.' }, message);
        }
    }

    function showResult(json, autoMessage) {
        el('exam-wrapper').style.display = 'none';
        el('result-view').style.display = 'flex';

        if (json.status === 'ok') {
            el('result-heading').textContent = 'Exam Submitted Successfully';
            el('result-sub').textContent = `Well done, ${EXAM_DATA.studentName}! Here is your result.`;
            el('result-score').textContent = `${json.score}/${json.total}`;
            el('result-percent').textContent = `${json.percentage}%`;
            el('result-note').textContent = autoMessage || 'Your result has been recorded and sent to your Computing teacher.';
        } else {
            el('result-heading').textContent = 'Submission Issue';
            el('result-sub').textContent = json.message || 'Something went wrong while submitting.';
            el('result-score').textContent = '—';
            el('result-percent').textContent = '';
            el('result-note').textContent = 'Please inform your Computing teacher right away.';
        }
    }

    // ---------------------------------------------------------
    // Confirm modal for manual submit
    // ---------------------------------------------------------
    function openConfirm() {
        const total = questions.length;
        const answeredCount = Object.keys(answers).length;
        el('confirm-body').textContent = answeredCount < total
            ? `You have answered ${answeredCount} of ${total} questions. Submit anyway?`
            : 'You have answered all questions. Submit your exam now?';
        el('confirm-modal').style.display = 'flex';
    }

    // ---------------------------------------------------------
    // Boot
    // ---------------------------------------------------------
    let examStarted = false;

    function boot() {
        renderQuestions();
        attachAntiCheat();

        el('begin-btn').addEventListener('click', async () => {
            try {
                if (document.documentElement.requestFullscreen) {
                    await document.documentElement.requestFullscreen();
                }
            } catch (e) {
                // Fullscreen may be blocked on some devices — continue anyway
            }
            el('fullscreen-gate').style.display = 'none';
            el('exam-wrapper').style.display = 'block';
            examStarted = true;
            startTimer();
        });

        el('submit-btn').addEventListener('click', openConfirm);
        el('confirm-cancel').addEventListener('click', () => {
            el('confirm-modal').style.display = 'none';
        });
        el('confirm-ok').addEventListener('click', () => {
            el('confirm-modal').style.display = 'none';
            doSubmit(false, null);
        });
    }

    document.addEventListener('DOMContentLoaded', boot);
})();
