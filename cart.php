<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Shopping Cart - Imperial Rost';

// Handle remove item
if (isset($_GET['remove'])) {
    $key = intval($_GET['remove']);
    unset($_SESSION['cart'][$key]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header('Location: cart.php');
    exit();
}

// Calculate totals
$subtotal = get_cart_total();
$tax = $subtotal * 0.08; // 8% tax
$total = $subtotal + $tax;
?>

<?php include 'includes/header.php'; ?>

<!-- Cart Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Shopping Cart</h2>
        
        <?php if (empty($_SESSION['cart'])): ?>
        <!-- Empty Cart -->
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 5rem; color: #ccc;"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <p class="text-muted">Add some delicious items to get started!</p>
            <a href="menu.php" class="btn btn-primary mt-3">Browse Menu</a>
        </div>
        <?php else: ?>
        
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8">
                <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                <div class="cart-item" data-key="<?php echo $key; ?>">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="img-fluid rounded">
                        </div>
                        <div class="col-md-4">
                            <h5><?php echo $item['name']; ?></h5>
                            <p class="text-muted mb-0 unit-price" data-price="<?php echo $item['price']; ?>">
                                <?php echo format_price($item['price']); ?>
                            </p>
                        </div>
                        <div class="col-md-3">
                            <div class="quantity-control-modern">
                                <button type="button" class="qty-btn qty-minus" data-key="<?php echo $key; ?>">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" 
                                       class="qty-input" 
                                       value="<?php echo $item['quantity']; ?>" 
                                       min="1" 
                                       max="10" 
                                       data-key="<?php echo $key; ?>"
                                       readonly>
                                <button type="button" class="qty-btn qty-plus" data-key="<?php echo $key; ?>">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <p class="item-total-price mb-0 fw-bold text-primary">
                                <?php echo format_price($item['price'] * $item['quantity']); ?>
                            </p>
                        </div>
                        <div class="col-md-1 text-end">
                            <a href="cart.php?remove=<?php echo $key; ?>" 
                               class="btn-remove text-danger" 
                               onclick="return confirm('Remove this item?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="mt-4">
                    <a href="menu.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="order-summary">
                    <h4 class="mb-4">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="cart-subtotal">₹<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (8%):</span>
                        <span id="cart-tax">₹<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total:</strong>
                        <strong class="text-success fs-4" id="cart-total">₹<?php echo number_format($total, 2); ?></strong>
                    </div>
                    <a href="checkout.php" class="btn btn-primary w-100 py-3">
                        <i class="bi bi-lock me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.quantity-control-modern {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    background: #f8f9fa;
    border-radius: 12px;
    padding: 0.25rem;
}

.qty-btn {
    width: 35px;
    height: 35px;
    border: none;
    background: white;
    border-radius: 8px;
    color: var(--primary-green);
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.qty-btn:hover {
    background: var(--primary-green);
    color: white;
    transform: scale(1.05);
}

.qty-btn:active {
    transform: scale(0.95);
}

.qty-input {
    width: 50px;
    height: 35px;
    border: none;
    background: white;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
    font-size: 1rem;
    color: var(--dark-charcoal);
}

.btn-remove {
    font-size: 1.2rem;
    padding: 0.5rem;
    transition: all 0.2s ease;
    text-decoration: none;
}

.btn-remove:hover {
    transform: scale(1.2);
}

.item-total-price {
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.price-updating {
    opacity: 0.5;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const qtyButtons = document.querySelectorAll('.qty-btn');
    
    qtyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const key = this.getAttribute('data-key');
            const cartItem = document.querySelector(`.cart-item[data-key="${key}"]`);
            const qtyInput = cartItem.querySelector('.qty-input');
            const currentQty = parseInt(qtyInput.value);
            let newQty = currentQty;
            
            if (this.classList.contains('qty-minus') && currentQty > 1) {
                newQty = currentQty - 1;
            } else if (this.classList.contains('qty-plus') && currentQty < 10) {
                newQty = currentQty + 1;
            }
            
            if (newQty !== currentQty) {
                updateQuantity(key, newQty, cartItem);
            }
        });
    });
    
    function updateQuantity(key, quantity, cartItem) {
        const itemTotalEl = cartItem.querySelector('.item-total-price');
        itemTotalEl.classList.add('price-updating');
        
        // Update quantity input
        cartItem.querySelector('.qty-input').value = quantity;
        
        // Send AJAX request
        fetch('update_cart_quantity.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `key=${key}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update item total
                itemTotalEl.textContent = '₹' + data.item_total;
                itemTotalEl.classList.remove('price-updating');
                
                // Update cart summary
                document.getElementById('cart-subtotal').textContent = '₹' + data.subtotal;
                document.getElementById('cart-tax').textContent = '₹' + data.tax;
                document.getElementById('cart-total').textContent = '₹' + data.total;
                
                // Update cart badge
                const cartBadge = document.querySelector('.cart-badge-new');
                if (cartBadge) {
                    cartBadge.textContent = data.cart_count;
                }
                
                // Add success animation
                itemTotalEl.style.color = 'var(--primary-green)';
                setTimeout(() => {
                    itemTotalEl.style.color = '';
                }, 500);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            itemTotalEl.classList.remove('price-updating');
            alert('Failed to update quantity. Please try again.');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
