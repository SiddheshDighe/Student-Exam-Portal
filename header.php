<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title ?? 'Online Exam') ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="bar">
  <span class="brand">Online Exam System</span>
  <?php if (!empty($_SESSION['user_id'])): ?>
    <span class="who"><?= h($_SESSION['username']) ?> · <a href="logout.php">Logout</a></span>
  <?php endif; ?>
</header>
<main class="card">
