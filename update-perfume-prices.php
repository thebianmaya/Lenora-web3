
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

$price30 = $_POST["price_30"] ?? "";
$price50 = $_POST["price_50"] ?? "";
$price100 = $_POST["price_100"] ?? "";

if (
    !is_numeric($price30) || $price30 < 0 ||
    !is_numeric($price50) || $price50 < 0 ||
    !is_numeric($price100) || $price100 < 0
) {
    die("Please enter valid prices.");
}

$stmt = $conn->prepare("
    UPDATE perfume_prices
    SET price_30 = ?, price_50 = ?, price_100 = ?
    WHERE id = 1
");

$stmt->bind_param("ddd", $price30, $price50, $price100);

if ($stmt->execute()) {
    header("Location: admin.php#perfume-prices");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
