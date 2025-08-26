<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$class = $_POST['class'];

// Use prepared statements for security
$stmt = $conn->prepare("INSERT INTO students (name, email, phone, class) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $phone, $class);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>