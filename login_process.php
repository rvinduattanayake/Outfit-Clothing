<?php
session_start();

include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

/* ---------- ADMIN LOGIN ---------- */
$stmt = $conn->prepare("SELECT password FROM admins WHERE username = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if ($admin && password_verify($password, $admin['password'])) {
  session_regenerate_id(true);
  // Drop any customer login left in this browser so the shop shows the admin
  unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['welcome_name']);
  $_SESSION['admin'] = true;
  header("Location: admin_dashboard.php");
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
    unset($_SESSION['admin']);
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

