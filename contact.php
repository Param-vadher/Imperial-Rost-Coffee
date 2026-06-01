<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Contact Us - Imperial Rost';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $message = clean_input($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all fields';
    } else {
        $query = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
        
        if (mysqli_query($conn, $query)) {
            $success = true;
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Contact Header -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="display-4 fw-bold" style="color: var(--primary-green);">Contact Us</h1>
        <p class="lead text-muted">We'd love to hear from you</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h3 class="mb-4">Get In Touch</h3>
                
                <?php if ($success): ?>
                <div class="alert alert-success">Thank you! Your message has been sent successfully.</div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="contact.php">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            
            <div class="col-lg-6">
                <h3 class="mb-4">Visit Us</h3>
                <div class="card p-4">
                    <h5><i class="bi bi-geo-alt-fill text-success"></i> Address</h5>
                    <p class="text-muted">A1, AR Mall<br>Surat, Gujarat</p>
                    
                    <h5 class="mt-4"><i class="bi bi-telephone-fill text-success"></i> Phone</h5>
                    <p class="text-muted">+91 82386 50390</p>
                    
                    <h5 class="mt-4"><i class="bi bi-envelope-fill text-success"></i> Email</h5>
                    <p class="text-muted">info@imperialrost.com</p>
                    
                    <h5 class="mt-4"><i class="bi bi-clock-fill text-success"></i> Hours</h5>
                    <p class="text-muted">Monday - Sunday<br>7:00 AM - 10:00 PM</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
