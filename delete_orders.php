<?php
require 'admin_auth.php';
include 'db.php';
require_csrf();

$id = (int)($_POST['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_orders.php");
exit;
