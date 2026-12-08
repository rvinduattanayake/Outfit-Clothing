<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: contactus.php");
    exit;
}

$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (isset($_SESSION['user_id'])) {
    // Signed in: take the name and email from the account, not the form
    $user_id = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        header("Location: login.php");
        exit;
    }
    $name  = trim($user['first_name'] . ' ' . $user['last_name']);
    $email = $user['email'];
} else {
    $user_id = null;
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
}

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    header("Location: contactus.php?error=1");
    exit;
}

$name    = mb_substr($name, 0, 100);
$email   = mb_substr($email, 0, 100);
$subject = mb_substr($subject, 0, 150);
$message = mb_substr($message, 0, 2000);

$stmt = $conn->prepare("INSERT INTO messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);
$stmt->execute();

// Signed-in users go to their profile, where the admin's reply will appear
header("Location: " . ($user_id ? "profile.php?message=sent#messages" : "contactus.php?sent=1"));
exit;
