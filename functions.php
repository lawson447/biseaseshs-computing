<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/questions.php';

/** Turn a class name like "SHS 2 Science A" into a safe table name results_shs_2_science_a */
function class_to_table(string $className): string {
    $slug = strtolower(trim($className));
    $slug = preg_replace('/[^a-z0-9]+/', '_', $slug);
    $slug = trim($slug, '_');
    return 'results_' . $slug;
}

/** Create the results table for a class if it doesn't already exist */
function ensure_class_table(string $className): string {
    $table = class_to_table($className);
    $db = get_db();
    $sql = "CREATE TABLE IF NOT EXISTS `$table` (
        id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        student_name    VARCHAR(150) NOT NULL,
        class_name      VARCHAR(100) NOT NULL,
        score           INT UNSIGNED NOT NULL,
        total_questions INT UNSIGNED NOT NULL,
        percentage      DECIMAL(5,2) NOT NULL,
        answers_json    TEXT NOT NULL,
        violations      INT UNSIGNED DEFAULT 0,
        auto_submitted  TINYINT(1) DEFAULT 0,
        started_at      DATETIME NOT NULL,
        submitted_at    DATETIME NOT NULL,
        ip_address      VARCHAR(45),
        UNIQUE KEY unique_student (student_name)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $db->query($sql);
    return $table;
}

/** Normalise a name for duplicate-checking: lowercase, single spaces, trimmed */
function normalise_name(string $name): string {
    $name = trim(preg_replace('/\s+/', ' ', $name));
    return mb_strtolower($name);
}

/**
 * Returns the existing result row for this student in this class, or null.
 * This is the ONE-ATTEMPT enforcement — tied to student identity (name+class)
 * in the database, so switching devices or clearing browser data does not
 * grant a second attempt.
 */
function get_existing_attempt(string $className, string $studentName): ?array {
    $table = ensure_class_table($className);
    $db = get_db();
    $normalised = normalise_name($studentName);

    $stmt = $db->prepare("SELECT * FROM `$table` WHERE LOWER(TRIM(student_name)) = ? LIMIT 1");
    $stmt->bind_param('s', $normalised);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

/**
 * Build a randomised exam paper for one student:
 * - picks QUESTIONS_PER_STUDENT questions at random from the bank
 * - shuffles the order of those questions
 * - shuffles the order of each question's options (if enabled)
 * Returns two arrays:
 *   'public'  -> safe to send to the browser (no correct answers)
 *   'answerKey' -> kept server-side in the session, maps question id to correct option index (post-shuffle)
 */
function build_exam_paper(): array {
    $bank = get_question_bank();
    shuffle($bank);
    $count = min(QUESTIONS_PER_STUDENT, count($bank));
    $selected = array_slice($bank, 0, $count);

    $public = [];
    $answerKey = [];

    foreach ($selected as $q) {
        $options = $q['options'];
        $correctText = $options[$q['correct']];

        if (SHUFFLE_OPTIONS) {
            shuffle($options);
        }
        $newCorrectIndex = array_search($correctText, $options, true);

        $public[] = [
            'id' => $q['id'],
            'q' => $q['q'],
            'options' => $options,
        ];
        $answerKey[$q['id']] = $newCorrectIndex;
    }

    return ['public' => $public, 'answerKey' => $answerKey];
}

/**
 * Grade submitted answers against the session's answer key.
 * $submitted is an array like [questionId => selectedOptionIndex, ...]
 */
function grade_paper(array $answerKey, array $submitted): array {
    $score = 0;
    $total = count($answerKey);
    $detail = [];

    foreach ($answerKey as $qId => $correctIndex) {
        $selected = $submitted[$qId] ?? null;
        $isCorrect = ($selected !== null && (int)$selected === (int)$correctIndex);
        if ($isCorrect) $score++;
        $detail[$qId] = [
            'selected' => $selected,
            'correct' => $correctIndex,
            'isCorrect' => $isCorrect,
        ];
    }

    return ['score' => $score, 'total' => $total, 'detail' => $detail];
}

/** Save a completed attempt into the class's results table */
function save_result(string $className, string $studentName, int $score, int $total,
                      array $answersDetail, int $violations, bool $autoSubmitted,
                      string $startedAt): bool {
    $table = ensure_class_table($className);
    $db = get_db();

    $percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0;
    $answersJson = json_encode($answersDetail);
    $submittedAt = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $autoSubmittedInt = $autoSubmitted ? 1 : 0;

    $stmt = $db->prepare("INSERT INTO `$table`
        (student_name, class_name, score, total_questions, percentage, answers_json, violations, auto_submitted, started_at, submitted_at, ip_address)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('ssiidsiisss',
        $studentName, $className, $score, $total, $percentage,
        $answersJson, $violations, $autoSubmittedInt, $startedAt, $submittedAt, $ip
    );

    try {
        $ok = $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        // Most likely a duplicate (race condition: two tabs submitting at once)
        $ok = false;
    }
    $stmt->close();
    return $ok;
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
