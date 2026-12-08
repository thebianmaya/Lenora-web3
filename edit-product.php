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

// Get product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

// Update product
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $price = $_POST["price"] ?? "";
    $category_id = filter_var($_POST["category_id"] ?? "", FILTER_VALIDATE_INT);
    $description = trim($_POST["description"] ?? "");
    $is_featured = isset($_POST["is_featured"])
    ? (int) $_POST["is_featured"]
    : 0;

    if (
        $name === "" ||
        !is_numeric($price) ||
        $price < 0 ||
        !$category_id ||
        $description === ""
    ) {
        die("Please enter valid product information.");
    }

    // Get category name
    $categoryStmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    $categoryStmt->bind_param("i", $category_id);
    $categoryStmt->execute();
    $category = $categoryStmt->get_result()->fetch_assoc();

    if (!$category) {
        die("Invalid category.");
    }

    $categoryName = $category["name"];
    $imagePath = $product["image"];

    // Upload new image if selected
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
            die("Image upload failed.");
        }

        if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
            die("Image must be less than 5 MB.");
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES["image"]["tmp_name"]);

        $allowedTypes = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($allowedTypes[$mime])) {
            die("Only JPG, PNG, and WEBP images are allowed.");
        }

        $imageName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mime];
        $imageFolder = __DIR__ . "/assets/images/products/";

        if (!move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            $imageFolder . $imageName
        )) {
            die("Failed to upload image.");
        }

        $imagePath = "assets/images/products/" . $imageName;
    }

    // Update database
    $update = $conn->prepare("
        UPDATE products
        SET name = ?, price = ?, category = ?, category_id = ?,
            description = ?, image = ? , is_featured = ?
        WHERE id = ?
    ");

$update->bind_param(
    "sdsissii",
    $name,
    $price,
    $categoryName,
    $category_id,
    $description,
    $imagePath,
    $is_featured,
    $id
);

    if ($update->execute()) {
        header("Location: admin.php?updated=1");
        exit;
    }

    die("Update failed: " . $update->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Lenora</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body>

<main class="admin-main">

    <h1>Edit Product</h1>

    <form class="product-form"
          method="POST"
          enctype="multipart/form-data">

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name"
                   value="<?php echo htmlspecialchars($product['name']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" step="0.01" min="0"
                   value="<?php echo htmlspecialchars($product['price']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Category</label>

            <select name="category_id" required>
                <?php while ($category = $categories->fetch_assoc()) { ?>
                    <option value="<?php echo $category['id']; ?>"
                        <?php echo ($category['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Current Image</label>
            <img
                src="<?php echo htmlspecialchars($product['image']); ?>"
                alt="Current Product"
                style="width:120px; display:block; margin:10px 0;"
            >

            <label>Choose New Image (Optional)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="form-group full-width">
            <label>Description</label>
            <textarea name="description" rows="4" required><?php
                echo htmlspecialchars($product['description']);
            ?></textarea>
        </div>
<div class="form-group">
    <label>Featured Product</label>

    <select name="is_featured">
        <option value="0"
            <?php echo $product["is_featured"] == 0 ? "selected" : ""; ?>>
            No
        </option>

        <option value="1"
            <?php echo $product["is_featured"] == 1 ? "selected" : ""; ?>>
            Yes
        </option>
    </select>
</div>
        <button type="submit" class="save-btn">
            Update Product
        </button>

        <a href="admin.php">Cancel</a>

    </form>

</main>

</body>
</html>
