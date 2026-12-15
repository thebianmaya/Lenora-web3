
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: admin.php#perfumes");
    exit;
}

$id = (int) $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM perfumes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$perfume = $result->fetch_assoc();

$stmt->close();

if (!$perfume) {
    header("Location: admin.php#perfumes");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $type = $_POST["type"] ?? "";
    $price30 = $_POST["price_30"] ?? "";
    $price50 = $_POST["price_50"] ?? "";
    $price100 = $_POST["price_100"] ?? "";

    if (
        $name === "" ||
        !in_array($type, ["Women", "Men", "Unisex"], true) ||
        !is_numeric($price30) || $price30 < 0 ||
        !is_numeric($price50) || $price50 < 0 ||
        !is_numeric($price100) || $price100 < 0
    ) {
        $error = "Please enter valid perfume information.";
    } else {

        $update = $conn->prepare("
            UPDATE perfumes
            SET name = ?, type = ?, price_30 = ?,
                price_50 = ?, price_100 = ?
            WHERE id = ?
        ");

        $update->bind_param(
            "ssdddi",
            $name,
            $type,
            $price30,
            $price50,
            $price100,
            $id
        );

        if ($update->execute()) {
            $update->close();
            header("Location: admin.php#perfumes");
            exit;
        } else {
            $error = "Error updating perfume.";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Perfume | Lenora</title>

    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body>

<div class="admin-main">

    <header class="admin-header">
        <div>
            <p class="welcome-text">PERFUME COLLECTION</p>
            <h1>Edit Perfume</h1>
        </div>
    </header>

    <section class="admin-section">

        <form class="product-form" method="POST">

            <?php if (isset($error)): ?>
                <p class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <div class="form-group">
                <label>Perfume Name</label>
                <input
                    type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($perfume['name']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Perfume Type</label>

                <select name="type" required>
                    <option value="Women" <?php echo $perfume['type'] === 'Women' ? 'selected' : ''; ?>>Women's</option>
                    <option value="Men" <?php echo $perfume['type'] === 'Men' ? 'selected' : ''; ?>>Men's</option>
                    <option value="Unisex" <?php echo $perfume['type'] === 'Unisex' ? 'selected' : ''; ?>>Unisex</option>
                </select>
            </div>

            <div class="form-group">
                <label>30ml Price ($)</label>
                <input type="number" name="price_30" step="0.01" min="0"
                    value="<?php echo htmlspecialchars($perfume['price_30']); ?>" required>
            </div>

            <div class="form-group">
                <label>50ml Price ($)</label>
                <input type="number" name="price_50" step="0.01" min="0"
                    value="<?php echo htmlspecialchars($perfume['price_50']); ?>" required>
            </div>

            <div class="form-group">
                <label>100ml Price ($)</label>
                <input type="number" name="price_100" step="0.01" min="0"
                    value="<?php echo htmlspecialchars($perfume['price_100']); ?>" required>
            </div>

            <button type="submit" class="save-btn">
                Update Perfume
            </button>

            <a href="admin.php#perfumes" class="edit-btn">
                Cancel
            </a>

        </form>

    </section>

</div>

</body>
</html>
