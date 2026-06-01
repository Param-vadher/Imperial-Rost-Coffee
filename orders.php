<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'My Orders - Imperial Rost';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's orders with order items
$query = "SELECT o.*, 
          (SELECT COUNT(*) FROM order_items WHERE order_id = o.order_id) as item_count
          FROM orders o 
          WHERE o.user_id = $user_id 
          ORDER BY o.order_date DESC";
$orders_result = mysqli_query($conn, $query);

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header-section">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">My Orders</h1>
                <p class="lead text-muted">Track your order history and current status</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="menu.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>Order More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Orders Section -->
<section class="orders-section py-5">
    <div class="container">
        <?php if (mysqli_num_rows($orders_result) > 0): ?>
            <div class="row g-4">
                <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                    <?php
                    // Get order items
                    $order_id = $order['order_id'];
                    $items_query = "SELECT oi.*, p.name, p.image_url 
                                   FROM order_items oi 
                                   JOIN products p ON oi.product_id = p.id 
                                   WHERE oi.order_id = $order_id";
                    $items_result = mysqli_query($conn, $items_query);
                    
                    // Status styling
                    $status_colors = [
                        'Pending' => 'warning',
                        'Preparing' => 'info',
                        'Ready' => 'success',
                        'Completed' => 'secondary',
                        'Cancelled' => 'danger'
                    ];
                    $status_icons = [
                        'Pending' => 'clock-history',
                        'Preparing' => 'hourglass-split',
                        'Ready' => 'check-circle',
                        'Completed' => 'check-all',
                        'Cancelled' => 'x-circle'
                    ];
                    $badge_color = $status_colors[$order['status']] ?? 'secondary';
                    $status_icon = $status_icons[$order['status']] ?? 'circle';
                    ?>
                    
                    <div class="col-12">
                        <div class="order-card">
                            <!-- Order Header -->
                            <div class="order-header">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <div class="order-info">
                                            <small class="text-muted d-block">Order ID</small>
                                            <strong>#<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="order-info">
                                            <small class="text-muted d-block">Order Date</small>
                                            <strong><?php echo date('M d, Y - h:i A', strtotime($order['order_date'])); ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="order-info">
                                            <small class="text-muted d-block">Total</small>
                                            <strong class="text-primary"><?php echo format_price($order['total_price']); ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="order-info">
                                            <small class="text-muted d-block">Payment</small>
                                            <strong><?php echo $order['payment_method']; ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <span class="badge bg-<?php echo $badge_color; ?> status-badge">
                                            <i class="bi bi-<?php echo $status_icon; ?> me-1"></i>
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Items -->
                            <div class="order-body">
                                <div class="order-items">
                                    <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                        <div class="order-item">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?php echo $item['image_url']; ?>" 
                                                     alt="<?php echo $item['name']; ?>" 
                                                     class="order-item-image">
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1"><?php echo $item['name']; ?></h6>
                                                    <small class="text-muted">Quantity: <?php echo $item['quantity']; ?></small>
                                                </div>
                                                <div class="text-end">
                                                    <strong><?php echo format_price($item['price']); ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                                
                                <?php if ($order['delivery_address']): ?>
                                    <div class="delivery-address">
                                        <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                        <small class="text-muted">Delivery Address: <?php echo $order['delivery_address']; ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Order Footer -->
                            <div class="order-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="order-progress">
                                        <?php if ($order['status'] == 'Pending'): ?>
                                            <small class="text-muted">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Your order is being processed
                                            </small>
                                        <?php elseif ($order['status'] == 'Preparing'): ?>
                                            <small class="text-info">
                                                <i class="bi bi-cup-hot me-1"></i>
                                                Your order is being prepared
                                            </small>
                                        <?php elseif ($order['status'] == 'Ready'): ?>
                                            <small class="text-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Your order is ready for pickup/delivery
                                            </small>
                                        <?php elseif ($order['status'] == 'Completed'): ?>
                                            <small class="text-secondary">
                                                <i class="bi bi-check-all me-1"></i>
                                                Order completed
                                            </small>
                                        <?php elseif ($order['status'] == 'Cancelled'): ?>
                                            <small class="text-danger">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Order was cancelled
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="order-actions">
                                        <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                                            <i class="bi bi-printer me-1"></i>Print
                                        </button>
                                        <?php if ($order['status'] != 'Cancelled' && $order['status'] != 'Completed'): ?>
                                            <button class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-arrow-clockwise me-1"></i>Track
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="empty-state text-center py-5">
                <div class="empty-icon mb-4">
                    <i class="bi bi-bag-x" style="font-size: 5rem; color: #d4e9e2;"></i>
                </div>
                <h3 class="mb-3">No Orders Yet</h3>
                <p class="text-muted mb-4">You haven't placed any orders yet. Start exploring our menu!</p>
                <a href="menu.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-cup-hot me-2"></i>Browse Menu
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.page-header-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
}

.orders-section {
    min-height: 60vh;
    background: #f8f9fa;
}

.order-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.order-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    transform: translateY(-2px);
}

.order-header {
    background: #f8f9fa;
    padding: 1.5rem;
    border-bottom: 2px solid #e9ecef;
}

.order-info {
    margin-bottom: 0.5rem;
}

.order-info small {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
}

.order-body {
    padding: 1.5rem;
}

.order-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.order-item {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 12px;
    transition: background 0.2s ease;
}

.order-item:hover {
    background: #e9ecef;
}

.order-item-image {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
}

.delivery-address {
    margin-top: 1rem;
    padding: 1rem;
    background: #e7f5f0;
    border-radius: 8px;
    border-left: 4px solid var(--primary-green);
}

.order-footer {
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.order-actions {
    display: flex;
    gap: 0.5rem;
}

.empty-state {
    max-width: 500px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .order-header .row > div {
        margin-bottom: 1rem;
    }
    
    .order-header .col-md-2:last-child {
        text-align: left !important;
    }
    
    .order-item-image {
        width: 50px;
        height: 50px;
    }
    
    .order-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .order-actions button {
        width: 100%;
    }
}

@media print {
    .navbar, .page-header-section .btn, .order-footer, .order-actions {
        display: none !important;
    }
    
    .order-card {
        box-shadow: none;
        border: 1px solid #ddd;
        page-break-inside: avoid;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
