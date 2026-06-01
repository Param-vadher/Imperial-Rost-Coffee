<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

require_admin();

$page_title = 'Manage Orders - Admin';

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = clean_input($_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE order_id = $order_id");
    header('Location: manage_orders.php');
    exit();
}

// Get all orders with customer details
$query = "SELECT o.*, u.name as customer_name, u.email, u.phone 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          ORDER BY o.order_date DESC";
$orders = mysqli_query($conn, $query);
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
                <a href="manage_products.php"><i class="bi bi-cup"></i> Manage Products</a>
                <a href="manage_orders.php" class="active"><i class="bi bi-bag"></i> Manage Orders</a>
                <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
                <a href="manage_messages.php"><i class="bi bi-chat-left-text"></i> Contact Messages</a>
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> View Store</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-header">
                <h2>Manage Orders</h2>
                <p class="text-muted mb-0">View and update order statuses</p>
            </div>
            
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                            <tr>
                                <td><strong>#<?php echo $order['order_id']; ?></strong></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td>
                                    <small><?php echo $order['email']; ?></small><br>
                                    <small><?php echo $order['phone']; ?></small>
                                </td>
                                <td><strong><?php echo format_price($order['total_price']); ?></strong></td>
                                <td><?php echo $order['payment_method']; ?></td>
                                <td>
                                    <form method="POST" action="manage_orders.php" class="d-inline">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="Pending" <?php echo $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Preparing" <?php echo $order['status'] === 'Preparing' ? 'selected' : ''; ?>>Preparing</option>
                                            <option value="Ready" <?php echo $order['status'] === 'Ready' ? 'selected' : ''; ?>>Ready</option>
                                            <option value="Completed" <?php echo $order['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="Cancelled" <?php echo $order['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td><small><?php echo date('M d, Y g:i A', strtotime($order['order_date'])); ?></small></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $order['order_id']; ?>">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Order Details Modal -->
                            <div class="modal fade" id="orderModal<?php echo $order['order_id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Order #<?php echo $order['order_id']; ?> Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <h6>Customer Information</h6>
                                            <p><strong>Name:</strong> <?php echo $order['customer_name']; ?><br>
                                            <strong>Email:</strong> <?php echo $order['email']; ?><br>
                                            <strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                                            
                                            <h6>Delivery Address</h6>
                                            <p><?php echo nl2br($order['delivery_address']); ?></p>
                                            
                                            <h6>Order Items</h6>
                                            <?php
                                            $items_query = "SELECT oi.*, p.name 
                                                          FROM order_items oi 
                                                          LEFT JOIN products p ON oi.product_id = p.id 
                                                          WHERE oi.order_id = {$order['order_id']}";
                                            $items = mysqli_query($conn, $items_query);
                                            ?>
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                                    <tr>
                                                        <td><?php echo $item['name']; ?></td>
                                                        <td><?php echo $item['quantity']; ?></td>
                                                        <td><?php echo format_price($item['price']); ?></td>
                                                        <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                                                    </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                            
                                            <h6>Total: <?php echo format_price($order['total_price']); ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
