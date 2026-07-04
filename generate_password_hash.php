<?php
/**
 * Run this once in your browser (e.g. yoursite.com/generate_password_hash.php)
 * to create a secure hash for a teacher password, if you're using USE_DB_AUTH = true
 * in config.php. Then run the printed SQL in phpMyAdmin, and DELETE this file
 * from your server afterwards for security.
 */
$password = $_GET['password'] ?? '';
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Password Hash Generator</title>
<style>body{font-family:sans-serif;max-width:600px;margin:40px auto;padding:0 20px;}
input{padding:8px;width:250px;} button{padding:8px 16px;}
pre{background:#f4f4f4;padding:12px;border-radius:6px;white-space:pre-wrap;word-break:break-all;}</style>
</head><body>
<h2>Teacher Password Hash Generator</h2>
<form method="GET">
    <input type="text" name="password" placeholder="Enter a new password" value="<?= htmlspecialchars($password) ?>" required>
    <button type="submit">Generate Hash</button>
</form>
<?php if ($password): ?>
    <p>Hash for "<strong><?= htmlspecialchars($password) ?></strong>":</p>
    <pre><?= password_hash($password, PASSWORD_DEFAULT) ?></pre>
    <p>Run this in phpMyAdmin (SQL tab):</p>
    <pre>UPDATE teacher_accounts SET password_hash = '<?= password_hash($password, PASSWORD_DEFAULT) ?>' WHERE username = 'teacher';</pre>
    <p style="color:#b00;"><strong>Delete this file from your server once you're done.</strong></p>
<?php endif; ?>
</body></html>
