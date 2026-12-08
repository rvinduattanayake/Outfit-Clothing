<?php
session_start();
$signedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ask a Question | Outfit Clothing</title>

<style>
  body {
    font-family: 'Poppins', Arial, sans-serif;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
  }

  .faq-container {
    background: #ffffff;
    padding: 30px 35px;
    width: 360px;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    text-align: center;
  }

  h2 {
    margin-bottom: 20px;
    color: #333;
    font-weight: 600;
  }

  input, textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 14px;
    outline: none;
  }

  textarea {
    resize: none;
    height: 120px;
  }

  input:focus, textarea:focus {
    border-color: #6a0dad;
  }

  button {
    width: 100%;
    padding: 12px;
    background: #6a0dad;
    color: #fff;
    border: none;
    border-radius: 25px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  button:hover {
    background: #5a0bb5;
    transform: translateY(-2px);
  }

  .back-btn {
    display: inline-block;
    margin-top: 18px;
    padding: 10px 22px;
    background: transparent;
    color: #6a0dad;
    border: 2px solid #6a0dad;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .back-btn:hover {
    background: #6a0dad;
    color: #fff;
  }
  body {
  font-family: 'Poppins', Arial, sans-serif;
  background: 
    linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
    url("images/girl1.jpg") no-repeat center center / cover;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
}


  .asking-as {
    margin: 0 0 14px;
    padding: 12px;
    border-radius: 10px;
    background: #f4f1fa;
    font-size: 14px;
    line-height: 1.6;
  }

  .asking-as span {
    color: #777;
  }

  .login-hint {
    font-size: 13px;
    color: #777;
    margin: -4px 0 14px;
  }

  .login-hint a {
    color: #6a0dad;
    font-weight: 600;
  }

  .sent-note {
    margin: 0 0 14px;
    padding: 10px;
    border-radius: 10px;
    background: #e8f7ee;
    color: #1e7b45;
    font-size: 14px;
  }

  .faq-container .back-btn + .back-btn {
    margin-left: 6px;
  }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link href="css/auth-theme.css?v=6" rel="stylesheet" type="text/css">
<script src="js/site.js?v=6"></script>
</head>

<body>

<div class="faq-container">
  <h2>Ask a Question</h2>

  <?php if (isset($_GET['sent'])): ?>
    <p class="sent-note"><i class="fa fa-circle-check"></i> Thanks! Your question has been sent.</p>
  <?php endif; ?>

  <form action="faq_process.php" method="POST">
    <?php if ($signedIn): ?>
      <!-- Signed in: name and email come from the account -->
      <p class="asking-as">Asking as <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong><br>
        <span><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></span></p>
    <?php else: ?>
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <p class="login-hint"><a href="login.php">Log in</a> to skip this and see our answers in your profile.</p>
    <?php endif; ?>
    <textarea name="question" placeholder="Type your question here..." required maxlength="1000"></textarea>

    <button type="submit">Submit Question</button>
  </form>

  <?php if ($signedIn): ?>
    <a href="profile.php#questions" class="back-btn">My Questions &amp; Answers</a>
  <?php endif; ?>

  <a href="index.php#footer" class="back-btn" data-back-to-footer>← Back</a>
</div>

</body>
</html>



</body>
</html>
