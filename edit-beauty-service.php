
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

require_once "includes/db.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: admin.php#beauty-services");
    exit;
}

$id = (int) $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM beauty_services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$service = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$service) {
    die("Service not found.");
}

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
        UPDATE beauty_services
        SET name = ?, category = ?, description = ?,
            duration = ?, price = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ssssdi",
        $name,
        $category,
        $description,
        $duration,
        $price,
        $id
    );

    $stmt->execute();
    $stmt->close();

    header("Location: admin.php#beauty-services");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Beauty Service | Lenora</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body>

    <div class="admin-main">

        <h1>Edit Beauty Service</h1>

        <form class="product-form" method="POST">

            <div class="form-group">
                <label>Service Name</label>
                <input type="text" name="name"
                    value="<?php echo htmlspecialchars($service['name']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="Nails" <?php echo $service['category'] === 'Nails' ? 'selected' : ''; ?>>Nails</option>
                    <option value="Makeup" <?php echo $service['category'] === 'Makeup' ? 'selected' : ''; ?>>Makeup</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label>Description</label>
                <textarea name="description" rows="4" required><?php echo htmlspecialchars($service['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Duration</label>
                <input type="text" name="duration"
                    value="<?php echo htmlspecialchars($service['duration']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" name="price" step="0.01" min="0"
                    value="<?php echo htmlspecialchars($service['price']); ?>"
                    required>
            </div>

            <button type="submit" class="save-btn">
                Update Service
            </button>

            <a href="admin.php#beauty-services">Back to Admin</a>

        </form>

    </div>

</body>
</html>
