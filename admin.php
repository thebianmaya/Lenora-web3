
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}
require_once "includes/db.php";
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

            <a href="index.html" class="admin-logo">LENORA</a>

            <p class="sidebar-label">MAIN MENU</p>

            <nav class="sidebar-nav">
                <a href="#" class="active">Dashboard</a>
                <a href="#products">Products</a>
                <a href="#add-product">Add Product</a>
                <a href="#messages">Messages</a>
                <a href="index.html">View Website</a>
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
