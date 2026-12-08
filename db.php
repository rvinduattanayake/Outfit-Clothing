<?php
$servername = "localhost";
$username = "root";
$password = ""; // default XAMPP
$dbname = "outfit_clothing";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

require_once __DIR__ . '/product_helpers.php';
ensure_discount_column($conn);

// One-time schema update: link FAQ questions to the user who asked them
// (older questions are matched by email instead).
$faqCheck = $conn->query("SHOW COLUMNS FROM faq LIKE 'user_id'");
if ($faqCheck && $faqCheck->num_rows === 0) {
    $conn->query("ALTER TABLE faq ADD COLUMN user_id INT NULL AFTER id, ADD INDEX (user_id)");
}
?>
