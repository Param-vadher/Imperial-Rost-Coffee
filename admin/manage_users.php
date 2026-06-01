<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

require_admin();

$page_title = 'Manage Users - Admin';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'user'");
    header('Location: manage_users.php');
    exit();
}

// Get all users
$query = "SELECT u.*, 
          COUNT(o.order_id) as total_orders,
          COALESCE(SUM(o.total_price), 0) as total_spent
          FROM users u
          LEFT JOIN orders o ON u.id = o.user_id
          WHERE u.role = 'user'
          GROUP BY u.id
          ORDER BY u.created_at DESC";
$users = mysqli_query($conn, $query);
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
                <a href="manage_orders.php"><i class="bi bi-bag"></i> Manage Orders</a>
                <a href="manage_users.php" class="active"><i class="bi bi-people"></i> Manage Users</a>
                <a href="manage_messages.php"><i class="bi bi-chat-left-text"></i> Contact Messages</a>
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> View Store</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-header">
                <h2>Manage Users</h2>
                <p class="text-muted mb-0">View and manage registered customers</p>
            </div>
            
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Total Orders</th>
                                <th>Total Spent</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo $user['name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['phone'] ?? 'N/A'; ?></td>
                                <td><?php echo $user['total_orders']; ?></td>
                                <td><?php echo format_price($user['total_spent']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userModal<?php echo $user['id']; ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="manage_users.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            
                            <!-- User Details Modal -->
                            <div class="modal fade" id="userModal<?php echo $user['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">User Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Name:</strong> <?php echo $user['name']; ?></p>
                                            <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                                            <p><strong>Phone:</strong> <?php echo $user['phone'] ?? 'Not provided'; ?></p>
                                            <p><strong>Address:</strong> <?php echo $user['address'] ?? 'Not provided'; ?></p>
                                            <p><strong>Total Orders:</strong> <?php echo $user['total_orders']; ?></p>
                                            <p><strong>Total Spent:</strong> <?php echo format_price($user['total_spent']); ?></p>
                                            <p><strong>Member Since:</strong> <?php echo date('F d, Y', strtotime($user['created_at'])); ?></p>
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
