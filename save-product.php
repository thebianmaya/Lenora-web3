<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php");
    exit;
}

// Get form data
$name = trim($_POST["name"] ?? "");
$price = $_POST["price"] ?? "";
$category_id = $_POST["category_id"] ?? "";
$description = trim($_POST["description"] ?? "");
$is_featured = isset($_POST["is_featured"])
    ? (int) $_POST["is_featured"]
    : 0;

// Validate fields
if (
    $name === "" ||
    !is_numeric($price) ||
    $price < 0 ||
    !filter_var($category_id, FILTER_VALIDATE_INT) ||
    $category_id < 1 ||
    $description === ""
) {
    die("Please enter valid product information.");
}

// Check uploaded image
if (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
    die("Please upload a product image.");
}

if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
    die("Image size must be less than 5 MB.");
}

// Validate image type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($_FILES["image"]["tmp_name"]);

$allowedTypes = [
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/webp" => "webp"
];

if (!isset($allowedTypes[$mime])) {
    die("Only JPG, PNG, and WEBP images are allowed.");
}

// Create a unique image filename
$extension = $allowedTypes[$mime];
$imageName = bin2hex(random_bytes(16)) . "." . $extension;

$imageFolder = __DIR__ . "/assets/images/products/";

if (!is_dir($imageFolder)) {
    die("Products image folder was not found.");
}

$imagePath = "assets/images/products/" . $imageName;

if (!move_uploaded_file(
    $_FILES["image"]["tmp_name"],
    $imageFolder . $imageName
)) {
    die("Failed to upload image.");
}

// Get category name
$categoryStmt = $conn->prepare(
    "SELECT name FROM categories WHERE id = ?"
);

$categoryStmt->bind_param("i", $category_id);
$categoryStmt->execute();

$categoryResult = $categoryStmt->get_result();
$category = $categoryResult->fetch_assoc();

if (!$category) {
    die("Invalid category selected.");
}

$categoryName = $category["name"];


$stmt = $conn->prepare(
    "INSERT INTO products
    (name, price, category, category_id, description, image, is_featured)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "sdsissi",
    $name,
    $price,
    $categoryName,
    $category_id,
    $description,
    $imagePath,
    $is_featured
);

if ($stmt->execute()) {
    header("Location: admin.php?success=1");
    exit;
}

// Remove uploaded image if database insertion fails
if (file_exists($imageFolder . $imageName)) {
    unlink($imageFolder . $imageName);
}

die("Database error: " . $stmt->error);
