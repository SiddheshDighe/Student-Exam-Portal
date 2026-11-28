<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $u)) {
        $error = 'Username must be 3-50 letters, numbers or underscores.';
    } elseif (strlen($p) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $st = db()->prepare('SELECT id FROM users WHERE username = ?');
        $st->execute([$u]);
        if ($st->fetch()) {
            $error = 'That username is already taken.';
        } else {
            db()->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)')
                ->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1'); exit;
        }
    }
}
$title = 'Register';
include 'header.php';
?>
<h2>Create account</h2>
<?php if ($error): ?><p class="msg err"><?= h($error) ?></p><?php endif; ?>
<form method="post">
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button class="btn">Register</button>
</form>
<p class="small">Already registered? <a href="login.php">Login</a></p>
<?php include 'footer.php'; ?>
