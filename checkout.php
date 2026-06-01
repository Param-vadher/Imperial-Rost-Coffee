<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Checkout - Imperial Rost';

// Require login
if (!is_logged_in()) {
    header('Location: login.php');
    exit();
}

// Check cart
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $address = clean_input($_POST['address']);
    $payment_method = clean_input($_POST['payment_method']);
    
    if (empty($address)) {
        $error = 'Please provide delivery address';
    } else {
        $total = get_cart_total();
        $tax = $total * 0.08;
        $total_price = $total + $tax;
        
        // Insert order
        $order_query = "INSERT INTO orders (user_id, total_price, status, payment_method, delivery_address) 
                        VALUES ($user_id, $total_price, 'Pending', '$payment_method', '$address')";
        
        if (mysqli_query($conn, $order_query)) {
            $order_id = mysqli_insert_id($conn);
            
            // Insert order items
            foreach ($_SESSION['cart'] as $item) {
                $product_id = $item['id'];
                $quantity = $item['quantity'];
                $price = $item['price'];
                
                $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                               VALUES ($order_id, $product_id, $quantity, $price)";
                mysqli_query($conn, $item_query);
            }
            
            // Clear cart
            unset($_SESSION['cart']);
            $success = true;
        } else {
            $error = 'Order placement failed. Please try again.';
        }
    }
}

$subtotal = get_cart_total();
$tax = $subtotal * 0.08;
$total = $subtotal + $tax;
?>

<?php include 'includes/header.php'; ?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Checkout</h2>
        
        <?php if ($success): ?>
        <div class="alert alert-success text-center">
            <i class="bi bi-check-circle fs-1"></i>
            <h4 class="mt-3">Order Placed Successfully!</h4>
            <p>Your order has been received and will be prepared shortly.</p>
            <a href="index.php" class="btn btn-primary mt-3">Continue Shopping</a>
        </div>
        <?php else: ?>
        
        <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card p-4">
                    <h4 class="mb-4">Delivery Information</h4>
                    <form method="POST" action="checkout.php">
                        <div class="mb-3">
                            <label class="form-label">Delivery Address</label>
                            <textarea class="form-control" name="address" rows="3" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" name="payment_method" required>
                                <option value="Cash">Cash on Delivery</option>
                                <option value="Card">Credit/Debit Card</option>
                                <option value="Online">Online Payment</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">Place Order</button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="order-summary">
                    <h4 class="mb-4">Order Summary</h4>
                    
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?></span>
                        <span><?php echo format_price($item['price'] * $item['quantity']); ?></span>
                    </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span><?php echo format_price($subtotal); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (8%):</span>
                        <span><?php echo format_price($tax); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong class="text-success fs-4"><?php echo format_price($total); ?></strong>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
