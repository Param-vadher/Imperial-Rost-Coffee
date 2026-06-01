<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

require_admin();

$page_title = 'Dashboard - Admin';

// Get statistics
$stats = [];

// Total products
$query = "SELECT COUNT(*) as count FROM products WHERE status = 'active'";
$result = mysqli_query($conn, $query);
$stats['products'] = mysqli_fetch_assoc($result)['count'];

// Total orders
$query = "SELECT COUNT(*) as count FROM orders";
$result = mysqli_query($conn, $query);
$stats['orders'] = mysqli_fetch_assoc($result)['count'];

// Total users
$query = "SELECT COUNT(*) as count FROM users WHERE role = 'user'";
$result = mysqli_query($conn, $query);
$stats['users'] = mysqli_fetch_assoc($result)['count'];

// Total sales
$query = "SELECT SUM(total_price) as total FROM orders WHERE status != 'Cancelled'";
$result = mysqli_query($conn, $query);
$stats['sales'] = mysqli_fetch_assoc($result)['total'] ?? 0;

// Total reservations
$query = "SELECT COUNT(*) as count FROM reservations";
$result = mysqli_query($conn, $query);
$stats['reservations'] = mysqli_fetch_assoc($result)['count'];

// Pending reservations
$query = "SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'";
$result = mysqli_query($conn, $query);
$stats['pending_reservations'] = mysqli_fetch_assoc($result)['count'];

// Recent orders
$query = "SELECT o.*, u.name as customer_name FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          ORDER BY o.order_date DESC LIMIT 10";
$recent_orders = mysqli_query($conn, $query);

// Pending orders
$query = "SELECT COUNT(*) as count FROM orders WHERE status = 'Pending'";
$result = mysqli_query($conn, $query);
$stats['pending'] = mysqli_fetch_assoc($result)['count'];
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
                <a href="dashboard.php" class="active">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="manage_products.php">
                    <i class="bi bi-cup"></i> Manage Products
                </a>
                <a href="manage_orders.php">
                    <i class="bi bi-bag"></i> Manage Orders
                </a>
                <a href="manage_reservations.php">
                    <i class="bi bi-calendar-check"></i> Manage Reservations
                </a>
                <a href="manage_users.php">
                    <i class="bi bi-people"></i> Manage Users
                </a>
                <a href="manage_messages.php">
                    <i class="bi bi-chat-left-text"></i> Contact Messages
                </a>
                <a href="../index.php" target="_blank">
                    <i class="bi bi-shop"></i> View Store
                </a>
                <a href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-header">
                <h2>Dashboard</h2>
                <p class="text-muted mb-0">Welcome back, <?php echo $_SESSION['user_name']; ?>!</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-2">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3>Total Products</h3>
                                <div class="stat-value"><?php echo $stats['products']; ?></div>
                            </div>
                            <i class="bi bi-cup text-success"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3>Total Orders</h3>
                                <div class="stat-value"><?php echo $stats['orders']; ?></div>
                            </div>
                            <i class="bi bi-bag text-primary"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3>Total Users</h3>
                                <div class="stat-value"><?php echo $stats['users']; ?></div>
                            </div>
                            <i class="bi bi-people text-info"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3>Total Sales</h3>
                                <div class="stat-value"><?php echo format_price($stats['sales']); ?></div>
                            </div>
                            <i class="bi bi-cash text-warning"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3>Reservations</h3>
                                <div class="stat-value"><?php echo $stats['reservations']; ?></div>
                                <?php if ($stats['pending_reservations'] > 0): ?>
                                <small class="text-muted"><?php echo $stats['pending_reservations']; ?> pending</small>
                                <?php endif; ?>
                            </div>
                            <i class="bi bi-calendar-check text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pending Orders Alert -->
            <?php if ($stats['pending'] > 0): ?>
            <div class="alert alert-warning mb-4">
                <i class="bi bi-exclamation-triangle"></i> You have <?php echo $stats['pending']; ?> pending orders that need attention.
                <a href="manage_orders.php" class="alert-link">Manage Orders</a>
            </div>
            <?php endif; ?>

            <!-- Pending Reservations Alert -->
            <?php if ($stats['pending_reservations'] > 0): ?>
            <div class="alert alert-info mb-4">
                <i class="bi bi-calendar-event"></i> You have <?php echo $stats['pending_reservations']; ?> pending reservations that need confirmation.
                <a href="manage_reservations.php" class="alert-link">Manage Reservations</a>
            </div>
            <?php endif; ?>
            
            <!-- Recent Orders -->
            <div class="table-card">
                <h4 class="mb-3">Recent Orders</h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                            <tr>
                                <td>#<?php echo $order['order_id']; ?></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td><?php echo format_price($order['total_price']); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $order['status'] === 'Pending' ? 'warning' : 
                                            ($order['status'] === 'Completed' ? 'success' : 'primary'); 
                                    ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo $order['payment_method']; ?></td>
                                <td><?php echo time_ago($order['order_date']); ?></td>
                                <td>
                                    <a href="manage_orders.php" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
