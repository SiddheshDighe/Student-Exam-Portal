<?php
require 'config.php';
require_login();
$title = 'Instructions';
include 'header.php';
?>
<h2>Welcome, <?= h($_SESSION['username']) ?></h2>
<ul class="rules">
  <li>This is a timed test with <b><?= EXAM_QUESTIONS ?></b> multiple-choice questions.</li>
  <li>You have <b><?= EXAM_SECONDS ?> seconds</b>. The test submits automatically when time is up.</li>
  <li>1 mark for each correct answer. No negative marking.</li>
  <li>You can move between questions with Previous / Next before submitting.</li>
</ul>
<form method="post" action="exam.php">
  <input type="hidden" name="start" value="1">
  <button class="btn">START</button>
</form>
<?php include 'footer.php'; ?>
