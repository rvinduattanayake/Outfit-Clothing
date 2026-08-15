<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'outfit_clothing');

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = md5($_POST['password']);  // match DB hash

// Check admin first
if ($email === 'admin' && $_POST['password'] === 'admin') {
  $_SESSION['admin'] = "admin";
  header("Location: admin.php");
  exit();
}

$sql = "SELECT * FROM login WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();
  $_SESSION['user'] = $user['email'];
  header("Location: user.php");
} else {
  header("Location: login.php?error=Invalid%20email%20or%20password");
}

$conn->close();
?>
