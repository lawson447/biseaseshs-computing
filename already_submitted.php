<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
session_start();

$result = $_SESSION['prior_result'] ?? null;
if (!$result) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Already Submitted — BSHS Exam</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="entry-body">
<div class="entry-wrap">
    <div class="entry-card result-card">
        <div class="school-badge">BSHS</div>
        <h1>Attempt Already Recorded</h1>
        <p class="subtitle">You have already completed this exam, <?= h($result['student_name']) ?>.</p>

        <div class="score-circle">
            <span class="score-number"><?= (int)$result['score'] ?>/<?= (int)$result['total_questions'] ?></span>
            <span class="score-percent"><?= h($result['percentage']) ?>%</span>
        </div>

        <table class="result-table">
            <tr><td>Class</td><td><?= h($result['class_name']) ?></td></tr>
            <tr><td>Submitted</td><td><?= h($result['submitted_at']) ?></td></tr>
        </table>

        <p class="note">Only one attempt is permitted per student. If you believe this is an error, please contact your Computing teacher.</p>
        <a href="index.php" class="btn-secondary">Back to Start</a>
    </div>
</div>
</body>
</html>
