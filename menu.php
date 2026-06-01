<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Menu - Imperial Rost';

// Get all categories
$categories_query = "SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category";
$categories = mysqli_query($conn, $categories_query);

// Get selected category
$selected_category = isset($_GET['category']) ? clean_input($_GET['category']) : 'all';

// Get products
if ($selected_category === 'all') {
    $query = "SELECT * FROM products WHERE status = 'active' ORDER BY category, name";
} else {
    $query = "SELECT * FROM products WHERE status = 'active' AND category = '$selected_category' ORDER BY name";
}
$products = mysqli_query($conn, $query);
?>

<?php include 'includes/header.php'; ?>

<!-- Menu Hero Section -->
<section class="menu-hero-section">
    <div class="container">
        <div class="menu-hero-content text-center">
            <h1 class="menu-hero-title">Our Menu</h1>
            <p class="menu-hero-subtitle">Explore our handcrafted beverages and fresh bakery items made with premium ingredients</p>
        </div>
    </div>
</section>

<!-- Category Filter Section -->
<section class="menu-filter-section">
    <div class="container">
        <div class="category-filters-menu">
            <button class="category-pill-menu <?php echo $selected_category === 'all' ? 'active' : ''; ?>" 
                    onclick="window.location.href='menu.php?category=all'">
                All Items
            </button>
            <?php 
            mysqli_data_seek($categories, 0);
            while ($cat = mysqli_fetch_assoc($categories)): 
            ?>
            <button class="category-pill-menu <?php echo $selected_category === $cat['category'] ? 'active' : ''; ?>" 
                    onclick="window.location.href='menu.php?category=<?php echo urlencode($cat['category']); ?>'">
                <?php echo $cat['category']; ?>
            </button>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Products Grid Section -->
<section class="menu-products-section py-5">
    <div class="container">
        <div class="row g-4">
            <?php while ($product = mysqli_fetch_assoc($products)): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="menu-product-card">
                    <div class="menu-product-image-wrapper">
                        <img src="<?php echo $product['image_url']; ?>" 
                             class="menu-product-image" 
                             alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="menu-product-info">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="menu-product-name"><?php echo $product['name']; ?></h3>
                            <span class="menu-category-badge"><?php echo $product['category']; ?></span>
                        </div>
                        <p class="menu-product-description"><?php echo $product['description']; ?></p>
                        <div class="menu-product-footer">
                            <span class="menu-product-price"><?php echo format_price($product['price']); ?></span>
                            <button class="btn-menu-add add-to-cart" 
                                    data-id="<?php echo $product['id']; ?>"
                                    data-name="<?php echo $product['name']; ?>"
                                    data-price="<?php echo $product['price']; ?>"
                                    data-image="<?php echo $product['image_url']; ?>">
                                <i class="bi bi-cart-plus"></i> Add
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
