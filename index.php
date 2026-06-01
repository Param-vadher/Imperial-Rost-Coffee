<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Home - Imperial Rost';

// Get featured products
$query = "SELECT * FROM products WHERE status = 'active' ORDER BY RAND() LIMIT 8";
$featured_products = mysqli_query($conn, $query);
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-banner">
    <div class="container-fluid">
        <div class="row g-0 align-items-center">
            <div class="col-lg-6 hero-content-wrapper">
                <div class="hero-content">
                    <span class="hero-badge">NEW ARRIVAL</span>
                    <h1 class="hero-title">Fall favorites are here</h1>
                    <p class="hero-subtitle">Enjoy the perfect blend of espresso, steamed milk, and autumn spices in our signature seasonal beverages.</p>
                    <div class="hero-buttons">
                        <a href="menu.php" class="btn btn-primary-starbucks">Order Now</a>
                        <a href="menu.php" class="btn btn-secondary-starbucks">View Menu</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 hero-image-wrapper">
                <img src="https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=800" alt="Featured Drink" class="hero-image">
            </div>
        </div>
    </div>
</section>

<!-- Seasonal Promotions -->
<section class="promo-section">
    <div class="container-fluid px-0">
        <!-- Full Width Promo Card -->
        <div class="promo-card promo-card-full" style="background: linear-gradient(135deg, #1e3932 0%, #00754a 100%);">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 order-lg-2">
                        <img src="https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=600" alt="Cappuccino" class="promo-image">
                    </div>
                    <div class="col-lg-6 order-lg-1 text-white">
                        <h2 class="promo-title">Cozy moments await</h2>
                        <p class="promo-description">Warm up with handcrafted beverages perfect for the season. Made with premium ingredients and crafted with care.</p>
                        <a href="menu.php" class="btn btn-light-starbucks">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Two Column Promo Cards -->
        <div class="row g-0">
            <div class="col-lg-6">
                <div class="promo-card" style="background: #d4e9e2;">
                    <div class="promo-card-content">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="https://images.unsplash.com/photo-1599398054066-846f28917f38?w=500" alt="Caramel Macchiato" class="promo-image">
                            </div>
                            <div class="col-md-6">
                                <span class="promo-badge">POPULAR</span>
                                <h3 class="promo-subtitle">Caramel perfection</h3>
                                <p class="promo-text">Try our signature Caramel Macchiato</p>
                                <a href="menu.php" class="btn btn-outline-dark-starbucks">Order Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="promo-card" style="background: #f7f7f7;">
                    <div class="promo-card-content">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=500" alt="Pastries" class="promo-image">
                            </div>
                            <div class="col-md-6">
                                <span class="promo-badge">NEW</span>
                                <h3 class="promo-subtitle">Fresh baked goods</h3>
                                <p class="promo-text">Pair your drink with our pastries</p>
                                <a href="menu.php" class="btn btn-outline-dark-starbucks">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Preview Section -->
<section class="menu-preview-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-heading">Handcrafted for you</h2>
            <p class="section-subheading">Discover our most loved beverages</p>
        </div>
        
        <!-- Category Filters -->
        <div class="category-filters mb-5">
            <button class="category-pill active">All Drinks</button>
            <button class="category-pill">Hot Coffee</button>
            <button class="category-pill">Iced Coffee</button>
            <button class="category-pill">Tea</button>
            <button class="category-pill">Frappuccino</button>
            <button class="category-pill">Bakery</button>
        </div>
        
        <div class="row g-4">
            <?php 
            $count = 0;
            mysqli_data_seek($featured_products, 0); // Reset pointer
            while ($product = mysqli_fetch_assoc($featured_products)): 
                if ($count >= 8) break;
                $count++;
            ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card-modern">
                    <div class="product-image-wrapper">
                        <img src="<?php echo $product['image_url']; ?>" class="product-image" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info">
                        <h5 class="product-name"><?php echo $product['name']; ?></h5>
                        <p class="product-price"><?php echo format_price($product['price']); ?></p>
                        <button class="btn btn-sm btn-add-to-cart add-to-cart" 
                                data-id="<?php echo $product['id']; ?>"
                                data-name="<?php echo $product['name']; ?>"
                                data-price="<?php echo $product['price']; ?>"
                                data-image="<?php echo $product['image_url']; ?>">
                            <i class="bi bi-plus-circle"></i> Add
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="menu.php" class="btn btn-outline-primary-starbucks btn-lg">See Full Menu</a>
        </div>
    </div>
</section>

<!-- Rewards Section -->
<section class="rewards-band">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="rewards-content">
                    <h2 class="rewards-title">Get rewarded with every sip</h2>
                    <p class="rewards-description">Join Imperial Rost Rewards to earn free drinks, get exclusive offers, and enjoy birthday treats.</p>
                    <div class="rewards-steps mt-4">
                        <div class="reward-step">
                            <div class="step-icon"><i class="bi bi-star-fill"></i></div>
                            <div class="step-text">
                                <h5>Earn Stars</h5>
                                <p>Get 1 star for every ₹10 spent</p>
                            </div>
                        </div>
                        <div class="reward-step">
                            <div class="step-icon"><i class="bi bi-gift-fill"></i></div>
                            <div class="step-text">
                                <h5>Redeem Rewards</h5>
                                <p>Use stars for free drinks & food</p>
                            </div>
                        </div>
                    </div>
                    <a href="rewards.php" class="btn btn-primary-starbucks mt-4">Join Now</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600" alt="Rewards" class="rewards-image">
            </div>
        </div>
    </div>
</section>

<!-- Store Locator Preview -->
<section class="store-locator-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-heading">Find us near you</h2>
            <p class="section-subheading">Visit our stores for the full Imperial Rost experience</p>
        </div>
        
        <div class="store-finder">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="store-search-box">
                        <i class="bi bi-geo-alt"></i>
                        <input type="text" placeholder="Find a store near you" class="store-search-input">
                        <button class="btn btn-primary-starbucks">Find Store</button>
                    </div>
                </div>
            </div>
            
            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <div class="store-card">
                        <div class="store-icon"><i class="bi bi-pin-map-fill"></i></div>
                        <h5 class="store-name">AR Mall Surat</h5>
                        <p class="store-address">A1, AR Mall, Surat, Gujarat</p>
                        <p class="store-hours"><i class="bi bi-clock"></i> Open until 10:00 PM</p>
                        <a href="#" class="store-link">View Details</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="store-card">
                        <div class="store-icon"><i class="bi bi-pin-map-fill"></i></div>
                        <h5 class="store-name">City Center</h5>
                        <p class="store-address">Downtown District, Surat</p>
                        <p class="store-hours"><i class="bi bi-clock"></i> Open until 11:00 PM</p>
                        <a href="#" class="store-link">View Details</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="store-card">
                        <div class="store-icon"><i class="bi bi-pin-map-fill"></i></div>
                        <h5 class="store-name">Riverside Plaza</h5>
                        <p class="store-address">Waterfront Area, Surat</p>
                        <p class="store-hours"><i class="bi bi-clock"></i> Open 24 hours</p>
                        <a href="#" class="store-link">View Details</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
