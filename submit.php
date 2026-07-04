<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['exam']) || !empty($_SESSION['exam']['submitted'])) {
    echo json_encode(['status' => 'error', 'message' => 'No active exam session found.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$answers = $input['answers'] ?? [];          // { questionId: selectedIndex }
$violations = (int)($input['violations'] ?? 0);
$autoSubmitted = (bool)($input['auto_submitted'] ?? false);

// normalise keys to int
$submitted = [];
foreach ($answers as $qId => $sel) {
    $submitted[(int)$qId] = ($sel === null || $sel === '') ? null : (int)$sel;
}

$exam = $_SESSION['exam'];
$answerKey = $exam['answer_key']; // [questionId => correctIndex]

$graded = grade_paper($answerKey, $submitted);

$saved = save_result(
    $exam['class_name'],
    $exam['student_name'],
    $graded['score'],
    $graded['total'],
    $graded['detail'],
    $violations,
    $autoSubmitted,
    $exam['started_at']
);

if (!$saved) {
    // Likely a duplicate submission (already attempted) — do not leak a second score.
    echo json_encode(['status' => 'error', 'message' => 'This attempt could not be recorded — you may have already submitted.']);
    exit;
}

// Mark session as submitted so this student can't get a fresh paper again this session
$_SESSION['exam']['submitted'] = true;

$percentage = $graded['total'] > 0 ? round(($graded['score'] / $graded['total']) * 100, 2) : 0;

echo json_encode([
    'status' => 'ok',
    'score' => $graded['score'],
    'total' => $graded['total'],
    'percentage' => $percentage,
    'auto_submitted' => $autoSubmitted,
]);
