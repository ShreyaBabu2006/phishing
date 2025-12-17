<?php
$conn = new mysqli("localhost", "root", "", "personal_site");

if ($conn->connect_error) {
    die("Connection failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO messages (name, email, message)
        VALUES ('$name', '$email', '$message')";

$conn->query($sql);
$conn->close();

echo "Message sent successfully!";
?>
