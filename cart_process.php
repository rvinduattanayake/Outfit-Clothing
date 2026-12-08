<?php
session_start();
include 'db.php';

if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];

    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $product['name'],
            'price' => final_price($product),   // discounted price, if any
            'image' => $product['image'],
            'qty' => 1
        ];
    }

    header("Location: cart.php");
}

/* INCREASE */
if (isset($_GET['increase'])) {
    $_SESSION['cart'][$_GET['increase']]['qty']++;
    header("Location: cart.php");
}

/* DECREASE */
if (isset($_GET['decrease'])) {
    if ($_SESSION['cart'][$_GET['decrease']]['qty'] > 1) {
        $_SESSION['cart'][$_GET['decrease']]['qty']--;
    }
    header("Location: cart.php");
}

/* REMOVE */
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
}
