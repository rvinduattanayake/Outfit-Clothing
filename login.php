<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Outfit Clothing</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url("..../Outfit Clothing/images/cover1.webp") no-repeat center center/cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background: #fff;
      padding: 25px 35px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
      width: 300px;
    }

    h2 {
      margin-bottom: 25px;
      color: #333;
    }

    input {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
    }

    button {
      background-color: #333;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 15px;
      width: 100%;
    }

    button:hover {
      background-color: #555;
    }

    p {
      margin-top: 15px;
      color: #666;
      font-size: 14px;
    }

    a {
      color: #333;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
    }
      body {
  font-family: 'Poppins', Arial, sans-serif;
  background: 
    linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
    url("images/girl3.jpg") no-repeat center center / cover;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
}

  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="css/auth-theme.css?v=5" rel="stylesheet" type="text/css">
  <script src="js/site.js?v=5"></script>
</head>
<body>

  <div class="form-container">
    <h2>Login to Outfit Clothing</h2>
    <form action="login_process.php" method="POST">
      <input type="text" name="email" placeholder="Enter your Email or Username" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit">Login</button>
      <?php if (isset($_GET['error'])): ?>
        <p style="color:red;"><?php echo $_GET['error']; ?></p>
      <?php endif; ?>
    </form>
    <p>New user? <a href="signup.php">Create an account</a></p>
    <a href="index.php"
   style="padding: 8px 16px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: 600; transition: background 0.3s; display: inline-block; margin-top: 10px;"
   onmouseover="this.style.backgroundColor='#3399ff';"
   onmouseout="this.style.backgroundColor='#007bff';">
   Home
</a>
  </div>
  <br>

</body>
</html>
