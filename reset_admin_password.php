<?php
/*
 * Gives the "admin" login a new random password and prints it. Use it for the
 * first setup or when the password is forgotten. Command line only:
 *   C:\xampp\php\php.exe reset_admin_password.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/db.php';

$password = bin2hex(random_bytes(8));
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES ('admin', ?)
                        ON DUPLICATE KEY UPDATE password = VALUES(password)");
$stmt->bind_param("s", $hash);
if (!$stmt->execute()) {
    fwrite(STDERR, "Could not save the password: " . $stmt->error . PHP_EOL);
    exit(1);
}
echo "Username: admin", PHP_EOL, "Password: ", $password, PHP_EOL;
