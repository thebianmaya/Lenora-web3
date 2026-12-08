
<?php
require_once "includes/db.php";

// Get product ID from URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid product ID.");
}

// Get product from database
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($product['name']); ?> | Lenora
    </title>

    <link rel="stylesheet" href="assets/css/product-details.css">
</head>

<body>

    <header class="details-header">
        <a href="index.php" class="logo">LENORA</a>
        <a href="products.php" class="back-link">← Back to Collection</a>
    </header>

    <main class="details-container">

        <div class="details-image">
            <img
                src="<?php echo htmlspecialchars($product['image']); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>"
            >
        </div>

        <div class="details-info">

            <p class="section-subtitle">DISCOVER LENORA</p>

            <h1>
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>

            <p class="product-price">
                $<?php echo number_format((float)$product['price'], 2); ?>
            </p>

            <div class="details-line"></div>

            <h3>Product Description</h3>

            <p class="description">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>

        </div>

    </main>

</body>
</html>
