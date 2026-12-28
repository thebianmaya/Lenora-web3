
<?php
session_start();
require_once "includes/db.php";
$prices = $conn->query("
    SELECT * FROM perfume_prices WHERE id = 1
")->fetch_assoc();

$perfumes = $conn->query("
    SELECT * FROM perfumes
    ORDER BY FIELD(type, 'Women', 'Men', 'Unisex'), name ASC
");
$beautyServices = $conn->query("
    SELECT * FROM beauty_services
    ORDER BY FIELD(category, 'Nails', 'Makeup'), name ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beauty Services | Lenora</title>

    <link rel="stylesheet" href="assets/css/services.css">
</head>

<body>

<header class="services-header">

    <a href="index.php" class="back-home">← Back to Home</a>

    <p class="section-subtitle">BEAUTY & SELF-CARE</p>

    <h1>Our Beauty Services</h1>

    <p>Discover your beauty, your way.</p>

</header>

<main class="services-container">

    <!-- Nails & Makeup -->
<section class="service-section">

    <h2>Nails & Makeup</h2>

    <p>
        Discover beauty services tailored to your style
        and make every occasion special.
    </p>

    <button type="button" class="service-btn" id="explore-beauty">
        Explore Services
    </button>

</section>

    <!-- Perfumes -->
    <section class="service-section">

        <h2>Perfumes</h2>

        <p>
            Discover captivating fragrances and find
            the perfect scent for every occasion.
        </p>

        <button type="button" class="service-btn" id="explore-perfumes">
            Explore Perfumes
        </button>

    </section>
<!-- Beauty Services Collection -->
<section class="perfume-collection" id="beauty-collection" hidden>

    <p class="section-subtitle">OUR BEAUTY SERVICES</p>

    <h2>NAILS & MAKEUP COLLECTION</h2>

    <?php
    $serviceCategories = [
        "Nails" => "NAIL SERVICES",
        "Makeup" => "MAKEUP SERVICES"
    ];

    foreach ($serviceCategories as $category => $heading):
    ?>

        <div class="perfume-category">

            <h3><?php echo $heading; ?></h3>

            <?php
            $beautyServices->data_seek(0);
            $hasServices = false;

            while ($service = $beautyServices->fetch_assoc()):
                if ($service['category'] === $category):
                    $hasServices = true;
            ?>

                <div class="perfume-item">

                    <h4>
                        <?php echo htmlspecialchars($service['name']); ?>
                    </h4>

                    <p>
                        <?php echo htmlspecialchars($service['description']); ?>
                    </p>

                    <p>
                        Duration:
                        <?php echo htmlspecialchars($service['duration']); ?>
                    </p>

                    <p>
                        Price:
                        $<?php echo number_format((float)$service['price'], 2); ?>
                    </p>

                </div>

            <?php
                endif;
            endwhile;

            if (!$hasServices):
            ?>

                <p>Coming Soon</p>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</section>

    <!-- Perfume Collection -->
    <section class="perfume-collection" id="perfume-collection" hidden>

        <p class="section-subtitle">OUR SIGNATURE SCENTS</p>

        <h2>OUR PERFUME COLLECTION</h2>

        <!-- Fixed Prices -->
        <div class="perfume-prices">
            <p>
                30ml
                <span>$<?php echo number_format((float)$prices['price_30'], 2); ?></span>
            </p>

            <p>
                50ml
                <span>$<?php echo number_format((float)$prices['price_50'], 2); ?></span>
            </p>

            <p>
                100ml
                <span>$<?php echo number_format((float)$prices['price_100'], 2); ?></span>
            </p>
        </div>

    <?php
    $types = [
        "Women" => "WOMEN'S PERFUMES",
        "Men" => "MEN'S PERFUMES",
        "Unisex" => "UNISEX PERFUMES"
    ];

    foreach ($types as $type => $heading):
    ?>

        <div class="perfume-category">

            <h3><?php echo $heading; ?></h3>

            <?php
            $perfumes->data_seek(0);
            $hasPerfumes = false;

            while ($perfume = $perfumes->fetch_assoc()):
                if ($perfume['type'] === $type):
                    $hasPerfumes = true;
            ?>

                <div class="perfume-item">
                    <h4>
                        <?php echo htmlspecialchars($perfume['name']); ?>
                    </h4>
                </div>

            <?php
                endif;
            endwhile;

            if (!$hasPerfumes):
            ?>

                <p class="no-perfumes">Coming Soon</p>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</section>


</main>

<script>
const exploreButton = document.getElementById("explore-perfumes");
const perfumeCollection = document.getElementById("perfume-collection");
const exploreBeautyButton = document.getElementById("explore-beauty");
const beautyCollection = document.getElementById("beauty-collection");

exploreBeautyButton.addEventListener("click", function () {

    beautyCollection.hidden = !beautyCollection.hidden;

    if (beautyCollection.hidden) {

        exploreBeautyButton.textContent = "Explore Services";

    } else {

        exploreBeautyButton.textContent = "Hide Services";

        beautyCollection.scrollIntoView({
            behavior: "smooth"
        });

    }

});

exploreButton.addEventListener("click", function () {

    perfumeCollection.hidden = !perfumeCollection.hidden;

    if (perfumeCollection.hidden) {

        exploreButton.textContent = "Explore Perfumes";

    } else {

        exploreButton.textContent = "Hide Perfumes";

        perfumeCollection.scrollIntoView({
            behavior: "smooth"
        });

    }

});
</script>
<?php include "chatbot.php"; ?>
</body>
</html>
