<?php
session_start();

$conn = new mysqli("localhost", "root", "", "outfit_clothing");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

/* ---------- ADMIN LOGIN ---------- */
if ($email === "admin" && $password === "admin") {
  $_SESSION['admin'] = true;
  header("Location: admin_dashboard.html");
  exit;
}

/* ---------- USER LOGIN ---------- */
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();

  if (password_verify($password, $user['password'])) {
    // Store user info in session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['first_name'];  // Add this line
    $_SESSION['user_email'] = $user['email'];       // optional
    $_SESSION['welcome_name'] = $user['first_name']; // shows the welcome pop-up once on the home page

    header("Location: index.php");
    exit;
  }
}

header("Location: login.php?error=Invalid email or password");
$conn->close();
?>

