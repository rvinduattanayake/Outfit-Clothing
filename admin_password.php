<?php
// Handles the "Change Password" form on the admin profile
require 'admin_auth.php';
include 'db.php';
require_csrf();

$current = (string)($_POST['current'] ?? '');
$new     = (string)($_POST['new'] ?? '');
$confirm = (string)($_POST['confirm'] ?? '');

$row = $conn->query("SELECT password FROM admins WHERE username = 'admin'")->fetch_assoc();

if (!$row || !password_verify($current, $row['password'])) {
    $status = 'wrong';
} elseif (strlen($new) < 8) {
    $status = 'short';
} elseif ($new !== $confirm) {
    $status = 'mismatch';
} else {
    $hash = password_hash($new, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
    $stmt->bind_param("s", $hash);
    $status = $stmt->execute() ? 'changed' : 'failed';
}

header("Location: profile.php?password=" . $status);
exit;
