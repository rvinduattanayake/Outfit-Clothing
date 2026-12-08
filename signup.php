<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | Outfit Clothing</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url("../Outfit Clothing/images/cover1.webp") no-repeat center center/cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background: #fff;
      padding: 40px 50px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
      width: 420px;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
    }

    input, select {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
    }

    .gender {
      display: flex;
      justify-content: space-around;
      width: 90%;
      margin: 10px auto;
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
    url("images/cover1.webp") no-repeat center center / cover;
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
  <h2>Create Your Account</h2>

  <form action="signup_process.php" method="POST">
    <input type="text" name="firstName" placeholder="First Name" required>
    <input type="text" name="lastName" placeholder="Last Name" required>

    <div class="gender">
      <label><input type="radio" name="gender" value="Male" required> Male</label>
      <label><input type="radio" name="gender" value="Female"> Female</label>
      <label><input type="radio" name="gender" value="Other"> Other</label>
    </div>

    <input type="number" name="age" placeholder="Age" min="10" max="100" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Create Password" required>

    <button type="submit">Sign Up</button>
    <a href="index.php"
   style="padding: 8px 16px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: 600; transition: background 0.3s; display: inline-block; margin-top: 10px;"
   onmouseover="this.style.backgroundColor='#3399ff';"
   onmouseout="this.style.backgroundColor='#007bff';">
   Home
</a>
  </form>

  <p><?php echo isset($_GET['message']) ? $_GET['message'] : ''; ?></p>
  <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>
