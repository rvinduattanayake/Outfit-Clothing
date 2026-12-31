<?php
session_start();
include 'db.php';

// The admin login is not a row in the users table, so it gets its own profile view
$isAdmin = isset($_SESSION['admin']);

if (!$isAdmin && !isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$notice = null;
$error = null;
if ($isAdmin) {
  require 'admin_auth.php';
  switch ($_GET['password'] ?? '') {
    case 'changed':  $notice = 'Your password has been changed.'; break;
    case 'wrong':    $error = 'Your current password is not correct.'; break;
    case 'short':    $error = 'The new password must be at least 8 characters.'; break;
    case 'mismatch': $error = 'The new passwords do not match.'; break;
    case 'failed':   $error = 'The password could not be saved. Please try again.'; break;
  }
} else {
  $user_id = (int)$_SESSION['user_id'];

  $stmt = $conn->prepare("SELECT first_name, last_name, email, gender, age FROM users WHERE id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();

  if (!$user) {            // account no longer exists
    session_destroy();
    header("Location: login.php");
    exit;
  }

  // Order history, newest first
  $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC, id DESC");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $orderTotal = array_sum(array_column($orders, 'total'));

  // Questions this user asked (older ones were saved without a user id, so match those by email)
  $stmt = $conn->prepare("SELECT * FROM faq WHERE user_id = ? OR (user_id IS NULL AND user_email = ?) ORDER BY created_at DESC, id DESC");
  $stmt->bind_param("is", $user_id, $user['email']);
  $stmt->execute();
  $questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $answered = count(array_filter($questions, fn($q) => trim((string)$q['answer']) !== ''));

  // Messages sent from the Contact Us page (guest messages sent with the same email are included)
  $stmt = $conn->prepare("SELECT * FROM messages WHERE user_id = ? OR (user_id IS NULL AND email = ?) ORDER BY created_at DESC, id DESC");
  $stmt->bind_param("is", $user_id, $user['email']);
  $stmt->execute();
  $messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $replied = count(array_filter($messages, fn($m) => trim((string)$m['reply']) !== ''));

  $initials = strtoupper(mb_substr($user['first_name'], 0, 1) . mb_substr($user['last_name'], 0, 1));
  if (($_GET['order'] ?? '') === 'success')   $notice = 'Thank you! Your order has been placed. You can see it in your order history below.';
  if (($_GET['question'] ?? '') === 'sent')   $notice = 'Your question has been sent. We\'ll show our answer here as soon as we reply.';
  if (($_GET['message'] ?? '') === 'sent')    $notice = "Your message has been sent. Our reply will appear under My Messages.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isAdmin ? 'Admin Profile' : 'My Profile' ?> | Outfit Clothing</title>
  <link href="css/styles.css?v=6" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
    }

    .profile-page {
      max-width: 1100px;
      margin: 0 auto;
      padding: 100px 20px 60px;
    }

    .notice {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 18px;
      margin-bottom: 25px;
      border-radius: 12px;
      background: #e8f7ee;
      color: #1e7b45;
      font-weight: 500;
    }

    .panel {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
      padding: 28px;
      margin-bottom: 28px;
    }

    /* ---- Profile header ---- */
    .profile-head {
      display: flex;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
    }

    .avatar {
      width: 84px;
      height: 84px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 30px;
      font-weight: 700;
      color: #fff;
      background: linear-gradient(135deg, #ff6600, #6a0dad);
      flex-shrink: 0;
    }

    .profile-head h1 {
      font-family: 'Playfair Display', serif;
      font-size: 30px;
      margin: 0;
      text-align: left;
    }

    .profile-head .email {
      color: #666;
      margin-top: 4px;
    }

    .profile-meta {
      display: flex;
      gap: 18px;
      flex-wrap: wrap;
      margin-top: 10px;
      font-size: 14px;
      color: #555;
    }

    .profile-actions {
      margin-left: auto;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .pbtn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 11px 20px;
      border-radius: 30px;
      font-weight: 600;
      font-size: 14px;
      text-decoration: none;
      border: 2px solid transparent;
      cursor: pointer;
      transition: 0.25s;
    }

    .pbtn-primary { background: #ff6600; color: #fff; }
    .pbtn-primary:hover { background: #e65c00; }
    .pbtn-outline { border-color: #6a0dad; color: #6a0dad; background: transparent; }
    .pbtn-outline:hover { background: #6a0dad; color: #fff; }
    .pbtn-danger { border-color: #e53935; color: #e53935; background: transparent; }
    .pbtn-danger:hover { background: #e53935; color: #fff; }

    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 16px;
      margin-top: 24px;
    }

    .stat {
      padding: 16px;
      border-radius: 12px;
      background: #f7f7fb;
      text-align: center;
    }

    .stat strong {
      display: block;
      font-size: 24px;
    }

    .stat span {
      font-size: 13px;
      color: #777;
    }

    /* ---- Sections ---- */
    .panel h2 {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 22px;
      text-align: left;
      margin: 0 0 18px;
    }

    .panel h2 i {
      color: #6a0dad;
    }

    .empty {
      text-align: center;
      padding: 25px 10px;
      color: #777;
    }

    .empty i {
      display: block;
      font-size: 36px;
      color: #ccc;
      margin-bottom: 10px;
    }

    .empty a {
      color: #ff6600;
      font-weight: 600;
      text-decoration: none;
    }

    .table-wrap {
      overflow-x: auto;
    }

    .orders {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    .orders th {
      text-align: left;
      padding: 12px;
      background: #f4f1fa;
      color: #444;
      font-weight: 600;
    }

    .orders td {
      padding: 12px;
      border-bottom: 1px solid #eee;
    }

    .orders td.num,
    .orders th.num {
      text-align: right;
      white-space: nowrap;
    }

    .orders tfoot td {
      font-weight: 700;
      border-bottom: none;
    }

    .question {
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 16px 18px;
      margin-bottom: 14px;
    }

    .question-top {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      align-items: flex-start;
    }

    .question p.q {
      font-weight: 600;
      margin: 0;
    }

    .question .date {
      font-size: 12px;
      color: #888;
      margin-top: 4px;
    }

    .status {
      flex-shrink: 0;
      font-size: 12px;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 20px;
    }

    .status.answered { background: #e8f7ee; color: #1e7b45; }
    .status.waiting  { background: #fff4e5; color: #b45309; }

    .answer {
      margin-top: 12px;
      padding: 12px 14px;
      border-radius: 10px;
      background: #f4f1fa;
      border-left: 4px solid #6a0dad;
      line-height: 1.6;
    }

    .answer strong {
      display: block;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #6a0dad;
      margin-bottom: 4px;
    }

    .question .subject {
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #ff6600;
      margin-bottom: 4px;
    }

    .question p.msg {
      margin: 0;
      line-height: 1.6;
      white-space: pre-line;
    }

    .waiting-note {
      margin-top: 10px;
      font-size: 14px;
      color: #888;
      font-style: italic;
    }

    @media (max-width: 700px) {
      .profile-actions { margin-left: 0; }
    }

    .notice.error { background: #fdecea; color: #b3261e; }

    .password-form {
      display: grid;
      gap: 16px;
      max-width: 420px;
      justify-items: start;
    }

    .password-form label { width: 100%; font-size: 14px; font-weight: 600; }

    .password-form input[type="password"] {
      display: block;
      width: 100%;
      box-sizing: border-box;
      margin-top: 6px;
      padding: 11px 14px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font: inherit;
    }

    /* ---- Dark mode ---- */
    html[data-theme="dark"] .notice.error { background: #3b1513; color: #fca5a5; }
    html[data-theme="dark"] .password-form input[type="password"] { background: #262626; color: #e4e4e7; border-color: #3f3f46; }
    html[data-theme="dark"] body { background: #121212; }
    html[data-theme="dark"] .panel { background: #1e1e1e; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5); }
    html[data-theme="dark"] .profile-head .email,
    html[data-theme="dark"] .profile-meta,
    html[data-theme="dark"] .stat span,
    html[data-theme="dark"] .empty,
    html[data-theme="dark"] .question .date,
    html[data-theme="dark"] .waiting-note { color: #a1a1aa; }
    html[data-theme="dark"] .stat { background: #262626; }
    html[data-theme="dark"] .orders th { background: #2a2138; color: #e4e4e7; }
    html[data-theme="dark"] .orders td { border-color: #2e2e2e; }
    html[data-theme="dark"] .question { border-color: #2e2e2e; }
    html[data-theme="dark"] .answer { background: #2a2138; }
    html[data-theme="dark"] .answer strong,
    html[data-theme="dark"] .panel h2 i { color: #b98cf0; }
    html[data-theme="dark"] .pbtn-outline { border-color: #b98cf0; color: #b98cf0; }
    html[data-theme="dark"] .pbtn-outline:hover { background: #6a0dad; border-color: #6a0dad; color: #fff; }
    html[data-theme="dark"] .notice { background: #12301f; color: #6ee7a0; }
    html[data-theme="dark"] .status.answered { background: #12301f; color: #6ee7a0; }
    html[data-theme="dark"] .status.waiting { background: #3a2a10; color: #fbbf24; }
    html[data-theme="dark"] .question .subject { color: #ff8a3d; }
  </style>
  <script src="js/site.js?v=6"></script>
</head>
<body>

  <nav>
    <div class="logo">
      <span class="main">Outfit</span>
      <span class="sub">Clothing</span>
    </div>

    <ul class="nav-links" id="navLinks">
      <li><a href="index.php">Home</a></li>	
      <li><a href="men.php">Men</a></li>
      <li><a href="women.php">Women</a></li>
      <li><a href="kids.php">Kids</a></li>
      <li><a href="accessories.php">Accessories</a></li>
      <li><a href="offers.php">Offers</a></li>
    </ul>


    <div class="right-section">
      <div class="search-bar">
        <input type="text" placeholder="Search...">
        <i class="fa fa-search"></i>
      </div>
      <?= profile_nav_link() ?>
      <a href="cart.php"><i class="fa fa-shopping-cart"></i></a>
    </div>

    <i class="fa fa-bars menu-icon" id="menuIcon"></i>
  </nav>

<main class="profile-page">

  <?php if ($notice): ?>
  <div class="notice"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($notice) ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
  <div class="notice error"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($isAdmin): ?>
  <!-- Admin profile -->
  <section class="panel">
    <div class="profile-head">
      <div class="avatar"><i class="fa fa-user-shield"></i></div>
      <div>
        <h1>Admin</h1>
        <div class="email">Store administrator</div>
      </div>
      <div class="profile-actions">
        <a href="admin_dashboard.php" class="pbtn pbtn-primary"><i class="fa fa-gauge"></i> Admin Dashboard</a>
        <a href="index.php" class="pbtn pbtn-outline"><i class="fa fa-store"></i> View Store</a>
        <form action="logout.php" method="POST" style="margin:0">
          <button type="submit" class="pbtn pbtn-danger"><i class="fa fa-right-from-bracket"></i> Logout</button>
        </form>
      </div>
    </div>
  </section>

  <section class="panel" id="password">
    <h2><i class="fa fa-key"></i> Change Password</h2>
    <form action="admin_password.php" method="POST" class="password-form">
      <?= csrf_field() ?>
      <label>Current password <input type="password" name="current" autocomplete="current-password" required></label>
      <label>New password (at least 8 characters) <input type="password" name="new" autocomplete="new-password" minlength="8" required></label>
      <label>Confirm new password <input type="password" name="confirm" autocomplete="new-password" minlength="8" required></label>
      <button type="submit" class="pbtn pbtn-primary">Change Password</button>
    </form>
  </section>
  <?php else: ?>

  <!-- Profile -->
  <section class="panel">
    <div class="profile-head">
      <div class="avatar"><?= htmlspecialchars($initials) ?></div>
      <div>
        <h1><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h1>
        <div class="email"><i class="fa fa-envelope"></i> <?= htmlspecialchars($user['email']) ?></div>
        <div class="profile-meta">
          <span><i class="fa fa-user"></i> <?= htmlspecialchars($user['gender']) ?></span>
          <span><i class="fa fa-cake-candles"></i> <?= (int)$user['age'] ?> years</span>
        </div>
      </div>
      <div class="profile-actions">
        <a href="index.php" class="pbtn pbtn-primary"><i class="fa fa-bag-shopping"></i> Shop Now</a>
        <a href="ask_question.php" class="pbtn pbtn-outline"><i class="fa fa-circle-question"></i> Ask a Question</a>
        <a href="contactus.php" class="pbtn pbtn-outline"><i class="fa fa-envelope"></i> Contact Us</a>
        <form action="logout.php" method="POST" style="margin:0">
          <button type="submit" class="pbtn pbtn-danger"><i class="fa fa-right-from-bracket"></i> Logout</button>
        </form>
      </div>
    </div>

    <div class="stats">
      <div class="stat"><strong><?= count($orders) ?></strong><span>Orders placed</span></div>
      <div class="stat"><strong><?= htmlspecialchars(format_price($orderTotal)) ?></strong><span>Total spent</span></div>
      <div class="stat"><strong><?= $answered ?> / <?= count($questions) ?></strong><span>Questions answered</span></div>
      <div class="stat"><strong><?= $replied ?> / <?= count($messages) ?></strong><span>Messages replied</span></div>
    </div>
  </section>

  <!-- Order history -->
  <section class="panel" id="orders">
    <h2><i class="fa fa-receipt"></i> Order History</h2>
    <?php if (!$orders): ?>
      <div class="empty">
        <i class="fa fa-box-open"></i>
        You haven't placed any orders yet. <a href="products.php">Browse products</a>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="orders">
          <thead>
            <tr>
              <th>Date</th>
              <th>Product</th>
              <th class="num">Price</th>
              <th class="num">Qty</th>
              <th class="num">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
              <td><?= $o['order_date'] ? htmlspecialchars(date('d M Y, g:i A', strtotime($o['order_date']))) : '&mdash;' ?></td>
              <td><?= htmlspecialchars($o['product_name']) ?></td>
              <td class="num"><?= htmlspecialchars(format_price($o['price'])) ?></td>
              <td class="num"><?= (int)$o['quantity'] ?></td>
              <td class="num"><?= htmlspecialchars(format_price($o['total'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="4">Total</td>
              <td class="num"><?= htmlspecialchars(format_price($orderTotal)) ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Questions -->
  <section class="panel" id="questions">
    <h2><i class="fa fa-comments"></i> My Questions</h2>
    <?php if (!$questions): ?>
      <div class="empty">
        <i class="fa fa-circle-question"></i>
        You haven't asked any questions yet. <a href="ask_question.php">Ask us anything</a>
      </div>
    <?php else: ?>
      <?php foreach ($questions as $q): $hasAnswer = trim((string)$q['answer']) !== ''; ?>
      <div class="question">
        <div class="question-top">
          <div>
            <p class="q"><?= htmlspecialchars($q['question']) ?></p>
            <div class="date">Asked on <?= htmlspecialchars(date('d M Y, g:i A', strtotime($q['created_at']))) ?></div>
          </div>
          <span class="status <?= $hasAnswer ? 'answered' : 'waiting' ?>"><?= $hasAnswer ? 'Answered' : 'Awaiting answer' ?></span>
        </div>
        <?php if ($hasAnswer): ?>
          <div class="answer"><strong>Outfit Clothing replied</strong><?= nl2br(htmlspecialchars($q['answer'])) ?></div>
        <?php else: ?>
          <p class="waiting-note">Our team will answer soon. The reply will appear here.</p>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <!-- Messages sent to the admin from the Contact Us page -->
  <section class="panel" id="messages">
    <h2><i class="fa fa-envelope"></i> My Messages</h2>
    <?php if (!$messages): ?>
      <div class="empty">
        <i class="fa fa-envelope-open"></i>
        You haven't sent us any messages yet. <a href="contactus.php">Contact us</a>
      </div>
    <?php else: ?>
      <?php foreach ($messages as $m): $hasReply = trim((string)$m['reply']) !== ''; ?>
      <div class="question">
        <div class="question-top">
          <div>
            <div class="subject"><?= htmlspecialchars($m['subject']) ?></div>
            <p class="msg"><?= htmlspecialchars($m['message']) ?></p>
            <div class="date">Sent on <?= htmlspecialchars(date('d M Y, g:i A', strtotime($m['created_at']))) ?></div>
          </div>
          <span class="status <?= $hasReply ? 'answered' : 'waiting' ?>"><?= $hasReply ? 'Replied' : 'Awaiting reply' ?></span>
        </div>
        <?php if ($hasReply): ?>
          <div class="answer"><strong>Outfit Clothing replied<?= $m['replied_at'] ? ' &middot; ' . htmlspecialchars(date('d M Y', strtotime($m['replied_at']))) : '' ?></strong><?= nl2br(htmlspecialchars($m['reply'])) ?></div>
        <?php else: ?>
          <p class="waiting-note">Our team will reply soon. The reply will appear here.</p>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <?php endif; ?>

</main>

<!--  Footer section -->

 <footer class="footer" id="footer">
    <div class="footer-container">
      <!-- Column 1: Social Media -->
      <div class="footer-column">
        <h3>Follow Us</h3>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-x-twitter"></i></a>
          <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Column 2: App Stores -->
      <div class="footer-column">
        <h3>Get Our App</h3>
        <div class="app-icons">
          <a href="#"><i class="fab fa-google-play"></i> Play Store</a><br>
          <a href="#"><i class="fab fa-apple"></i> App Store</a>
        </div>
      </div>

      <!-- Column 3: Useful Links -->
      <div class="footer-column">
        <h3>Useful Links</h3>
        <ul>
          <li><a href="ask_question.php">FAQs</a></li>
          <li><a href="return_policy.html">Return Policy</a></li>
          <li><a href="privacy_pol.html">Privacy Policy</a></li>
          <li><a href="contactus.php">Contact Us</a></li>
        </ul>
      </div>

      <!-- Column 4: Payment Options -->
      <div class="footer-column">
        <h3>Payment Options</h3>
        <div class="payment-icons">
          <i class="fab fa-cc-visa"></i>
          <i class="fab fa-cc-mastercard"></i>
          <i class="fab fa-cc-paypal"></i>
          <i class="fab fa-cc-amex"></i>
        </div>
      </div>
    </div>

    <p class="footer-bottom">&copy; 2025 Outfit Clothing | All Rights Reserved</p>
  </footer>

<script>
  const menuIcon = document.getElementById("menuIcon");
  const navLinks = document.getElementById("navLinks");
  if (menuIcon) menuIcon.addEventListener("click", () => {
    navLinks.classList.toggle("active");
    menuIcon.classList.toggle("fa-times");
  });
</script>
</body>
</html>
