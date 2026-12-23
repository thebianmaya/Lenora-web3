<?php
session_start();
require_once "includes/db.php";

$featuredProducts = $conn->query("
    SELECT *
    FROM products
    WHERE is_featured = 1
    ORDER BY id DESC
    LIMIT 2
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lenora | Beauty & Accessories</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

   <header class="navbar">
    <a href="index.php" class="logo">LENORA</a>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php?category=accessories">Accessories</a>
        <a href="services.php">Perfumes</a>
        <a href="services.php">Beauty Services</a>
        <a href="contact.php">Contact</a>
    </nav>

    <div class="navbar-actions">

        <?php if (isset($_SESSION["user_id"])): ?>

            <?php if ($_SESSION["role"] === "admin"): ?>
                <a href="admin.php" class="login-btn">Admin Dashboard</a>
            <?php else: ?>
                <span class="user-name">
                    Hello, <?php echo htmlspecialchars($_SESSION["first_name"]); ?>
                </span>
            <?php endif; ?>

            <a href="logout.php" class="login-btn">Logout</a>

        <?php else: ?>

            <a href="login.php" class="login-btn">Login</a>

        <?php endif; ?>

    </div>
</header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <p class="subtitle">BEAUTY • ELEGANCE • STYLE</p>

                <h1>Discover Your<br><span>Unique Elegance</span></h1>

                <p class="description">
                    Explore our collection of accessories and perfumes,
                    and discover beauty services designed just for you.
                </p>

                <div class="hero-buttons">
                    <a href="products.php" class="primary-btn">Explore Collection</a>
                    <a href="services.php" class="secondary-btn">Our Services</a>
                </div>
            </div>

            <div class="hero-image">
                <img src="assets/images/lenora-logo.jpeg"
                     alt="Lenora Logo">
            </div>
        </section>

        <section class="categories">
            <p class="section-subtitle">EXPLORE LENORA</p>
            <h2>Everything You Love</h2>

            <div class="category-grid">

                <a href="products.php?category=accessories" class="category-card">
                    <span>01</span>
                    <h3>Accessories</h3>
                    <p>Little details, endless elegance.</p>
                </a>

                <a href="services.php" class="category-card">
                    <span>02</span>
                    <h3>Perfumes</h3>
                    <p>Find a fragrance that feels like you.</p>
                </a>

                <a href="services.php" class="category-card">
                    <span>03</span>
                    <h3>Services Nails & Makeup</h3>
                    <p>Beautiful nails and stunning makeup looks tailored to your style.</p>
                </a>

                <a href="services.php?service=skin-care" class="category-card">
                    <span>04</span>
                    <h3>Skin Care</h3>
                    <p>Glow naturally, feel beautifully.</p>
                </a>

            </div>
        </section>

<section class="featured-products">

    <p class="section-subtitle">OUR SELECTION</p>
    <h2>Featured Products</h2>

    <p class="featured-description">
        Discover some of our special picks, selected just for you.
    </p>

<div class="featured-grid">

    <?php if ($featuredProducts && $featuredProducts->num_rows > 0) { ?>

        <?php while ($product = $featuredProducts->fetch_assoc()) { ?>

            <div class="featured-card">

                <div class="featured-image">
                    <img
                        src="<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                    >
                </div>

                <div class="featured-info">
                    <h3>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h3>

                    <p>
                        $<?php echo number_format((float)$product['price'], 2); ?>
                    </p>
                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>No products available yet.</p>

    <?php } ?>

</div>

    <a href="products.php" class="primary-btn featured-btn">
        View All Products
    </a>

</section>

    </main>

<footer class="site-footer">

    <div class="footer-content">

        <div class="footer-brand">
            <a href="index.php" class="footer-logo">LENORA</a>

            <p>
                Beauty, Perfumes & Accessories
            </p>

            <p>
                Discover your beauty and express your elegance
                with Lenora.
            </p>
        </div>

        <div class="footer-navigation">
            <h3>Quick Links</h3>

            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="products.php">Collection</a>
                <a href="services.php">Services</a>
                <a href="contact.php">Contact</a>
            </div>
        </div>

        <div class="footer-contact">
            <h3>Get in Touch</h3>

            <p>Have a question? We'd love to hear from you.</p>

            <a href="contact.php">Contact Us</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p class="copyright">
            &copy; 2026 Lenora. All rights reserved.
        </p>
    </div>

</footer>
    <?php include "chatbot.php"; ?>
</body>
</html>
