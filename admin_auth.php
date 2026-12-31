<?php
// Include at the very top of every admin page or action: only a signed-in admin gets past this.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Secret token added to admin forms, so other websites can't submit them on the admin's behalf.
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// Call before changing any data: only a POST from one of our own forms gets past this.
function require_csrf() {
    $token = $_POST['csrf'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        die('This request could not be verified. Please go back, reload the page and try again.');
    }
}
