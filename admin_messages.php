<?php
session_start();
include 'db.php';

// Admin only: this page can write replies
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Save (or update / clear) a reply. The reply appears in the sender's profile.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_id'])) {
    $id = (int)$_POST['message_id'];
    $reply = trim($_POST['reply'] ?? '');
    if ($reply === '') {
        $stmt = $conn->prepare("UPDATE messages SET reply = NULL, replied_at = NULL WHERE id = ?");
        $stmt->bind_param("i", $id);
    } else {
        $stmt = $conn->prepare("UPDATE messages SET reply = ?, replied_at = NOW() WHERE id = ?");
        $stmt->bind_param("si", $reply, $id);
    }
    $stmt->execute();
    $show = ($_POST['show'] ?? '') === 'unreplied' ? '&show=unreplied' : '';
    header("Location: admin_messages.php?saved=" . $id . $show . "#m" . $id);
    exit;
}

$filter = ($_GET['show'] ?? '') === 'unreplied' ? 'unreplied' : 'all';
$where = $filter === 'unreplied' ? "WHERE m.reply IS NULL OR TRIM(m.reply) = ''" : '';
// Unreplied messages first, newest first.
// registered_id: the sender's account (linked by id, or by email for messages sent as a guest)
$rows = $conn->query("
    SELECT m.*, MAX(u.id) AS registered_id
    FROM messages m
    LEFT JOIN users u ON u.id = m.user_id OR (m.user_id IS NULL AND u.email = m.email)
    $where
    GROUP BY m.id
    ORDER BY (m.reply IS NULL OR TRIM(m.reply) = '') DESC, m.created_at DESC, m.id DESC
")->fetch_all(MYSQLI_ASSOC);
$pending = (int)$conn->query("SELECT COUNT(*) FROM messages WHERE reply IS NULL OR TRIM(reply) = ''")->fetch_row()[0];
$total = (int)$conn->query("SELECT COUNT(*) FROM messages")->fetch_row()[0];
$savedId = (int)($_GET['saved'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Messages | Outfit Clothing</title>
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

.msg-list {
  max-width: 900px;
  margin: 0 auto;
}

.msg-item {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
  padding: 20px 22px;
  margin-bottom: 18px;
  border-left: 5px solid #f59e0b;
  scroll-margin-top: 20px;
}

.msg-item.is-replied {
  border-left-color: #22c55e;
}

.msg-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  align-items: flex-start;
}

.msg-subject {
  font-weight: 600;
  font-size: 16px;
  margin: 0 0 6px;
}

.msg-meta {
  font-size: 13px;
  color: #777;
}

.msg-meta i {
  margin-right: 4px;
}

.msg-body {
  margin: 14px 0 0;
  padding: 12px 14px;
  border-radius: 10px;
  background: #f7f7fb;
  line-height: 1.6;
  white-space: pre-line;
}

.badge {
  flex-shrink: 0;
  font-size: 12px;
  font-weight: 600;
  padding: 4px 12px;
  border-radius: 20px;
}

.badge.pending { background: #fff4e5; color: #b45309; }
.badge.replied { background: #e8f7ee; color: #1e7b45; }

.reply-form {
  margin-top: 14px;
}

.reply-form label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 6px;
}

.reply-form textarea {
  width: 100%;
  min-height: 90px;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font: inherit;
  font-size: 14px;
  resize: vertical;
}

.reply-form textarea:focus {
  outline: none;
  border-color: #6a0dad;
}

.reply-actions {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 10px;
}

.reply-actions button {
  padding: 10px 22px;
  border: none;
  border-radius: 25px;
  background: #6a0dad;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
}

.reply-actions button:hover {
  background: #5a0bb5;
}

.reply-actions .mail-link {
  font-size: 13px;
  color: #6a0dad;
  font-weight: 600;
  text-decoration: none;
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

html[data-theme="dark"] .msg-item { background: #1e1e1e; box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5); }
html[data-theme="dark"] .msg-body { background: #262626; color: #e4e4e7; }
html[data-theme="dark"] .msg-meta,
html[data-theme="dark"] .subtitle,
html[data-theme="dark"] .empty { color: #a1a1aa; }
html[data-theme="dark"] .badge.pending { background: #3a2a10; color: #fbbf24; }
html[data-theme="dark"] .badge.replied { background: #12301f; color: #6ee7a0; }
html[data-theme="dark"] .saved { color: #6ee7a0; }
html[data-theme="dark"] .reply-actions .mail-link { color: #b98cf0; }
html[data-theme="dark"] .filters a { border-color: #b98cf0; color: #b98cf0; }
html[data-theme="dark"] .filters a.active,
html[data-theme="dark"] .filters a:hover { background: #6a0dad; border-color: #6a0dad; color: #fff; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="css/admin-theme.css?v=6" rel="stylesheet" type="text/css">
<script src="js/site.js?v=6"></script>
</head>
<body>

<h2>Customer Messages</h2>
<p class="subtitle"><?= $pending ?> of <?= $total ?> message<?= $total === 1 ? '' : 's' ?> waiting for a reply. Replies appear in the customer's profile.</p>

<div class="filters">
  <a href="admin_messages.php" class="<?= $filter === 'all' ? 'active' : '' ?>">All (<?= $total ?>)</a>
  <a href="admin_messages.php?show=unreplied" class="<?= $filter === 'unreplied' ? 'active' : '' ?>">Needs reply (<?= $pending ?>)</a>
</div>

<div class="msg-list">
  <?php if (!$rows): ?>
    <p class="empty"><?= $filter === 'unreplied' ? 'All caught up: every message has a reply.' : 'No messages yet.' ?></p>
  <?php endif; ?>

  <?php foreach ($rows as $row): $hasReply = trim((string)$row['reply']) !== ''; $id = (int)$row['id']; ?>
  <div class="msg-item<?= $hasReply ? ' is-replied' : '' ?>" id="m<?= $id ?>">
    <div class="msg-head">
      <div>
        <p class="msg-subject"><?= htmlspecialchars($row['subject']) ?></p>
        <div class="msg-meta">
          <i class="fa fa-user"></i><?= htmlspecialchars($row['name']) ?>
          &nbsp;&middot;&nbsp; <i class="fa fa-envelope"></i><?= htmlspecialchars($row['email']) ?>
          &nbsp;&middot;&nbsp; <i class="fa fa-clock"></i><?= htmlspecialchars(date('d M Y, g:i A', strtotime($row['created_at']))) ?>
          <?php if (empty($row['registered_id'])): ?>&nbsp;&middot;&nbsp; <em>guest (reply by email; it won't appear in a profile)</em><?php endif; ?>
        </div>
      </div>
      <span class="badge <?= $hasReply ? 'replied' : 'pending' ?>"><?= $hasReply ? 'Replied' : 'Needs reply' ?></span>
    </div>

    <p class="msg-body"><?= htmlspecialchars($row['message']) ?></p>

    <form class="reply-form" method="POST" action="admin_messages.php">
      <input type="hidden" name="message_id" value="<?= $id ?>">
      <input type="hidden" name="show" value="<?= $filter ?>">
      <label for="reply<?= $id ?>"><?= $hasReply ? 'Your reply (edit to update)' : 'Write a reply' ?></label>
      <textarea id="reply<?= $id ?>" name="reply" placeholder="Type your reply to <?= htmlspecialchars($row['name']) ?>..."><?= htmlspecialchars((string)$row['reply']) ?></textarea>
      <div class="reply-actions">
        <button type="submit"><?= $hasReply ? 'Update Reply' : 'Send Reply' ?></button>
        <a class="mail-link" href="mailto:<?= htmlspecialchars(rawurlencode($row['email'])) ?>?subject=<?= htmlspecialchars(rawurlencode('Re: ' . $row['subject'])) ?>"><i class="fa fa-paper-plane"></i> Reply by email</a>
        <?php if ($savedId === $id): ?>
          <span class="saved"><i class="fa fa-circle-check"></i> Saved<?= empty($row['registered_id']) ? '' : ' &mdash; the customer can now see it in their profile' ?></span>
        <?php endif; ?>
      </div>
    </form>
  </div>
  <?php endforeach; ?>

  <a href="admin_dashboard.html" class="back-link">&larr; Back to Dashboard</a>
</div>

</body>
</html>
