<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$quantity = max(1, (int)($_POST['quantity'] ?? 1));

if (isset($_POST['product_id'])) {
  // Product details page: take the name and (discounted) price from the database,
  // never from the form, so the price can't be changed in the browser.
  $pid = (int)$_POST['product_id'];
  $find = $conn->prepare("SELECT * FROM products WHERE id = ?");
  $find->bind_param("i", $pid);
  $find->execute();
  $row = $find->get_result()->fetch_assoc();
  if (!$row) {
    header("Location: products.php");
    exit;
  }
  $product = $row['name'];
  $price = final_price($row);
} else {
  // Older static pages still post the name and price directly
  $product = $_POST['product_name'];
  $price = (float)$_POST['price'];
}

// Keep the chosen size with the order (the orders table has no size column)
if (!empty($_POST['size'])) {
  $product .= ' (Size: ' . substr(trim($_POST['size']), 0, 40) . ')';
}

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
