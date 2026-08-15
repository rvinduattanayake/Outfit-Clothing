<?php
session_start();
$conn = new mysqli("localhost", "root", "", "outfit_clothing");

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT first_name, last_name, email, gender, age FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Profile</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; }
    .profile-box {
      width: 400px;
      margin: 80px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    button {
      background: #333;
      color: #fff;
      border: none;
      padding: 10px;
      width: 100%;
      cursor: pointer;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="profile-box">
  <h2>My Profile</h2>
  <p><b>First Name:</b> <?= $user['first_name'] ?></p>
  <p><b>Last Name:</b> <?= $user['last_name'] ?></p>
  <p><b>Email:</b> <?= $user['email'] ?></p>
  <p><b>Gender:</b> <?= $user['gender'] ?></p>
  <p><b>Age:</b> <?= $user['age'] ?></p>

  <form action="logout.php" method="POST">
    <button type="submit">Logout</button>
  </form>
  <form action="index.php" method="get">
    <button type="submit" style="background:#007bff;">Shop Now</button>
</form>

</div>

</body>
</html>
