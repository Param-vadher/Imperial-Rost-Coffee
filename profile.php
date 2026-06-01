<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = 'My Profile - Imperial Rost';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle profile picture upload
if (isset($_POST['upload_picture'])) {
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_picture']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $filetype;
            $upload_path = 'uploads/profiles/' . $new_filename;
            
            // Create directory if it doesn't exist
            if (!file_exists('uploads/profiles')) {
                mkdir('uploads/profiles', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                $update = "UPDATE users SET profile_picture = '$upload_path' WHERE id = $user_id";
                if (mysqli_query($conn, $update)) {
                    $_SESSION['profile_picture'] = $upload_path;
                    $success = 'Profile picture updated successfully!';
                } else {
                    $error = 'Failed to update profile picture in database.';
                }
            } else {
                $error = 'Failed to upload profile picture.';
            }
        } else {
            $error = 'Invalid file type. Only JPG, JPEG, PNG & GIF allowed.';
        }
    }
}

// Handle profile update
if (isset($_POST['update_profile'])) {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);
    
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } else {
        // Check if email exists for other users
        $check = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
        $result = mysqli_query($conn, $check);
        
        if (mysqli_num_rows($result) > 0) {
            $error = 'Email already in use by another account.';
        } else {
            $update = "UPDATE users SET name = '$name', email = '$email', phone = '$phone', address = '$address' WHERE id = $user_id";
            if (mysqli_query($conn, $update)) {
                $_SESSION['user_name'] = $name;
                $success = 'Profile updated successfully!';
            } else {
                $error = 'Failed to update profile.';
            }
        }
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password)) {
        $error = 'All password fields are required.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match.';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters.';
    } else {
        $query = "SELECT password FROM users WHERE id = $user_id";
        $result = mysqli_query($conn, $query);
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($current_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
            if (mysqli_query($conn, $update)) {
                $success = 'Password changed successfully!';
            } else {
                $error = 'Failed to change password.';
            }
        } else {
            $error = 'Current password is incorrect.';
        }
    }
}

// Get user data
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

include 'includes/header.php';
?>

<!-- Profile Section -->
<section class="profile-section py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="profile-sidebar">
                    <!-- Profile Picture -->
                    <div class="profile-pic-container">
                        <?php if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])): ?>
                            <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Picture" class="profile-pic">
                        <?php else: ?>
                            <div class="profile-pic-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>
                        <button class="btn-edit-pic" data-bs-toggle="modal" data-bs-target="#uploadPicModal">
                            <i class="bi bi-camera-fill"></i>
                        </button>
                    </div>
                    
                    <h4 class="text-center mt-3 mb-1"><?php echo $user['name']; ?></h4>
                    <p class="text-center text-muted small"><?php echo $user['email']; ?></p>
                    
                    <!-- Navigation -->
                    <div class="profile-nav">
                        <a href="#profile-info" class="profile-nav-item active" data-tab="profile-info">
                            <i class="bi bi-person me-2"></i>Profile Info
                        </a>
                        <a href="#change-password" class="profile-nav-item" data-tab="change-password">
                            <i class="bi bi-lock me-2"></i>Change Password
                        </a>
                        <a href="orders.php" class="profile-nav-item">
                            <i class="bi bi-bag-check me-2"></i>My Orders
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Profile Info Tab -->
                <div class="profile-tab-content active" id="profile-info">
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <h5><i class="bi bi-person-circle me-2"></i>Personal Information</h5>
                        </div>
                        <div class="profile-card-body">
                            <form method="POST" action="profile.php">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control-profile" name="name" value="<?php echo $user['name']; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-control-profile" name="email" value="<?php echo $user['email']; ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control-profile" name="phone" value="<?php echo $user['phone']; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Member Since</label>
                                        <input type="text" class="form-control-profile" value="<?php echo date('F d, Y', strtotime($user['created_at'])); ?>" readonly>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control-profile" name="address" rows="3"><?php echo $user['address']; ?></textarea>
                                    </div>
                                </div>
                                <button type="submit" name="update_profile" class="btn-primary-modern">
                                    <i class="bi bi-check-lg me-2"></i>Save Changes
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Change Password Tab -->
                <div class="profile-tab-content" id="change-password">
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <h5><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
                        </div>
                        <div class="profile-card-body">
                            <form method="POST" action="profile.php">
                                <div class="mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" class="form-control-profile" name="current_password" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control-profile" name="new_password" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control-profile" name="confirm_password" required>
                                </div>
                                <button type="submit" name="change_password" class="btn-primary-modern">
                                    <i class="bi bi-key me-2"></i>Update Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upload Picture Modal -->
<div class="modal fade" id="uploadPicModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-camera me-2"></i>Upload Profile Picture</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="profile.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <?php if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])): ?>
                            <img src="<?php echo $user['profile_picture']; ?>" alt="Current Picture" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 150px; height: 150px; background: var(--light-green); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-green);">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Choose Picture</label>
                        <input type="file" class="form-control" name="profile_picture" accept="image/*" required>
                        <small class="text-muted">Allowed: JPG, JPEG, PNG, GIF (Max 5MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="upload_picture" class="btn-primary-modern">
                        <i class="bi bi-upload me-2"></i>Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.profile-section {
    background: #f8f9fa;
    min-height: 70vh;
}

.profile-sidebar {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.profile-pic-container {
    position: relative;
    width: 150px;
    height: 150px;
    margin: 0 auto;
}

.profile-pic, .profile-pic-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--light-green);
}

.profile-pic-placeholder {
    background: var(--light-green);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: var(--primary-green);
}

.btn-edit-pic {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary-green);
    color: white;
    border: 3px solid white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition-smooth);
}

.btn-edit-pic:hover {
    background: var(--dark-green);
    transform: scale(1.1);
}

.profile-nav {
    margin-top: 2rem;
}

.profile-nav-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    color: var(--dark-charcoal);
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 0.5rem;
    transition: var(--transition-smooth);
}

.profile-nav-item:hover, .profile-nav-item.active {
    background: var(--light-green);
    color: var(--primary-green);
}

.profile-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 2rem;
}

.profile-card-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.profile-card-header h5 {
    margin: 0;
    color: var(--dark-charcoal);
    font-weight: 600;
}

.profile-card-body {
    padding: 2rem;
}

.form-control-profile {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 1rem;
    transition: var(--transition-smooth);
}

.form-control-profile:focus {
    outline: none;
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(0,112,74,0.1);
}

.form-label {
    font-weight: 600;
    color: var(--dark-charcoal);
    margin-bottom: 0.5rem;
}

.btn-primary-modern {
    background: var(--primary-green);
    color: white;
    padding: 0.75rem 2rem;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition-smooth);
}

.btn-primary-modern:hover {
    background: var(--dark-green);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,112,74,0.3);
}

.profile-tab-content {
    display: none;
}

.profile-tab-content.active {
    display: block;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.profile-nav-item[data-tab]');
    const tabs = document.querySelectorAll('.profile-tab-content');
    
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all items
            navItems.forEach(nav => nav.classList.remove('active'));
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Show corresponding tab
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
