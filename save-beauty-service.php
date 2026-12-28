<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}
require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $category = $_POST["category"];
    $description = trim($_POST["description"]);
    $duration = trim($_POST["duration"]);
    $price = (float) $_POST["price"];

    if (
        $name === "" ||
        !in_array($category, ["Nails", "Makeup"]) ||
        $description === "" ||
        $duration === "" ||
        $price < 0
    ) {
        die("Invalid service information.");
    }

    $stmt = $conn->prepare("
        INSERT INTO beauty_services
        (name, category, description, duration, price)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssd",
        $name,
        $category,
        $description,
        $duration,
        $price
    );

    $stmt->execute();
    $stmt->close();

    header("Location: admin.php#add-beauty-service");
    exit;
}

header("Location: admin.php");
exit;
?>
