<?php
session_start();
$signedIn = isset($_SESSION['user_id']);
$sent = isset($_GET['sent']);
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | Outfit Clothing</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
body {
  margin: 0;
  font-family: 'Montserrat', Arial, sans-serif;
  background: #f6f7fb;
}

/* Header */
.contact-header {
  background: linear-gradient(135deg, #6a0dad, #9c4dcc);
  color: #fff;
  text-align: center;
  padding: 60px 20px;
}
.contact-header h1 {
  margin-bottom: 10px;
  font-size: 36px;
}
.contact-header p {
  font-size: 16px;
  opacity: 0.9;
}

/* Container */
.contact-container {
  max-width: 1100px;
  margin: -40px auto 60px;
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.1);
  display: flex;
  overflow: hidden;
}

/* Left info */
.contact-info {
  background: #f1ecf9;
  padding: 40px;
  width: 40%;
}
.contact-info h2 {
  margin-bottom: 25px;
  color: #6a0dad;
}
.info-item {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}
.info-item i {
  font-size: 20px;
  color: #6a0dad;
  margin-right: 15px;
}
.info-item span {
  font-size: 15px;
}

/* Right form */
.contact-form {
  padding: 40px;
  width: 60%;
}
.contact-form h2 {
  margin-bottom: 20px;
}
.form-group {
  margin-bottom: 15px;
}
.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px 15px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 14px;
}
.form-group textarea {
  resize: none;
  height: 120px;
}

.contact-form button {
  background: #6a0dad;
  color: #fff;
  border: none;
  padding: 12px 35px;
  border-radius: 25px;
  font-size: 15px;
  cursor: pointer;
  transition: 0.3s;
}
.contact-form button:hover {
  background: #5a0bb5;
  transform: translateY(-2px);
}

/* Signed-in sender, notes */
.sending-as {
  margin: 0 0 15px;
  padding: 12px 15px;
  border-radius: 10px;
  background: #f4f1fa;
  font-size: 14px;
  line-height: 1.6;
}
.sending-as span {
  color: #777;
}
.login-hint {
  font-size: 13px;
  color: #777;
  margin: -4px 0 15px;
}
.login-hint a {
  color: #6a0dad;
  font-weight: 600;
}
.sent-note {
  margin: 0 0 18px;
  padding: 12px 15px;
  border-radius: 10px;
  background: #e8f7ee;
  color: #1e7b45;
  font-size: 14px;
  line-height: 1.6;
}
.sent-note.error {
  background: #fdecec;
  color: #b91c1c;
}
.sent-note a {
  color: #6a0dad;
  font-weight: 600;
}
.form-group input,
.form-group textarea {
  box-sizing: border-box;
  font-family: inherit;
}
.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #6a0dad;
}

/* Responsive */
@media(max-width: 900px) {
  .contact-container {
    flex-direction: column;
  }
  .contact-info, .contact-form {
    width: 100%;
  }
}
</style>
<link href="css/info-theme.css?v=6" rel="stylesheet" type="text/css">
<script src="js/site.js?v=6"></script>
</head>

<body>

<!-- Header -->
<div class="contact-header">
  <a href="index.php#footer" class="top-back" data-back-to-footer><i class="fa fa-arrow-left"></i> Back</a>
  <h1>Contact Us</h1>
  <p>We’d love to hear from you. Get in touch with us anytime.</p>
</div>

<!-- Contact Section -->
<div class="contact-container">

  <!-- Left Info -->
  <div class="contact-info">
    <h2>Get In Touch</h2>

    <div class="info-item">
      <i class="fas fa-map-marker-alt"></i>
      <span>123 Fashion Street, Colombo, Sri Lanka</span>
    </div>

    <div class="info-item">
      <i class="fas fa-phone"></i>
      <span>+94 77 123 4567</span>
    </div>

    <div class="info-item">
      <i class="fas fa-envelope"></i>
      <span>support@outfitclothing.com</span>
    </div>

    <div class="info-item">
      <i class="fas fa-clock"></i>
      <span>Mon – Sat: 9.00 AM – 6.00 PM</span>
    </div>
  </div>

  <!-- Right Form -->
  <div class="contact-form">
    <h2>Send Us a Message</h2>

    <?php if ($sent): ?>
      <p class="sent-note"><i class="fa fa-circle-check"></i> Thanks! Your message has been sent. We'll reply by email soon.</p>
    <?php elseif ($error): ?>
      <p class="sent-note error"><i class="fa fa-circle-exclamation"></i> Please fill in every field with a valid email address.</p>
    <?php endif; ?>

    <form method="POST" action="contact_process.php">
      <?php if ($signedIn): ?>
        <!-- Signed in: name and email come from the account -->
        <p class="sending-as">Sending as <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong><br>
          <span><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></span></p>
      <?php else: ?>
        <div class="form-group">
          <input type="text" name="name" placeholder="Your Name" required maxlength="100">
        </div>

        <div class="form-group">
          <input type="email" name="email" placeholder="Your Email" required maxlength="100">
        </div>
        <p class="login-hint"><a href="login.php">Log in</a> to skip this and read our replies in your profile.</p>
      <?php endif; ?>

      <div class="form-group">
        <input type="text" name="subject" placeholder="Subject" required maxlength="150">
      </div>

      <div class="form-group">
        <textarea name="message" placeholder="Your Message" required maxlength="2000"></textarea>
      </div>

      <button type="submit">Send Message</button>
    </form>
  </div>

</div>

</body>
</html>
