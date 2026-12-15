<?php
require_once "includes/db.php";

$firstName = "Website";
$lastName = "Admin";
$email = "admin@lenora.com";
$password = "LenoraAdmin@2026";

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (first_name, last_name, email, password, role)
     VALUES (?, ?, ?, ?, 'admin')"
);

$stmt->bind_param(
    "ssss",
    $firstName,
    $lastName,
    $email,
    $hashedPassword
);

if ($stmt->execute()) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
