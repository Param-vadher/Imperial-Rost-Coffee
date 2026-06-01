<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

require_admin();

$page_title = 'Manage Reservations - Admin';

// Handle status update
if (isset($_POST['update_status'])) {
    $reservation_id = intval($_POST['reservation_id']);
    $status = clean_input($_POST['status']);
    mysqli_query($conn, "UPDATE reservations SET status = '$status' WHERE id = $reservation_id");
    header('Location: manage_reservations.php');
    exit();
}

// Get all reservations with user details
$query = "SELECT r.*, COALESCE(u.name, 'Guest') as user_name, COALESCE(u.email, '') as user_email
          FROM reservations r
          LEFT JOIN users u ON r.user_id = u.id
          ORDER BY r.reservation_date DESC, r.reservation_time DESC";
$reservations = mysqli_query($conn, $query);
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
                <a href="manage_reservations.php" class="active"><i class="bi bi-calendar-check"></i> Manage Reservations</a>
                <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
                <a href="manage_messages.php"><i class="bi bi-chat-left-text"></i> Contact Messages</a>
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> View Store</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-header">
                <h2>Manage Reservations</h2>
                <p class="text-muted mb-0">View and manage table reservations</p>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Date & Time</th>
                                <th>Guests</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($reservation = mysqli_fetch_assoc($reservations)): ?>
                            <tr>
                                <td><strong>#<?php echo $reservation['id']; ?></strong></td>
                                <td><?php echo $reservation['customer_name']; ?></td>
                                <td>
                                    <small><?php echo $reservation['customer_email']; ?></small><br>
                                    <small><?php echo $reservation['customer_phone']; ?></small>
                                </td>
                                <td>
                                    <strong><?php echo date('M d, Y', strtotime($reservation['reservation_date'])); ?></strong><br>
                                    <small><?php echo date('g:i A', strtotime($reservation['reservation_time'])); ?></small>
                                </td>
                                <td><?php echo $reservation['number_of_guests']; ?> guest<?php echo $reservation['number_of_guests'] > 1 ? 's' : ''; ?></td>
                                <td>
                                    <form method="POST" action="manage_reservations.php" class="d-inline">
                                        <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $reservation['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $reservation['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="cancelled" <?php echo $reservation['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td><?php echo time_ago($reservation['created_at']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewDetails(<?php echo $reservation['id']; ?>)">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Reservation Details Modal -->
    <div class="modal fade" id="reservationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reservation Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="reservationDetails">
                    <!-- Details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewDetails(reservationId) {
            // For now, just show a simple alert. In a real application, you'd fetch details via AJAX
            alert('Reservation details for ID: ' + reservationId + '\n\nFeature to be implemented: Fetch and display full reservation details including special requests.');
        }
    </script>
</body>
</html>