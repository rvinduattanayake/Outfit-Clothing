<?php
session_start();
include 'db.php';

// Admin only: this page can write answers
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Save (or update / clear) an answer. The answer appears in that user's profile.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['faq_id'])) {
    $id = (int)$_POST['faq_id'];
    $answer = trim($_POST['answer'] ?? '');
    $answer = $answer === '' ? null : $answer;
    $stmt = $conn->prepare("UPDATE faq SET answer = ? WHERE id = ?");
    $stmt->bind_param("si", $answer, $id);
    $stmt->execute();
    header("Location: faq.php?saved=" . $id . "#q" . $id);
    exit;
}

$filter = $_GET['show'] ?? 'all';
$where = $filter === 'unanswered' ? "WHERE answer IS NULL OR TRIM(answer) = ''" : '';
// Unanswered questions first, newest first
// registered_id: the asker's account (linked by id, or by email for questions asked before that link existed)
$rows = $conn->query("
    SELECT faq.*, u.id AS registered_id
    FROM faq
    LEFT JOIN users u ON u.id = faq.user_id OR (faq.user_id IS NULL AND u.email = faq.user_email)
    " . ($where ? str_replace('answer', 'faq.answer', $where) : '') . "
    ORDER BY (faq.answer IS NULL OR TRIM(faq.answer) = '') DESC, faq.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
$pending = (int)$conn->query("SELECT COUNT(*) FROM faq WHERE answer IS NULL OR TRIM(answer) = ''")->fetch_row()[0];
$savedId = (int)($_GET['saved'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FAQ Management | Outfit Clothing</title>
<style>
* { box-sizing: border-box; }

body {
  font-family: 'Poppins', Arial, sans-serif;
  background: #f4f6f9;
  margin: 0;
  padding: 30px;
  color: #333;
}

h2 {
  margin-bottom: 6px;
  color: #333;
  text-align: center;
}

.subtitle {
  text-align: center;
  color: #777;
  margin: 0 0 22px;
}

.filters {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 24px;
}

.filters a {
  padding: 8px 18px;
  border-radius: 20px;
  border: 2px solid #6a0dad;
  color: #6a0dad;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
}

.filters a.active,
.filters a:hover {
  background: #6a0dad;
  color: #fff;
}

.faq-list {
  max-width: 900px;
  margin: 0 auto;
}

.faq-item {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
  padding: 20px 22px;
  margin-bottom: 18px;
  border-left: 5px solid #f59e0b;
  scroll-margin-top: 20px;
}

.faq-item.is-answered {
  border-left-color: #22c55e;
}

.faq-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  align-items: flex-start;
}

.faq-q {
  font-weight: 600;
  font-size: 16px;
  margin: 0 0 6px;
}

.faq-meta {
  font-size: 13px;
  color: #777;
}

.faq-meta i {
  margin-right: 4px;
}

.badge {
  flex-shrink: 0;
  font-size: 12px;
  font-weight: 600;
  padding: 4px 12px;
  border-radius: 20px;
}

.badge.pending  { background: #fff4e5; color: #b45309; }
.badge.answered { background: #e8f7ee; color: #1e7b45; }

.answer-form {
  margin-top: 14px;
}

.answer-form label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 6px;
}

.answer-form textarea {
  width: 100%;
  min-height: 90px;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font: inherit;
  font-size: 14px;
  resize: vertical;
}

.answer-form textarea:focus {
  outline: none;
  border-color: #6a0dad;
}

.answer-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-top: 10px;
}

.answer-actions button {
  padding: 10px 22px;
  border: none;
  border-radius: 25px;
  background: #6a0dad;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
}

.answer-actions button:hover {
  background: #5a0bb5;
}

.saved {
  color: #1e7b45;
  font-size: 13px;
  font-weight: 600;
}

.empty {
  text-align: center;
  color: #777;
  padding: 30px;
}

.back-link {
  display: inline-block;
  padding: 12px 25px;
  background: #6a0dad;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  border-radius: 25px;
  margin-top: 10px;
}

.back-link:hover {
  background: #5a0bb5;
}

html[data-theme="dark"] .faq-item { background: #1e1e1e; box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5); }
html[data-theme="dark"] .faq-meta,
html[data-theme="dark"] .subtitle,
html[data-theme="dark"] .empty { color: #a1a1aa; }
html[data-theme="dark"] .badge.pending  { background: #3a2a10; color: #fbbf24; }
html[data-theme="dark"] .badge.answered { background: #12301f; color: #6ee7a0; }
html[data-theme="dark"] .saved { color: #6ee7a0; }
html[data-theme="dark"] .filters a { border-color: #b98cf0; color: #b98cf0; }
html[data-theme="dark"] .filters a.active,
html[data-theme="dark"] .filters a:hover { background: #6a0dad; border-color: #6a0dad; color: #fff; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="css/admin-theme.css?v=5" rel="stylesheet" type="text/css">
<script src="js/site.js?v=5"></script>
</head>
<body>

<h2>FAQ Management</h2>
<p class="subtitle"><?= $pending ?> question<?= $pending === 1 ? '' : 's' ?> waiting for an answer. Answers appear in the customer's profile.</p>

<div class="filters">
  <a href="faq.php" class="<?= $filter !== 'unanswered' ? 'active' : '' ?>">All</a>
  <a href="faq.php?show=unanswered" class="<?= $filter === 'unanswered' ? 'active' : '' ?>">Unanswered (<?= $pending ?>)</a>
</div>

<div class="faq-list">
  <?php if (!$rows): ?>
    <p class="empty">No questions here.</p>
  <?php endif; ?>

  <?php foreach ($rows as $row): $hasAnswer = trim((string)$row['answer']) !== ''; ?>
  <div class="faq-item<?= $hasAnswer ? ' is-answered' : '' ?>" id="q<?= (int)$row['id'] ?>">
    <div class="faq-head">
      <div>
        <p class="faq-q">Q: <?= htmlspecialchars($row['question']) ?></p>
        <div class="faq-meta">
          <i class="fa fa-user"></i><?= htmlspecialchars($row['user_name']) ?>
          &nbsp;&middot;&nbsp; <i class="fa fa-envelope"></i><?= htmlspecialchars($row['user_email']) ?>
          &nbsp;&middot;&nbsp; <i class="fa fa-clock"></i><?= htmlspecialchars(date('d M Y, g:i A', strtotime($row['created_at']))) ?>
          <?php if (empty($row['registered_id'])): ?>&nbsp;&middot;&nbsp; <em>guest (answer won't appear in a profile)</em><?php endif; ?>
        </div>
      </div>
      <span class="badge <?= $hasAnswer ? 'answered' : 'pending' ?>"><?= $hasAnswer ? 'Answered' : 'Needs answer' ?></span>
    </div>

    <form class="answer-form" method="POST" action="faq.php">
      <input type="hidden" name="faq_id" value="<?= (int)$row['id'] ?>">
      <label for="answer<?= (int)$row['id'] ?>"><?= $hasAnswer ? 'Your answer (edit to update)' : 'Write an answer' ?></label>
      <textarea id="answer<?= (int)$row['id'] ?>" name="answer" placeholder="Type your answer to <?= htmlspecialchars($row['user_name']) ?>..."><?= htmlspecialchars((string)$row['answer']) ?></textarea>
      <div class="answer-actions">
        <button type="submit"><?= $hasAnswer ? 'Update Answer' : 'Send Answer' ?></button>
        <?php if ($savedId === (int)$row['id']): ?>
          <span class="saved"><i class="fa fa-circle-check"></i> Saved &mdash; the customer can now see it in their profile</span>
        <?php endif; ?>
      </div>
    </form>
  </div>
  <?php endforeach; ?>

  <a href="admin_dashboard.html" class="back-link">&larr; Back</a>
</div>

</body>
</html>
