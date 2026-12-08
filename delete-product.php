<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid product ID.");
}

// Get product image
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

// Delete product from database
$delete = $conn->prepare("DELETE FROM products WHERE id = ?");
$delete->bind_param("i", $id);

if ($delete->execute()) {

    // Delete product image from folder
    $imagePath = __DIR__ . "/" . $product["image"];

    if (is_file($imagePath)) {
        unlink($imagePath);
    }

    header("Location: admin.php?deleted=1");
    exit;
}

die("Delete failed: " . $delete->error);

?>
