<?php
require_once "includes/db.php";

$products = $conn->query("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
    ORDER BY products.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Collection | Lenora</title>
    <link rel="stylesheet" href="assets/css/products.css">
</head>

<body>

    <header class="products-header">
        <a href="index.php" class="back-home">← Back to Home</a>
        <p class="section-subtitle">DISCOVER LENORA</p>
        <h1>Our Collection</h1>
        <p>Explore our collection of beauty and elegance.</p>
    </header>

    <main class="products-container">

        <div class="products-toolbar">
            <h2>Our Products</h2>

            <select id="categoryFilter">
                <option value="all">All Products</option>
                <option value="accessories">Accessories</option>
                <option value="bags">Bags</option>
                <option value="skin-care">Skin Care</option>
            </select>
        </div>

<div class="products-grid" id="productsGrid">

    <?php if ($products && $products->num_rows > 0) { ?>

        <?php while ($product = $products->fetch_assoc()) { ?>

            <div class="product-card"
                 data-category="<?php echo strtolower(str_replace(' ', '-', $product['category_name'])); ?>">

                <img
                    src="<?php echo htmlspecialchars($product['image']); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                    class="product-image"
                >

                <div class="product-info">

                    <h3>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h3>

                    <p class="product-price">
                        $<?php echo number_format((float)$product['price'], 2); ?>
                    </p>

                    <a href="product-details.php?id=<?php echo (int)$product['id']; ?>"
                       class="view-details">
                        VIEW DETAILS
                    </a>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>No products available yet.</p>

    <?php } ?>

</div>

    </main>

    <script src="assets/js/products.js"></script>

</body>
</html>