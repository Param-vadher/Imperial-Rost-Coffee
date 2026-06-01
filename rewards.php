<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Rewards - Imperial Rost';
?>

<?php include 'includes/header.php'; ?>

<section class="hero-section-small">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="mb-3">Imperial Rost Rewards</h1>
                <p class="lead">Earn points with every purchase and enjoy exclusive benefits!</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5 text-center">
                        <i class="bi bi-gift-fill text-success" style="font-size: 4rem;"></i>
                        <h3 class="mt-4 mb-3">Join Our Rewards Program</h3>
                        <p class="text-muted mb-4">Sign up today and start earning rewards on every purchase. Get exclusive offers, birthday treats, and early access to new products!</p>
                        <?php if (is_logged_in()): ?>
                            <h5 class="text-success">You're already a member!</h5>
                            <p class="text-muted">Your reward points: <strong>0</strong></p>
                        <?php else: ?>
                            <a href="register.php" class="btn btn-success btn-lg px-5">Join Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="reward-icon mb-3">
                            <i class="bi bi-star-fill text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title">Earn Points</h5>
                        <p class="card-text text-muted">Earn 1 point for every ₹10 spent. Collect points with every order and redeem them for free drinks and food.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="reward-icon mb-3">
                            <i class="bi bi-calendar-event text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title">Birthday Rewards</h5>
                        <p class="card-text text-muted">Get a special birthday treat on us! Receive a complimentary drink or pastry during your birthday month.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="reward-icon mb-3">
                            <i class="bi bi-lightning-fill text-danger" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="card-title">Exclusive Offers</h5>
                        <p class="card-text text-muted">Get early access to new products, seasonal items, and member-only promotions throughout the year.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h3 class="text-center mb-4">How It Works</h3>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker">1</div>
                        <div class="timeline-content">
                            <h5>Sign Up</h5>
                            <p class="text-muted">Create your free account in just a few clicks. No credit card required.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">2</div>
                        <div class="timeline-content">
                            <h5>Make Purchases</h5>
                            <p class="text-muted">Order your favorite drinks and food items online or in-store.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">3</div>
                        <div class="timeline-content">
                            <h5>Earn Points</h5>
                            <p class="text-muted">Automatically earn points with every purchase you make.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">4</div>
                        <div class="timeline-content">
                            <h5>Redeem Rewards</h5>
                            <p class="text-muted">Use your points to get free drinks, food, and exclusive merchandise.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
