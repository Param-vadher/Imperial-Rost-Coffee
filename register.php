<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email exists
        $check = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check);
        
        if (mysqli_num_rows($result) > 0) {
            $error = 'Email already registered';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (name, email, phone, password, role) VALUES ('$name', '$email', '$phone', '$hashed_password', 'user')";
            
            if (mysqli_query($conn, $query)) {
                $success = true;
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Imperial Rost</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="LOGO/feviconemp.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="modern-auth-wrapper">
    <div class="modern-auth-card">
        <div class="row g-0 h-100">
            <!-- Left Side - Image Panel -->
            <div class="col-lg-6 auth-image-panel">
                <div class="auth-overlay-content">
                    <h1 class="auth-panel-title">Join Us Today!</h1>
                    <p class="auth-panel-text">Create an account to enjoy exclusive rewards, personalized recommendations, and seamless ordering.</p>
                </div>
            </div>
            
            <!-- Right Side - Form Panel -->
            <div class="col-lg-6 auth-form-panel">
                <div class="auth-form-wrapper">
                    <!-- Header -->
                    <div class="auth-header">
                        <h2 class="auth-form-title">Create Account</h2>
                        <p class="auth-form-subtitle">Sign up for your Imperial Rost account</p>
                    </div>
                    
                    <!-- Error Message -->
                    <?php if ($error): ?>
                    <div class="alert alert-danger rounded-3">
                        <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo $error; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Success Message -->
                    <?php if ($success): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i> 
                        Registration successful! <a href="login.php" class="alert-link fw-bold">Sign in here</a>
                    </div>
                    <?php else: ?>
                    
                    <form method="POST" action="register.php" class="modern-auth-form">
                        <!-- Full Name Field -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Full Name</label>
                            <div class="input-wrapper-modern">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" 
                                       class="form-control-modern" 
                                       name="name" 
                                       placeholder="Enter your full name"
                                       required>
                            </div>
                        </div>
                        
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
                        
                        <!-- Phone Field -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Phone Number (Optional)</label>
                            <div class="input-wrapper-modern">
                                <i class="bi bi-telephone input-icon"></i>
                                <input type="tel" 
                                       class="form-control-modern" 
                                       name="phone" 
                                       placeholder="Enter your phone number">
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
                                       id="modernRegisterPassword"
                                       placeholder="Create a password"
                                       required>
                                <button class="password-toggle" type="button" onclick="toggleModernPassword('modernRegisterPassword')">
                                    <i class="bi bi-eye" id="modernRegisterPasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Confirm Password Field -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">Confirm Password</label>
                            <div class="input-wrapper-modern">
                                <i class="bi bi-lock-fill input-icon"></i>
                                <input type="password" 
                                       class="form-control-modern" 
                                       name="confirm_password" 
                                       id="modernConfirmPassword"
                                       placeholder="Confirm your password"
                                       required>
                                <button class="password-toggle" type="button" onclick="toggleModernPassword('modernConfirmPassword')">
                                    <i class="bi bi-eye" id="modernConfirmPasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Terms Agreement -->
                        <div class="form-check-modern" style="margin-bottom: 1.5rem;">
                            <input type="checkbox" id="agreeTerms" class="form-check-input" required>
                            <label for="agreeTerms" class="form-check-label">
                                I agree to the <a href="#" class="forgot-link">Terms & Conditions</a>
                            </label>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn-modern-primary">
                            <i class="bi bi-person-plus"></i>
                            Create Account
                        </button>
                    </form>
                    
                    <?php endif; ?>
                    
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
                    
                    <!-- Sign In Link -->
                    <div class="auth-footer-text">
                        Already have an account? <a href="login.php" class="signup-link">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleModernPassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + 'Icon');
    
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
