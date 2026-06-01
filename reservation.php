<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Table Reservation - Imperial Rost';

$success = false;
$error = '';

$prefill_name = is_logged_in() ? ($_SESSION['user_name'] ?? '') : '';
$prefill_email = is_logged_in() ? ($_SESSION['user_email'] ?? '') : '';
$user_reservations = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = clean_input($_POST['customer_name'] ?? '');
    $customer_email = clean_input($_POST['customer_email'] ?? '');
    $customer_phone = clean_input($_POST['customer_phone'] ?? '');
    $reservation_date = clean_input($_POST['reservation_date'] ?? '');
    $reservation_time = clean_input($_POST['reservation_time'] ?? '');
    $number_of_guests = (int)($_POST['number_of_guests'] ?? 0);
    $special_requests = clean_input($_POST['special_requests'] ?? '');
    $user_id = is_logged_in() ? $_SESSION['user_id'] : NULL;

    $prefill_name = $customer_name;
    $prefill_email = $customer_email;

    if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($reservation_date) || empty($reservation_time) || $number_of_guests < 1) {
        $error = 'Please fill in all required fields';
    } else {
        $query = "INSERT INTO reservations (user_id, customer_name, customer_email, customer_phone, reservation_date, reservation_time, number_of_guests, special_requests)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'isssssis',
                $user_id,
                $customer_name,
                $customer_email,
                $customer_phone,
                $reservation_date,
                $reservation_time,
                $number_of_guests,
                $special_requests
            );
        }

        if ($stmt && mysqli_stmt_execute($stmt)) {
            $success = true;
            $prefill_name = is_logged_in() ? ($_SESSION['user_name'] ?? '') : '';
            $prefill_email = is_logged_in() ? ($_SESSION['user_email'] ?? '') : '';
        } else {
            $error = 'Failed to make reservation. Please try again.';
        }

        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
    }
}

if (is_logged_in()) {
    $logged_in_user_id = (int)$_SESSION['user_id'];
    $reservations_query = "SELECT id, reservation_date, reservation_time, number_of_guests, special_requests, status, created_at
                           FROM reservations
                           WHERE user_id = $logged_in_user_id
                           ORDER BY reservation_date DESC, reservation_time DESC";
    $reservations_result = mysqli_query($conn, $reservations_query);

    if ($reservations_result) {
        while ($row = mysqli_fetch_assoc($reservations_result)) {
            $user_reservations[] = $row;
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Reservation Header -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="display-4 fw-bold" style="color: var(--primary-green);">Table Reservation</h1>
        <p class="lead text-muted">Book your table for a memorable dining experience</p>
    </div>
</section>

<!-- Reservation Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h3 class="card-title text-center mb-4">Make a Reservation</h3>

                        <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Thank you! Your reservation has been submitted successfully. We'll contact you soon to confirm.
                        </div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?php echo $error; ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customer_name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="customer_name" name="customer_name"
                                           value="<?php echo $prefill_name; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="customer_email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="customer_email" name="customer_email"
                                           value="<?php echo $prefill_email; ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customer_phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="number_of_guests" class="form-label">Number of Guests *</label>
                                    <select class="form-control" id="number_of_guests" name="number_of_guests" required>
                                        <option value="">Select guests</option>
                                        <option value="1">1 Guest</option>
                                        <option value="2">2 Guests</option>
                                        <option value="3">3 Guests</option>
                                        <option value="4">4 Guests</option>
                                        <option value="5">5 Guests</option>
                                        <option value="6">6+ Guests</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="reservation_date" class="form-label">Reservation Date *</label>
                                    <input type="date" class="form-control" id="reservation_date" name="reservation_date"
                                           min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="reservation_time" class="form-label">Reservation Time *</label>
                                    <select class="form-control" id="reservation_time" name="reservation_time" required>
                                        <option value="">Select time</option>
                                        <option value="08:00">8:00 AM</option>
                                        <option value="09:00">9:00 AM</option>
                                        <option value="10:00">10:00 AM</option>
                                        <option value="11:00">11:00 AM</option>
                                        <option value="12:00">12:00 PM</option>
                                        <option value="13:00">1:00 PM</option>
                                        <option value="14:00">2:00 PM</option>
                                        <option value="15:00">3:00 PM</option>
                                        <option value="16:00">4:00 PM</option>
                                        <option value="17:00">5:00 PM</option>
                                        <option value="18:00">6:00 PM</option>
                                        <option value="19:00">7:00 PM</option>
                                        <option value="20:00">8:00 PM</option>
                                        <option value="21:00">9:00 PM</option>
                                        <option value="22:00">10:00 PM</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="special_requests" class="form-label">Special Requests</label>
                                <textarea class="form-control" id="special_requests" name="special_requests" rows="3"
                                          placeholder="Any special requests or dietary requirements..."></textarea>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-calendar-check me-2"></i>Make Reservation
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle me-2"></i>Reservation Information</h5>
                        <ul class="mb-0">
                            <li>Reservations are confirmed within 24 hours</li>
                            <li>Please arrive 10 minutes before your reservation time</li>
                            <li>For parties larger than 6, please call us directly</li>
                            <li>Cancellation policy: 2 hours notice required</li>
                        </ul>
                    </div>
                </div>

                <?php if (is_logged_in()): ?>
                <div class="card shadow mt-4">
                    <div class="card-body p-4">
                        <h4 class="mb-3"><i class="bi bi-calendar2-week me-2"></i>My Reservations</h4>

                        <?php if (!empty($user_reservations)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Guests</th>
                                        <th>Special Request</th>
                                        <th>Status</th>
                                        <th>Booked On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($user_reservations as $reservation): ?>
                                    <tr>
                                        <td><strong>#<?php echo (int)$reservation['id']; ?></strong></td>
                                        <td><?php echo date('M d, Y', strtotime($reservation['reservation_date'])); ?></td>
                                        <td><?php echo date('g:i A', strtotime($reservation['reservation_time'])); ?></td>
                                        <td><?php echo (int)$reservation['number_of_guests']; ?></td>
                                        <td><?php echo !empty($reservation['special_requests']) ? $reservation['special_requests'] : '-'; ?></td>
                                        <td>
                                            <?php
                                            $status = strtolower($reservation['status']);
                                            $badge_class = 'bg-secondary';
                                            if ($status === 'pending') {
                                                $badge_class = 'bg-warning text-dark';
                                            } elseif ($status === 'confirmed') {
                                                $badge_class = 'bg-success';
                                            } elseif ($status === 'cancelled') {
                                                $badge_class = 'bg-danger';
                                            }
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?> text-capitalize"><?php echo $reservation['status']; ?></span>
                                        </td>
                                        <td><?php echo date('M d, Y h:i A', strtotime($reservation['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="text-muted mb-0">You have not made any reservations yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>