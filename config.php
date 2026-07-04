<?php
/**
 * =========================================================
 * BSHS Computing Online Exam — Configuration
 * Edit the values below to match your hosting/cPanel setup.
 * =========================================================
 */

// ---- Database credentials (get these from your host, e.g. cPanel > MySQL Databases) ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'bshs_exam_system');
define('DB_USER', 'root');
define('DB_PASS', "");

// ---- Exam settings ----
define('EXAM_TITLE', 'Bisease Senoir School Computing — Networking Test');
define('EXAM_DURATION_MINUTES', 45);      // exam auto-closes after this many minutes
define('MAX_VIOLATIONS', 3);              // tab-switches/fullscreen-exits allowed before auto-submit
define('QUESTIONS_PER_STUDENT', 30);      // how many of the 49 questions each student gets (randomised)
define('SHUFFLE_OPTIONS', true);          // shuffle A/B/C/D order per student too

// ---- Classes offered at BSHS ----
// Edit this list to match your actual class names.
// A results table is auto-created for each one on first use.
$BSHS_CLASSES = [
    'SHS 1A', 'SHS 1B', 'SHS 1S',
    'SHS 2A', 'SHS 2B', 'SHS 2S',
    'SHS 3A', 'SHS 3B', 'SHS 3S',
];

// ---- Teacher/admin login ----
// Simple option: hard-code credentials here (fastest to set up).
// More secure option: use the teacher_accounts DB table instead
// (see teacher/login.php — set USE_DB_AUTH to true below).
define('USE_DB_AUTH', false);
define('TEACHER_USERNAME', 'teacher');
define('TEACHER_PASSWORD', '8727'); // change this immediately after upload

// ---- Session ----
// Random secret used to sign the session; change this to any random string.
define('SESSION_SECRET', 'change-this-to-a-long-random-string');

date_default_timezone_set('Africa/Accra');
