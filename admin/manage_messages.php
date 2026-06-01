<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

require_admin();

$page_title = 'Manage Contact Messages - Admin';

if (isset($_POST['update_status'])) {
    $message_id = intval($_POST['message_id']);
    $status = clean_input($_POST['status']);
    mysqli_query($conn, "UPDATE contact_messages SET status = '$status' WHERE id = $message_id");
    header('Location: manage_messages.php');
    exit();
}

$query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$messages = mysqli_query($conn, $query);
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
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <i class="bi bi-cup-hot-fill fs-2"></i>
                <h4>Imperial Rost Admin</h4>
            </div>
            <nav class="sidebar-menu">
                <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="manage_products.php"><i class="bi bi-cup"></i> Manage Products</a>
                <a href="manage_orders.php"><i class="bi bi-bag"></i> Manage Orders</a>
                <a href="manage_reservations.php"><i class="bi bi-calendar-check"></i> Manage Reservations</a>
                <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
                <a href="manage_messages.php" class="active"><i class="bi bi-chat-left-text"></i> Contact Messages</a>
                <a href="../index.php" target="_blank"><i class="bi bi-shop"></i> View Store</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </nav>
        </div>

        <div class="admin-content">
            <div class="admin-header">
                <h2>Contact Messages</h2>
                <p class="text-muted mb-0">View and update customer contact requests</p>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($messages && mysqli_num_rows($messages) > 0): ?>
                                <?php while ($message = mysqli_fetch_assoc($messages)): ?>
                                <tr>
                                    <td><strong>#<?php echo $message['id']; ?></strong></td>
                                    <td><?php echo $message['name']; ?></td>
                                    <td><?php echo $message['email']; ?></td>
                                    <td>
                                        <?php
                                        $preview = mb_substr($message['message'], 0, 80);
                                        echo nl2br($preview);
                                        ?><?php echo mb_strlen($message['message']) > 80 ? '...' : ''; ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="manage_messages.php" class="d-inline">
                                            <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="new" <?php echo $message['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                                <option value="read" <?php echo $message['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                                                <option value="replied" <?php echo $message['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                    <td><small><?php echo date('M d, Y g:i A', strtotime($message['created_at'])); ?></small></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#messageModal<?php echo $message['id']; ?>">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="messageModal<?php echo $message['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Message #<?php echo $message['id']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Name:</strong> <?php echo $message['name']; ?></p>
                                                <p><strong>Email:</strong> <?php echo $message['email']; ?></p>
                                                <p><strong>Status:</strong> <span class="text-capitalize"><?php echo $message['status']; ?></span></p>
                                                <p><strong>Received:</strong> <?php echo date('M d, Y g:i A', strtotime($message['created_at'])); ?></p>
                                                <hr>
                                                <h6 class="mb-2">Full Message</h6>
                                                <p class="mb-0" style="white-space: pre-wrap;"><?php echo $message['message']; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No contact messages found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
