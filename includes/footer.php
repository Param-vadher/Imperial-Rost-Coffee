    <!-- Footer -->
    <footer class="footer-modern">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <!-- Brand Section -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-brand">
                            <img src="LOGO/logoEmp.png" alt="Imperial Rost" class="footer-logo mb-3">
                            <p class="footer-description">Handcrafted beverages made with passion and the finest ingredients. Your perfect cup awaits.</p>
                            <div class="social-links-footer mt-4">
                                <a href="#" class="social-link-footer"><i class="bi bi-facebook"></i></a>
                                <a href="#" class="social-link-footer"><i class="bi bi-instagram"></i></a>
                                <a href="#" class="social-link-footer"><i class="bi bi-twitter"></i></a>
                                <a href="#" class="social-link-footer"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="footer-heading">Quick Links</h5>
                        <ul class="footer-links">
                            <li><a href="index.php"><i class="bi bi-chevron-right"></i> Home</a></li>
                            <li><a href="menu.php"><i class="bi bi-chevron-right"></i> Menu</a></li>
                            <li><a href="about.php"><i class="bi bi-chevron-right"></i> About Us</a></li>
                            <li><a href="rewards.php"><i class="bi bi-chevron-right"></i> Rewards</a></li>
                            <li><a href="contact.php"><i class="bi bi-chevron-right"></i> Contact</a></li>
                        </ul>
                    </div>
                    
                    <!-- Customer Service -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h5 class="footer-heading">Customer Service</h5>
                        <ul class="footer-links">
                            <li><a href="#"><i class="bi bi-chevron-right"></i> FAQ</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Shipping Info</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Returns</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Privacy Policy</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Terms & Conditions</a></li>
                        </ul>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <h5 class="footer-heading">Get In Touch</h5>
                        <ul class="footer-contact">
                            <li>
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>A1, AR Mall, Surat, Gujarat</span>
                            </li>
                            <li>
                                <i class="bi bi-telephone-fill"></i>
                                <span>+91 82386 50390</span>
                            </li>
                            <li>
                                <i class="bi bi-envelope-fill"></i>
                                <span>info@imperialrost.com</span>
                            </li>
                            <li>
                                <i class="bi bi-clock-fill"></i>
                                <span>Mon-Sun: 7am - 10pm</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; 2026 Imperial Rost. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="mb-0">Made with <i class="bi bi-heart-fill text-danger"></i> by Imperial Rost Team</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <style>
    .footer-modern {
        background: linear-gradient(135deg, var(--dark-green) 0%, #0d1f1a 100%);
        color: white;
        margin-top: 4rem;
    }
    
    .footer-top {
        padding: 4rem 0 2rem;
    }
    
    .footer-logo {
        height: 70px;
        width: auto;
        object-fit: contain;
    }
    
    .footer-description {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.8;
        font-size: 0.95rem;
    }
    
    .social-links-footer {
        display: flex;
        gap: 1rem;
    }
    
    .social-link-footer {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        transition: var(--transition-smooth);
        text-decoration: none;
    }
    
    .social-link-footer:hover {
        background: var(--gold);
        transform: translateY(-3px);
        color: white;
    }
    
    .footer-heading {
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.75rem;
    }
    
    .footer-heading::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--gold);
        border-radius: 2px;
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 0.75rem;
    }
    
    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: var(--transition-fast);
        display: flex;
        align-items: center;
        font-size: 0.95rem;
    }
    
    .footer-links a:hover {
        color: var(--gold);
        padding-left: 5px;
    }
    
    .footer-links a i {
        font-size: 0.7rem;
        margin-right: 0.5rem;
    }
    
    .footer-contact {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-contact li {
        display: flex;
        align-items: start;
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
    }
    
    .footer-contact i {
        color: var(--gold);
        font-size: 1.1rem;
        margin-right: 1rem;
        margin-top: 0.2rem;
    }
    
    .footer-bottom {
        background: rgba(0, 0, 0, 0.3);
        padding: 1.5rem 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .footer-bottom p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        margin: 0;
    }
    
    @media (max-width: 768px) {
        .footer-top {
            padding: 3rem 0 1rem;
        }
        
        .footer-heading::after {
            width: 100%;
        }
    }
    </style>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
