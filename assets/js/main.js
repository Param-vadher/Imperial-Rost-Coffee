// Imperial Rost - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Add to Cart functionality
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.id;
            const productName = this.dataset.name;
            const productPrice = this.dataset.price;
            const productImage = this.dataset.image;
            
            // Send AJAX request
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${productId}&name=${encodeURIComponent(productName)}&price=${productPrice}&image=${encodeURIComponent(productImage)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count
                    const cartBadge = document.querySelector('.cart-badge');
                    if (cartBadge) {
                        cartBadge.textContent = data.count;
                    } else {
                        // Create badge if doesn't exist
                        const cartLink = document.querySelector('a[href="cart.php"]');
                        if (cartLink) {
                            const badge = document.createElement('span');
                            badge.className = 'cart-badge';
                            badge.textContent = data.count;
                            cartLink.appendChild(badge);
                        }
                    }
                    
                    // Show success feedback
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check-circle"></i> Added!';
                    this.classList.add('btn-success');
                    this.classList.remove('btn-primary');
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.classList.remove('btn-success');
                        this.classList.add('btn-primary');
                    }, 1500);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
    
    // Quantity controls in cart
    const qtyMinusButtons = document.querySelectorAll('.qty-minus');
    const qtyPlusButtons = document.querySelectorAll('.qty-plus');
    
    qtyMinusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const key = this.dataset.key;
            const input = document.querySelector(`input[name="quantity[${key}]"]`);
            if (input && parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        });
    });
    
    qtyPlusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const key = this.dataset.key;
            const input = document.querySelector(`input[name="quantity[${key}]"]`);
            if (input && parseInt(input.value) < 10) {
                input.value = parseInt(input.value) + 1;
            }
        });
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = this.getAttribute('href');
            if (target !== '#' && document.querySelector(target)) {
                e.preventDefault();
                document.querySelector(target).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
});
