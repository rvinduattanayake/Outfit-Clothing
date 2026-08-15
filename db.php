<?php
$servername = "localhost";
$username = "root";
$password = ""; // default XAMPP
$dbname = "outfit_clothing";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
