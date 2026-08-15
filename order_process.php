<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$product = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$total = $price * $quantity;

$stmt = $conn->prepare("
  INSERT INTO orders (user_id, product_name, price, quantity, total)
  VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("isddd", $user_id, $product, $price, $quantity, $total);
$stmt->execute();

header("Location: profile.php?order=success");
exit;
?>
