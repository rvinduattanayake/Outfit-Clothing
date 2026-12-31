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

// Admin login (hashed). Set the first password with reset_admin_password.php.
$conn->query("CREATE TABLE IF NOT EXISTS admins (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
)");

// Messages sent from the Contact Us page; the admin's reply shows in the sender's profile
$conn->query("CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    reply TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    replied_at TIMESTAMP NULL DEFAULT NULL,
    INDEX (user_id)
)");
?>
