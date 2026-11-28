<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
    $st->execute([trim($_POST['username'] ?? '')]);
    $user = $st->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: instructions.php'); exit;
    }
    $error = 'Invalid username or password.';
}
$title = 'Login';
include 'header.php';
?>
<h2>Please login to begin the test</h2>
<?php if (isset($_GET['registered'])): ?><p class="msg ok">Account created. You can login now.</p><?php endif; ?>
<?php if ($error): ?><p class="msg err"><?= h($error) ?></p><?php endif; ?>
<form method="post">
  <label>Username <input name="username" required autofocus></label>
  <label>Password <input type="password" name="password" required></label>
  <button class="btn">Login</button>
</form>
<p class="small">New here? <a href="register.php">Create an account</a></p>
<?php include 'footer.php'; ?>
