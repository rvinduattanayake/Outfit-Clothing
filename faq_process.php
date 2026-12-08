<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ask_question.php");
    exit;
}

$question = trim($_POST['question'] ?? '');
if ($question === '') {
    header("Location: ask_question.php");
    exit;
}

if (isset($_SESSION['user_id'])) {
    // Signed in: take the name and email from the account, not the form
    $user_id = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $name  = trim($user['first_name'] . ' ' . $user['last_name']);
    $email = $user['email'];
} else {
    $user_id = null;
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ask_question.php");
        exit;
    }
}

$stmt = $conn->prepare("INSERT INTO faq (user_id, user_name, user_email, question) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $user_id, $name, $email, $question);
$stmt->execute();

// Signed-in users go to their profile, where the answer will appear
header("Location: " . ($user_id ? "profile.php?question=sent#questions" : "ask_question.php?sent=1"));
exit;
