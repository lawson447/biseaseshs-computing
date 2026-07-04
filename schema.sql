-- ============================================================
-- Bisease Senior High School (BSHS) — Computing Online Exam
-- Database Schema
-- Import this file once via phpMyAdmin or the mysql CLI:
--   mysql -u YOUR_USER -p < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS bshs_exam_system
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE bshs_exam_system;

-- ------------------------------------------------------------
-- One results table PER CLASS is created automatically the
-- first time that class is used (see includes/functions.php,
-- function ensure_class_table()). Each table follows this
-- exact structure. You do NOT need to create these by hand —
-- this block is here only so you can see/inspect the shape,
-- and as a manual fallback if you'd rather pre-create them.
-- Table names are auto-derived from the class name, e.g.
-- "SHS 2 Science A" -> results_shs_2_science_a
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS results_template_example (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_name    VARCHAR(150) NOT NULL,
    class_name      VARCHAR(100) NOT NULL,
    score           INT UNSIGNED NOT NULL,
    total_questions INT UNSIGNED NOT NULL,
    percentage      DECIMAL(5,2) NOT NULL,
    answers_json    TEXT NOT NULL,          -- full record of what the student picked, for review
    violations      INT UNSIGNED DEFAULT 0, -- tab-switch / fullscreen-exit count
    auto_submitted  TINYINT(1) DEFAULT 0,   -- 1 if time ran out or violations forced submission
    started_at      DATETIME NOT NULL,
    submitted_at    DATETIME NOT NULL,
    ip_address      VARCHAR(45),
    UNIQUE KEY unique_student (student_name, class_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Teacher/admin login (single account by default — see
-- teacher/login.php). Password is hashed, never stored plain.
-- Default login created below: username "teacher",
-- password "ChangeMe123!" — CHANGE THIS after first login,
-- or just edit the values in config.php instead of using DB auth.
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS teacher_accounts (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name     VARCHAR(150),
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password hash below corresponds to "ChangeMe123!"
-- Generated with PHP: password_hash("ChangeMe123!", PASSWORD_DEFAULT)
INSERT IGNORE INTO teacher_accounts (username, password_hash, full_name)
VALUES ('teacher', '$2y$10$examplehashPLEASEREGENERATE00000000000000000000000000', 'Nana Lawson');

-- IMPORTANT: The hash above is a PLACEHOLDER and will not work.
-- Run generate_password_hash.php once (included in this package)
-- to create a real hash, then UPDATE teacher_accounts SET
-- password_hash = 'the-real-hash' WHERE username = 'teacher';
