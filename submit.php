<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['exam'])) {
    header('Location: instructions.php'); exit;
}

$exam = $_SESSION['exam'];
unset($_SESSION['exam']);                 // one submission per exam

$given = $_POST['answers'] ?? [];
$in = implode(',', array_fill(0, count($exam['ids']), '?'));
$st = db()->prepare("SELECT id, correct FROM questions WHERE id IN ($in)");
$st->execute($exam['ids']);

$score = 0;
$late = time() > $exam['end'] + 10;       // 10 s grace for network delay
if (!$late) {
    foreach ($st->fetchAll() as $row) {
        if (isset($given[$row['id']]) && (int)$given[$row['id']] === (int)$row['correct']) { $score++; }
    }
}

$total = count($exam['ids']);
db()->prepare('INSERT INTO results (user_id, score, total) VALUES (?, ?, ?)')
    ->execute([$_SESSION['user_id'], $score, $total]);

$_SESSION['last_result'] = ['score' => $score, 'total' => $total, 'late' => $late];
header('Location: result.php');
