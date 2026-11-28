<?php
require 'config.php';
require_login();
$last = $_SESSION['last_result'] ?? null;

$st = db()->prepare('SELECT score, total, taken_at FROM results WHERE user_id = ? ORDER BY id DESC LIMIT 10');
$st->execute([$_SESSION['user_id']]);
$history = $st->fetchAll();

$title = 'Result';
include 'header.php';
?>
<?php if ($last): ?>
  <h2>Your test result</h2>
  <p class="big"><?= (int)$last['score'] ?> / <?= (int)$last['total'] ?></p>
  <?php if ($last['late']): ?><p class="msg err">Submitted after the time limit, so it was scored 0.</p><?php endif; ?>
  <p>Your result has been recorded.</p>
<?php endif; ?>

<h3>Your recent attempts</h3>
<table>
  <tr><th>Date</th><th>Score</th></tr>
  <?php foreach ($history as $r): ?>
    <tr><td><?= h($r['taken_at']) ?></td><td><?= (int)$r['score'] ?> / <?= (int)$r['total'] ?></td></tr>
  <?php endforeach; ?>
</table>
<p><a class="btn" href="instructions.php">Take again</a></p>
<?php include 'footer.php'; ?>
