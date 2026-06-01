<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'About Us - Imperial Rost';
?>

<?php include 'includes/header.php'; ?>

<!-- About Header -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="display-4 fw-bold" style="color: var(--primary-green);">About Us</h1>
        <p class="lead text-muted">Brewing happiness since day one</p>
    </div>
</section>

<!-- Story Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600" class="img-fluid rounded shadow" alt="Imperial Rost">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title">Our Story</h2>
                <p class="text-muted">It started with a passion for coffee and a dream to create a space where people could enjoy premium beverages in a warm, welcoming environment.</p>
                <p class="text-muted">Today, we're proud to serve handcrafted drinks made with the finest beans from around the world, prepared by our expert baristas who truly care about your experience.</p>
                <p class="text-muted">Every cup tells a story, and we're honored to be part of yours.</p>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our Values</h2>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <i class="bi bi-award-fill text-success" style="font-size: 3rem;"></i>
                <h4 class="mt-3">Quality First</h4>
                <p class="text-muted">We never compromise on the quality of our beans, ingredients, or service.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-heart-fill text-success" style="font-size: 3rem;"></i>
                <h4 class="mt-3">Customer Love</h4>
                <p class="text-muted">Your satisfaction is our priority. We treat every customer like family.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-globe text-success" style="font-size: 3rem;"></i>
                <h4 class="mt-3">Sustainability</h4>
                <p class="text-muted">We source ethically and work towards a better planet for future generations.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
