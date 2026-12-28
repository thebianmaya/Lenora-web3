
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}
require_once "includes/db.php";
$perfumePrices = $conn->query("
    SELECT * FROM perfume_prices WHERE id = 1
")->fetch_assoc();
//delete mssg
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_message"])) {
    $message_id = (int) $_POST["delete_message"];

    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php#messages");
    exit;
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$products = $conn->query("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
    ORDER BY products.id DESC
");
$messages = $conn->query("
    SELECT * FROM contact_messages
    ORDER BY created_at DESC
");
$perfumes = $conn->query("
    SELECT * FROM perfumes
    ORDER BY id DESC
");
$beautyServices = $conn->query("
    SELECT * FROM beauty_services
    ORDER BY category ASC, name ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Lenora</title>

    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body>

    <div class="admin-layout">

        <aside class="sidebar">

            <a href="index.php" class="admin-logo">LENORA</a>

            <p class="sidebar-label">MAIN MENU</p>

            <nav class="sidebar-nav">
                <a href="#" class="active">Dashboard</a>
                <a href="#products">Products</a>
                <a href="#perfumes">Perfumes</a>
                <a href="#add-perfumes">Add Perfume</a>
                <a href="#perfume-prices">Perfume Prices</a>
                <a href="#beauty-services">Beauty Services</a>
                <a href="#add-beauty-service">Add Beauty Service</a>
                <a href="#add-product">Add Product</a>
                <a href="#messages">Messages</a>
                <a href="index.php">View Website</a>
            </nav>

            <a href="login.php" class="logout-link">Logout</a>

        </aside>

        <main class="admin-main">

            <header class="admin-header">
                <div>
                    <p class="welcome-text">WELCOME BACK</p>
                    <h1>Admin Dashboard</h1>
                </div>

                <span class="admin-badge">Administrator</span>
            </header>

            <section class="dashboard-stats">

                <div class="stat-card">
                    <p>Total Products</p>
                    <h2>0</h2>
                </div>

                <div class="stat-card">
                    <p>Categories</p>
                    <h2>3</h2>
                </div>

                <div class="stat-card">
                    <p>Featured Products</p>
                    <h2>0</h2>
                </div>

            </section>

            <section class="admin-section" id="add-product">

                <div class="section-heading">
                    <div>
                        <p class="section-subtitle">YOUR COLLECTION</p>
                        <h2>Add New Product</h2>
                    </div>
                </div>

<form class="product-form" action="save-product.php" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="name" placeholder="Enter product name" required>
                    </div>

                    <div class="form-group">
                        <label>Price</label>
                    <input type="number" name="price" step="0.01" min="0" placeholder="Enter price" required>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        
<select name="category_id" required>
    <option value="">Select category</option>

    <?php while ($category = $categories->fetch_assoc()) { ?>
        <option value="<?php echo $category['id']; ?>">
            <?php echo htmlspecialchars($category['name']); ?>
        </option>
    <?php } ?>

</select>

                    </div>

                    <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="image" accept="image/*" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Description</label>
                    <textarea name="description" rows="4" placeholder="Write product description" required></textarea>
                    </div>
                    <div class="form-group">
    <label>Featured Product</label>

    <select name="is_featured">
        <option value="0">No</option>
        <option value="1">Yes</option>
    </select>
</div>

                    <button type="submit" class="save-btn">
                      Save Product
                    </button>

                </form>

            </section>


<section class="admin-section" id="perfume-prices">

    <div class="section-heading">
        <div>
            <p class="section-subtitle">PERFUME COLLECTION</p>
            <h2>Perfume Prices</h2>
        </div>
    </div>

    <form class="product-form" action="update-perfume-prices.php" method="POST">

        <div class="form-group">
            <label>30ml Price ($)</label>
            <input
                type="number"
                name="price_30"
                step="0.01"
                min="0"
                value="<?php echo htmlspecialchars($perfumePrices['price_30']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>50ml Price ($)</label>
            <input
                type="number"
                name="price_50"
                step="0.01"
                min="0"
                value="<?php echo htmlspecialchars($perfumePrices['price_50']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>100ml Price ($)</label>
            <input
                type="number"
                name="price_100"
                step="0.01"
                min="0"
                value="<?php echo htmlspecialchars($perfumePrices['price_100']); ?>"
                required
            >
        </div>

        <button type="submit" class="save-btn">
            Update Prices
        </button>

    </form>

</section>

<section class="admin-section" id="add-beauty-service">

    <div class="section-heading">
        <div>
            <p class="section-subtitle">NAILS & MAKEUP</p>
            <h2>Add New Beauty Service</h2>
        </div>
    </div>

    <form class="product-form" action="save-beauty-service.php" method="POST">

        <div class="form-group">
            <label>Service Name</label>
            <input type="text" name="name"
                   placeholder="Example: Fiber Nails" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="">Select category</option>
                <option value="Nails">Nails</option>
                <option value="Makeup">Makeup</option>
            </select>
        </div>

        <div class="form-group full-width">
            <label>Description</label>
            <textarea name="description" rows="4"
                      placeholder="Describe the service..." required></textarea>
        </div>

        <div class="form-group">
            <label>Duration</label>
            <input type="text" name="duration"
                   placeholder="Example: 1 hour 30 minutes" required>
        </div>

        <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" step="0.01"
                   min="0" placeholder="Enter price" required>
        </div>

        <button type="submit" class="save-btn">
            Save Beauty Service
        </button>

    </form>

</section>

<section class="admin-section" id="beauty-services">

    <p class="section-subtitle">NAILS & MAKEUP</p>
    <h2>All Beauty Services</h2>

    <div class="products-table-wrapper">
        <table class="products-table">

            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($beautyServices && $beautyServices->num_rows > 0): ?>

                    <?php while ($service = $beautyServices->fetch_assoc()): ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($service['name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($service['category']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($service['description']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($service['duration']); ?>
                            </td>

                            <td>
                                $<?php echo number_format((float)$service['price'], 2); ?>
                            </td>

                            <td class="action-buttons">
                                <a href="edit-beauty-service.php?id=<?php echo (int)$service['id']; ?>"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form action="delete-beauty-service.php"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to delete this service?');">

                                    <input type="hidden" name="id"
                                           value="<?php echo (int)$service['id']; ?>">

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty-table">
                            No beauty services added yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

</section>

<section class="admin-section" id="perfumes">

    <div class="section-heading">
        <div>
            <p class="section-subtitle">PERFUME COLLECTION</p>
            <h2>Add New Perfume</h2>
        </div>
    </div>

    <form class="product-form" action="save-perfume.php" method="POST">

        <div class="form-group">
            <label>Perfume Name</label>
            <input type="text" name="name"
                   placeholder="Enter perfume name" required>
        </div>

        <div class="form-group">
            <label>Perfume Type</label>
            <select name="type" required>
                <option value="">Select type</option>
                <option value="Women">Women's</option>
                <option value="Men">Men's</option>
                <option value="Unisex">Unisex</option>
            </select>
        </div>

        <button type="submit" class="save-btn">
            Save Perfume
        </button>

    </form>

</section>




<section class="admin-section" id="perfumes">

    <p class="section-subtitle">MANAGE YOUR FRAGRANCES</p>
    <h2>All Perfumes</h2>

    <div class="products-table-wrapper">
        <table class="products-table">

            <thead>
                <tr>
                    <th>Perfume Name</th>
                    <th>Type</th>
                    <th>30ml</th>
                    <th>50ml</th>
                    <th>100ml</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($perfumes && $perfumes->num_rows > 0): ?>

                    <?php while ($perfume = $perfumes->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($perfume['name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($perfume['type']); ?>
                            </td>

                            <td>
                                $<?php echo number_format((float)$perfume['price_30'], 2); ?>
                            </td>

                            <td>
                                $<?php echo number_format((float)$perfume['price_50'], 2); ?>
                            </td>

                            <td>
                                $<?php echo number_format((float)$perfume['price_100'], 2); ?>
                            </td>

                            <td class="action-buttons">

                                <a href="edit-perfume.php?id=<?php echo (int)$perfume['id']; ?>"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form action="delete-perfume.php"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to delete this perfume?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?php echo (int)$perfume['id']; ?>">

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty-table">
                            No perfumes added yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

</section>



<section class="admin-section" id="products">

    <p class="section-subtitle">MANAGE YOUR COLLECTION</p>
    <h2>All Products</h2>

    <div class="products-table-wrapper">
        <table class="products-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>


<tbody>

<?php if ($products && $products->num_rows > 0) { ?>

    <?php while ($product = $products->fetch_assoc()) { ?>

        <tr>
            <td>
            <div class="admin-product-info">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image"  class="admin-product-image">
           <span>
                <?php echo htmlspecialchars($product['name']); ?>
              </span>
              </div>
            </td>

            <td>
                <?php echo htmlspecialchars($product['category_name'] ?? 'Unknown'); ?>
            </td>

            <td>
                $<?php echo number_format((float)$product['price'], 2); ?>
            </td>

            <td>
                <?php echo !empty($product['is_featured']) ? 'Yes' : 'No'; ?>
            </td>

<td class="action-buttons">

    <a href="edit-product.php?id=<?php echo (int)$product['id']; ?>"
       class="edit-btn">
        Edit
    </a>

    <a href="delete-product.php?id=<?php echo (int)$product['id']; ?>"
       class="delete-btn"
       onclick="return confirm('Are you sure you want to delete this product?');">
        Delete
    </a>

</td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="5" class="empty-table">
            No products added yet.
        </td>
    </tr>
<?php } ?>
</tbody>

        </table>
    </div>

</section>


<section class="admin-section" id="messages">
    <div class="section-header">
        <h2>Contact Messages</h2>
    </div>

    <div class="products-table-wrapper">
        <table class="products-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($messages && $messages->num_rows > 0): ?>
                    <?php while ($message = $messages->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($message['name']); ?></td>
                            <td><?php echo htmlspecialchars($message['email']); ?></td>
                            <td><?php echo htmlspecialchars($message['subject']); ?></td>
                            <td><?php echo htmlspecialchars($message['message']); ?></td>
                            <td>
                                <?php echo date("d M Y, h:i A", strtotime($message['created_at'])); ?>
                            </td>
                            <td>
                            <form method="POST" action="admin.php#messages"
                              onsubmit="return confirm('Are you sure you want to delete this message?');">
                            <button type="submit"
                                name="delete_message"
                               value="<?php echo (int)$message['id']; ?>"
                                class="delete-btn"> Delete</button>
    </form>
</td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No messages yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

        </main>

    </div>

</body>
</html>
