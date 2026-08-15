<?php
$conn = new mysqli("localhost", "root", "", "outfit_clothing");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $question = $_POST['question'];

    $stmt = $conn->prepare("INSERT INTO faq (user_name, user_email, question) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $question);

    if ($stmt->execute()) {
        echo "<script>alert('Your question has been submitted!'); window.location='ask_question.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
