<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Imperial Rost - Handcrafted Beverages'; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="LOGO/feviconemp.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php
    // Sync user data from database if logged in
    if (is_logged_in() && isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $sync_query = "SELECT profile_picture FROM users WHERE id = $user_id";
        $sync_result = mysqli_query($conn, $sync_query);
        if ($sync_result && mysqli_num_rows($sync_result) > 0) {
            $sync_user = mysqli_fetch_assoc($sync_result);
            $_SESSION['profile_picture'] = $sync_user['profile_picture'];
        }
    }
    ?>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-modern sticky-top">
        <div class="container">
            <a class="navbar-brand-modern" href="index.php">
                <img src="LOGO/logoEmp.png" alt="Imperial Rost" class="brand-logo">
            </a>
            
            <button class="navbar-toggler-modern" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link-modern" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern" href="menu.php">
                            <i class="bi bi-cup-hot me-1"></i>Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern" href="about.php">
                            <i class="bi bi-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern" href="rewards.php">
                            <i class="bi bi-gift me-1"></i>Rewards
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern" href="contact.php">
                            <i class="bi bi-envelope me-1"></i>Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-modern" href="reservation.php">
                            <i class="bi bi-calendar-check me-1"></i>Reservation
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav align-items-center">
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link-user dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    <?php if (!empty($_SESSION['profile_picture']) && file_exists($_SESSION['profile_picture'])): ?>
                                        <img src="<?php echo $_SESSION['profile_picture']; ?>" alt="Profile">
                                    <?php else: ?>
                                        <i class="bi bi-person-fill"></i>
                                    <?php endif; ?>
                                </div>
                                <span class="user-name"><?php echo $_SESSION['user_name']; ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-modern dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.php">
                                    <i class="bi bi-person-circle me-2"></i>My Profile
                                </a></li>
                                <li><a class="dropdown-item" href="orders.php">
                                    <i class="bi bi-bag-check me-2"></i>My Orders
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">
                                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                    </a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn-login" href="login.php">
                                <i class="bi bi-person-circle me-1"></i>Login
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="cart-button" href="cart.php">
                            <i class="bi bi-cart3"></i>
                            <?php if (get_cart_count() > 0): ?>
                                <span class="cart-badge-modern"><?php echo get_cart_count(); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
