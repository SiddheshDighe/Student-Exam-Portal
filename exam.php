<?php
require 'config.php';
require_login();

// Start a new exam (from instructions page)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start'])) {
    $ids = db()->query('SELECT id FROM questions ORDER BY RAND() LIMIT ' . (int)EXAM_QUESTIONS)
               ->fetchAll(PDO::FETCH_COLUMN);
    if (!$ids) { exit('No questions in the database. Import database.sql first.'); }
    $_SESSION['exam'] = ['ids' => $ids, 'end' => time() + EXAM_SECONDS];
    header('Location: exam.php'); exit;   // avoid re-start on refresh
}

if (empty($_SESSION['exam'])) { header('Location: instructions.php'); exit; }

$exam = $_SESSION['exam'];
$remaining = max(0, $exam['end'] - time());

// Fetch questions WITHOUT the correct answer, keep the stored random order
$in = implode(',', array_fill(0, count($exam['ids']), '?'));
$st = db()->prepare("SELECT id, question, choice1, choice2, choice3, choice4 FROM questions WHERE id IN ($in)");
$st->execute($exam['ids']);
$byId = [];
foreach ($st->fetchAll() as $q) { $byId[$q['id']] = $q; }
$questions = [];
foreach ($exam['ids'] as $id) {
    if (isset($byId[$id])) {
        $q = $byId[$id];
        $questions[] = ['id' => (int)$q['id'], 'q' => $q['question'],
                        'c' => [$q['choice1'], $q['choice2'], $q['choice3'], $q['choice4']]];
    }
}
$title = 'Exam';
include 'header.php';
?>
<div class="topline">
  <span id="progress"></span>
  <span class="timer">Time left: <b id="timer">--:--</b></span>
</div>

<div id="box">
  <h3 id="qtext"></h3>
  <div id="choices"></div>
</div>

<div class="nav" id="dots"></div>

<div class="actions">
  <button class="btn ghost" id="prev" type="button">Previous</button>
  <button class="btn ghost" id="next" type="button">Next</button>
  <button class="btn" id="finish" type="button">Submit</button>
</div>

<form id="sub" method="post" action="submit.php"></form>

<script>
const questions = <?= json_encode($questions, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
let remaining = <?= (int)$remaining ?>;
const answers = {};          // question id -> 1..4
let i = 0, submitted = false;

function render() {
  const q = questions[i];
  document.getElementById('progress').textContent = 'Question ' + (i + 1) + ' of ' + questions.length;
  document.getElementById('qtext').textContent = q.q;
  const box = document.getElementById('choices');
  box.innerHTML = '';
  q.c.forEach((text, k) => {
    const label = document.createElement('label');
    label.className = 'choice' + (answers[q.id] === k + 1 ? ' picked' : '');
    const r = document.createElement('input');
    r.type = 'radio'; r.name = 'c'; r.checked = answers[q.id] === k + 1;
    r.onchange = () => { answers[q.id] = k + 1; render(); };
    label.append(r, ' ' + text);
    box.appendChild(label);
  });
  document.getElementById('prev').disabled = i === 0;
  document.getElementById('next').disabled = i === questions.length - 1;
  const dots = document.getElementById('dots');
  dots.innerHTML = '';
  questions.forEach((qq, n) => {
    const b = document.createElement('button');
    b.type = 'button'; b.textContent = n + 1;
    b.className = 'dot' + (n === i ? ' now' : '') + (answers[qq.id] ? ' done' : '');
    b.onclick = () => { i = n; render(); };
    dots.appendChild(b);
  });
}

function tick() {
  const m = String(Math.floor(remaining / 60)).padStart(2, '0');
  const s = String(remaining % 60).padStart(2, '0');
  document.getElementById('timer').textContent = m + ':' + s;
  if (remaining <= 0) { send(); return; }
  remaining--;
}

function send() {
  if (submitted) return;
  submitted = true;
  const f = document.getElementById('sub');
  for (const id in answers) {
    const inp = document.createElement('input');
    inp.type = 'hidden'; inp.name = 'answers[' + id + ']'; inp.value = answers[id];
    f.appendChild(inp);
  }
  f.submit();
}

document.getElementById('prev').onclick = () => { if (i > 0) { i--; render(); } };
document.getElementById('next').onclick = () => { if (i < questions.length - 1) { i++; render(); } };
document.getElementById('finish').onclick = () => {
  const left = questions.filter(q => !answers[q.id]).length;
  if (left === 0 || confirm(left + ' question(s) unanswered. Submit anyway?')) send();
};

render(); tick(); setInterval(tick, 1000);
</script>
<?php include 'footer.php'; ?>
