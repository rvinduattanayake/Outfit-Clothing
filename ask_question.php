<?php
session_start();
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


</style>
</head>

<body>

<div class="faq-container">
  <h2>Ask a Question</h2>

  <form action="faq_process.php" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="question" placeholder="Type your question here..." required></textarea>

    <button type="submit">Submit Question</button>
  </form>

  <a href="index.php" class="back-btn">← Back to Home</a>
</div>

</body>
</html>



</body>
</html>
