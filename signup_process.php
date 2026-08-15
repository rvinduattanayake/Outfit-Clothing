<?php
session_start();

$servername = "localhost";
$username = "root";
$password = ""; // default XAMPP password
$dbname = "outfit_clothing";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password securely

// Check if email already exists
$checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkEmail->bind_param("s", $email);
$checkEmail->execute();
$checkEmail->store_result();

if ($checkEmail->num_rows > 0) {
  header("Location: signup.html?message=Email already exists!");

} else {
  // Insert user data
  $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, gender, age, email, password) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssiss", $firstName, $lastName, $gender, $age, $email, $password);

  if ($stmt->execute()) {
  $_SESSION['welcome_name'] = $firstName;   // store first name
  header("Location: index.php");             // redirect to home
  exit;
}
 else {
    echo "Error: " . $stmt->error;
  }
}

$conn->close();
?>
