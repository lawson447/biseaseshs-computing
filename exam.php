<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
session_start();

if (empty($_SESSION['exam']) || !empty($_SESSION['exam']['submitted'])) {
    header('Location: index.php');
    exit;
}

$exam = $_SESSION['exam'];
$questionsJson = json_encode($exam['questions_public']);
$remainingSeconds = max(0, (EXAM_DURATION_MINUTES * 60) - (time() - $exam['start_ts']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>Exam In Progress — BSHS</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="exam-body" oncontextmenu="return false;">

<div id="fullscreen-gate" class="fullscreen-gate">
    <div class="gate-card">
        <div class="school-badge">BSHS</div>
        <h2>Ready to begin, <?= h($exam['student_name']) ?>?</h2>
        <p><?= (int)count($exam['questions_public']) ?> questions &middot; <?= (int)EXAM_DURATION_MINUTES ?> minutes &middot; <?= h($exam['class_name']) ?></p>
        <p class="note">Clicking "Begin" will switch to full-screen mode and start your timer. Do not switch tabs or exit full-screen once the exam starts.</p>
        <button id="begin-btn" class="btn-primary">Begin Exam</button>
    </div>
</div>

<div id="exam-wrapper" style="display:none;">
    <header class="exam-header">
        <div class="exam-header-left">
            <span class="school-badge small">BSHS</span>
            <div>
                <strong><?= h($exam['student_name']) ?></strong>
                <div class="muted"><?= h($exam['class_name']) ?></div>
            </div>
        </div>
        <div class="exam-header-right">
            <div id="violation-badge" class="violation-badge" style="display:none;">Warnings: <span id="violation-count">0</span>/<?= (int)MAX_VIOLATIONS ?></div>
            <div id="timer" class="timer">--:--</div>
        </div>
    </header>

    <div id="alert-banner" class="alert-banner" style="display:none;"></div>

    <main class="exam-main">
        <div id="progress-bar-outer"><div id="progress-bar-inner"></div></div>
        <div id="questions-container"></div>
    </main>

    <footer class="exam-footer">
        <div id="answered-count">0 of 0 answered</div>
        <button id="submit-btn" class="btn-primary">Submit Exam</button>
    </footer>
</div>

<div id="result-view" class="entry-wrap" style="display:none;">
    <div class="entry-card result-card">
        <div class="school-badge">BSHS</div>
        <h1 id="result-heading">Exam Submitted</h1>
        <p class="subtitle" id="result-sub"></p>
        <div class="score-circle">
            <span class="score-number" id="result-score">-/-</span>
            <span class="score-percent" id="result-percent">-%</span>
        </div>
        <p class="note" id="result-note"></p>
    </div>
</div>

<div id="confirm-modal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <h3 id="confirm-title">Submit Exam?</h3>
        <p id="confirm-body">You still have unanswered questions. Submit anyway?</p>
        <div class="modal-actions">
            <button id="confirm-cancel" class="btn-secondary">Cancel</button>
            <button id="confirm-ok" class="btn-primary">Yes, Submit</button>
        </div>
    </div>
</div>

<script>
const EXAM_DATA = {
    questions: <?= $questionsJson ?>,
    remainingSeconds: <?= (int)$remainingSeconds ?>,
    maxViolations: <?= (int)MAX_VIOLATIONS ?>,
    studentName: <?= json_encode($exam['student_name']) ?>,
    className: <?= json_encode($exam['class_name']) ?>
};
</script>
<script src="assets/exam.js"></script>
</body>
</html>
