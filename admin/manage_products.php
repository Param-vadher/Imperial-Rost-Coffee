<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

require_admin();

$page_title = 'Manage Products - Admin';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header('Location: manage_products.php');
    exit();
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $category = clean_input($_POST['category']);
    $price = floatval($_POST['price']);
    $description = clean_input($_POST['description']);
    $image_url = clean_input($_POST['image_url']);
    $status = clean_input($_POST['status']);
    
    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        // Update
        $id = intval($_POST['product_id']);
        $query = "UPDATE products SET name='$name', category='$category', price=$price, description='$description', image_url='$image_url', status='$status' WHERE id=$id";
    } else {
        // Insert
        $query = "INSERT INTO products (name, category, price, description, image_url, status) VALUES ('$name', '$category', $price, '$description', '$image_url', '$status')";
    }
    
    mysqli_query($conn, $query);
    header('Location: manage_products.php');
    exit();
}

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $edit_product = mysqli_fetch_assoc($result);
}

// Get all products
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY category, name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <i class="bi bi-cup-hot-fill fs-2"></i>
                <h4>Imperial Rost Admin</h4>
            </div>
            <nav class="sidebar-menu">
                <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="manage_products.php" class="active"><i class="bi bi-cup"></i> Manage Products</a>
                <a href="manage_orders.php"><i class="bi bi-bag"></i> Manage Orders</a>
                <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
                <a href="manage_messages.php"><i class="bi bi-chat-left-text"></i> Contact Messages</a>
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> View Store</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-header">
                <h2>Manage Products</h2>
                <p class="text-muted mb-0">Add, edit, or remove products from your menu</p>
            </div>
            
            <div class="row">
                <!-- Add/Edit Form -->
                <div class="col-lg-4 mb-4">
                    <div class="form-card">
                        <h4 class="mb-3"><?php echo $edit_product ? 'Edit' : 'Add New'; ?> Product</h4>
                        <form method="POST" action="manage_products.php">
                            <?php if ($edit_product): ?>
                            <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" class="form-control" name="name" value="<?php echo $edit_product['name'] ?? ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" required>
                                    <option value="Hot Coffee" <?php echo ($edit_product['category'] ?? '') === 'Hot Coffee' ? 'selected' : ''; ?>>Hot Coffee</option>
                                    <option value="Iced Coffee" <?php echo ($edit_product['category'] ?? '') === 'Iced Coffee' ? 'selected' : ''; ?>>Iced Coffee</option>
                                    <option value="Tea" <?php echo ($edit_product['category'] ?? '') === 'Tea' ? 'selected' : ''; ?>>Tea</option>
                                    <option value="Frappuccino" <?php echo ($edit_product['category'] ?? '') === 'Frappuccino' ? 'selected' : ''; ?>>Frappuccino</option>
                                    <option value="Bakery" <?php echo ($edit_product['category'] ?? '') === 'Bakery' ? 'selected' : ''; ?>>Bakery</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $edit_product['price'] ?? ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3" required><?php echo $edit_product['description'] ?? ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Image URL</label>
                                <input type="url" class="form-control" name="image_url" value="<?php echo $edit_product['image_url'] ?? ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status">
                                    <option value="active" <?php echo ($edit_product['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo ($edit_product['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <?php echo $edit_product ? 'Update' : 'Add'; ?> Product
                            </button>
                            
                            <?php if ($edit_product): ?>
                            <a href="manage_products.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
                
                <!-- Products List -->
                <div class="col-lg-8">
                    <div class="table-card">
                        <h4 class="mb-3">All Products</h4>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($product = mysqli_fetch_assoc($products)): ?>
                                    <tr>
                                        <td><img src="<?php echo $product['image_url']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;"></td>
                                        <td><?php echo $product['name']; ?></td>
                                        <td><?php echo $product['category']; ?></td>
                                        <td><?php echo format_price($product['price']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $product['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($product['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="manage_products.php?edit=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="manage_products.php?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
