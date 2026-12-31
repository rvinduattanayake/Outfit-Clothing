<?php
require 'admin_auth.php';
include 'db.php';

/* ================= ADD PRODUCT ================= */
if (isset($_POST['add'])) {

  $name = trim($_POST['name']);
  $description = trim($_POST['description']);
  $price = floatval($_POST['price']);
  $discount = clean_discount($_POST['discount'] ?? 0);
  $category = $_POST['category'];

  // IMAGE
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  $target = "images/" . basename($image);


  if (empty($image)) {
    die("Image is required");
  }

  if (!move_uploaded_file($tmp, $target)) {
    die("Image upload failed");
  }

  $stmt = $conn->prepare(
    "INSERT INTO products (name, description, price, discount, category, image)
     VALUES (?, ?, ?, ?, ?, ?)"
  );

  $stmt->bind_param("ssdiss", $name, $description, $price, $discount, $category, $image);

  if ($stmt->execute()) {
    header("Location: product_crud.php?success=1");
    exit;
  } else {
    die("Insert failed: " . $stmt->error);
  }
}

/* ================= UPDATE PRODUCT ================= */
if (isset($_POST['update'])) {

  $id = intval($_POST['id']);
  $name = trim($_POST['name']);
  $description = trim($_POST['description']);
  $price = floatval($_POST['price']);
  $discount = clean_discount($_POST['discount'] ?? 0);
  $category = $_POST['category'];

  if (!empty($_FILES['image']['name'])) {

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $target = "images/" . basename($image);

    move_uploaded_file($tmp, $target);

    $stmt = $conn->prepare(
      "UPDATE products 
       SET name=?, description=?, price=?, discount=?, category=?, image=?
       WHERE id=?"
    );
    $stmt->bind_param("ssdissi", $name, $description, $price, $discount, $category, $image, $id);

  } else {

    $stmt = $conn->prepare(
      "UPDATE products 
       SET name=?, description=?, price=?, discount=?, category=?
       WHERE id=?"
    );
    $stmt->bind_param("ssdisi", $name, $description, $price, $discount, $category, $id);
  }

  $stmt->execute();
  header("Location: product_crud.php");
  exit;
}

/* ================= DELETE PRODUCT ================= */
if (isset($_POST['delete'])) {
  require_csrf();

  $id = intval($_POST['delete']);
  $conn->query("DELETE FROM products WHERE id=$id");

  header("Location: product_crud.php");
  exit;
}

