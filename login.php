<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'Login - Imperial Rost';

if (is_logged_in()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['profile_picture'] = $user['profile_picture'];
                
                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            } else {
                $error = 'Invalid email or password';
            }
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="LOGO/feviconemp.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<section class="modern-auth-wrapper">
    <div class="modern-auth-card">
        <div class="row g-0 h-100">
            <!-- Left Column - Image Panel -->
            <div class="col-lg-6 auth-image-panel">
                <div class="auth-overlay-content">
                    <h1 class="auth-panel-title">Welcome Back!</h1>
                    <p class="auth-panel-text">Login to access your rewards, order history, and exclusive offers.</p>
                </div>
            </div>
            
            <!-- Right Column - Form Panel -->
            <div class="col-lg-6 auth-form-panel">
                <div class="auth-form-wrapper">
                    <!-- Header -->
                    <div class="auth-header">
                        <h2 class="auth-form-title">Sign In</h2>
                        <p class="auth-form-subtitle">Access your Imperial Rost account</p>
                    </div>
                    
                    <!-- Error Message -->
                    <?php if ($error): ?>
                    <div class="alert alert-danger rounded-3"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <!-- Sign In Form -->
                    <form method="POST" action="login.php" class="modern-auth-form">
                        <!-- Email Field -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Email Address</label>
                            <div class="input-wrapper-modern">
                                <i class="bi bi-envelope input-icon"></i>
                                <input type="email" 
                                       class="form-control-modern" 
                                       name="email" 
                                       placeholder="Enter your email"
                                       required>
                            </div>
                        </div>
                        
                        <!-- Password Field -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Password</label>
                            <div class="input-wrapper-modern">
                                <i class="bi bi-lock-fill input-icon"></i>
                                <input type="password" 
                                       class="form-control-modern" 
                                       name="password" 
                                       id="modernPassword"
                                       placeholder="Enter your password"
                                       required>
                                <button class="password-toggle" type="button" onclick="toggleModernPassword()">
                                    <i class="bi bi-eye" id="modernPasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Remember Me & Forgot Password -->
                        <div class="form-options">
                            <div class="form-check-modern">
                                <input type="checkbox" id="rememberMe" class="form-check-input">
                                <label for="rememberMe" class="form-check-label">Remember me</label>
                            </div>
                            <a href="#" class="forgot-link">Forgot Password?</a>
                        </div>
                        
                        <!-- Sign In Button -->
                        <button type="submit" class="btn-modern-primary">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Sign In
                        </button>
                    </form>
                    
                    <!-- Divider -->
                    <div class="auth-divider">
                        <span>OR</span>
                    </div>
                    
                    <!-- Social Login Buttons -->
                    <div class="social-login-buttons">
                        <button type="button" class="btn-social-login">
                            <i class="bi bi-google"></i>
                            Continue with Google
                        </button>
                        <button type="button" class="btn-social-login">
                            <i class="bi bi-facebook"></i>
                            Continue with Facebook
                        </button>
                    </div>
                    
                    <!-- Sign Up Link -->
                    <div class="auth-footer-text">
                        Don't have an account? <a href="register.php" class="signup-link">Sign Up</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleModernPassword() {
    const passwordField = document.getElementById('modernPassword');
    const icon = document.getElementById('modernPasswordIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
