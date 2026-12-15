
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$name = trim($_POST["name"] ?? "");
$type = $_POST["type"] ?? "";

if (
    $name === "" ||
    !in_array($type, ["Women", "Men", "Unisex"], true)
) {
    die("Please enter valid perfume information.");
}

$stmt = $conn->prepare(
    "INSERT INTO perfumes (name, type) VALUES (?, ?)"
);

$stmt->bind_param("ss", $name, $type);

if ($stmt->execute()) {
    header("Location: admin.php#perfumes");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
