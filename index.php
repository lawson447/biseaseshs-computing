<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
session_start();
// Clear any previous exam session so a fresh entry always starts clean
unset($_SESSION['exam']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>BSHS Computing Online Exam</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="entry-body">
<div class="entry-wrap">
    <div class="entry-card">
        <div class="entry-header">
            <div class="school-badge">BSHS</div>
            <h1>Bisease Senior High School</h1>
            <p class="subtitle"><?= h(EXAM_TITLE) ?></p>
        </div>

        <div id="entry-alert" class="alert alert-error" style="display:none;"></div>

        <form id="entry-form" autocomplete="off">
            <div class="field">
                <label for="student_name">Full Name</label>
                <input type="text" id="student_name" name="student_name" placeholder="e.g. Kwame Owusu" required minlength="3" maxlength="150">
            </div>

            <div class="field">
                <label for="class_name">Class</label>
                <select id="class_name" name="class_name" required>
                    <option value="" disabled selected>Select your class</option>
                    <?php foreach ($BSHS_CLASSES as $cls): ?>
                        <option value="<?= h($cls) ?>"><?= h($cls) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="exam-rules">
                <h3>Before you begin</h3>
                <ul>
                    <li>You get <strong>ONE attempt only</strong>, tied to your name — not your device.</li>
                    <li>The exam lasts <strong><?= (int)EXAM_DURATION_MINUTES ?> minutes</strong> and auto-submits when time is up.</li>
                    <li>Switching tabs, minimising the browser, or exiting full-screen is logged and may auto-submit your exam.</li>
                    <li>Make sure you have a stable internet connection before starting.</li>
                    <li>Enter your name exactly as it appears on the class register.</li>
                </ul>
            </div>

            <button type="submit" class="btn-primary" id="start-btn">Start Exam</button>
        </form>
    </div>
    <p class="footer-note">Computing Department &middot; Bisease Senior High School</p>
</div>

<script>
document.getElementById('entry-form').addEventListener('submit', async function(e){
    e.preventDefault();
    const btn = document.getElementById('start-btn');
    const alertBox = document.getElementById('entry-alert');
    alertBox.style.display = 'none';
    btn.disabled = true;
    btn.textContent = 'Checking...';

    const data = {
        student_name: document.getElementById('student_name').value.trim(),
        class_name: document.getElementById('class_name').value
    };

    try {
        const res = await fetch('start_exam.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify(data)
        });
        const json = await res.json();

        if (json.status === 'ok') {
            window.location.href = 'exam.php';
        } else if (json.status === 'already_submitted') {
            window.location.href = 'already_submitted.php';
        } else {
            alertBox.textContent = json.message || 'Something went wrong. Please try again.';
            alertBox.style.display = 'block';
            btn.disabled = false;
            btn.textContent = 'Start Exam';
        }
    } catch (err) {
        alertBox.textContent = 'Could not connect to the server. Please check your internet connection and try again.';
        alertBox.style.display = 'block';
        btn.disabled = false;
        btn.textContent = 'Start Exam';
    }
});
</script>
</body>
</html>
