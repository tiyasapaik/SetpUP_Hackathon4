<?php
require_once 'config/config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('/login.php');
}

$user = getCurrentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $db = getDB();
            
            // Check if email is already taken by another user
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user['id']]);
            
            if ($stmt->fetch()) {
                $error = 'This email is already taken by another user.';
            } else {
                // If password change is requested
                if (!empty($newPassword)) {
                    if (empty($currentPassword)) {
                        $error = 'Current password is required to change password.';
                    } elseif (!verifyPassword($currentPassword, $user['password'])) {
                        $error = 'Current password is incorrect.';
                    } elseif (strlen($newPassword) < 6) {
                        $error = 'New password must be at least 6 characters long.';
                    } elseif ($newPassword !== $confirmPassword) {
                        $error = 'New passwords do not match.';
                    } else {
                        // Update with new password
                        $hashedPassword = hashPassword($newPassword);
                        $stmt = $db->prepare("UPDATE users SET name = ?, email = ?, password = ?, updated_at = NOW() WHERE id = ?");
                        $stmt->execute([$name, $email, $hashedPassword, $user['id']]);
                        $success = 'Profile and password updated successfully!';
                    }
                } else {
                    // Update without password change
                    $stmt = $db->prepare("UPDATE users SET name = ?, email = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$name, $email, $user['id']]);
                    $success = 'Profile updated successfully!';
                }
                
                if (empty($error)) {
                    // Update session data
                    $_SESSION['user_name'] = $name;
                    
                    // Refresh user data
                    $user = getCurrentUser();
                }
            }
        } catch (Exception $e) {
            error_log("Profile update error: " . $e->getMessage());
            $error = 'An error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Profile - Smart Upsell SaaS';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Desktop Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">
                    <i class="fas fa-rocket"></i>
                    Smart Upsell
                </a>
                
                <nav class="nav-menu">
                    <a href="/">Home</a>
                    <a href="/products.php">Products</a>
                    <a href="/categories.php">Categories</a>
                    <a href="/dashboard.php">Dashboard</a>
                </nav>
                
                <div class="header-actions">
                    <button class="theme-toggle" title="Toggle theme">
                        <i class="fas fa-moon"></i>
                    </button>
                    
                    <a href="/cart.php" class="btn btn-outline">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                    
                    <div class="user-menu">
                        <a href="/profile.php" class="btn btn-secondary active">
                            <i class="fas fa-user"></i>
                            <?php echo htmlspecialchars($user['name']); ?>
                        </a>
                        <a href="/logout.php" class="btn btn-outline">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile AppBar -->
    <div class="app-bar">
        <div class="app-bar-content">
            <a href="/" class="logo">
                <i class="fas fa-rocket"></i>
                Smart Upsell
            </a>
            
            <div class="app-bar-actions">
                <button class="theme-toggle" title="Toggle theme">
                    <i class="fas fa-moon"></i>
                </button>
                
                <a href="/dashboard.php" class="btn btn-sm btn-outline">
                    <i class="fas fa-tachometer-alt"></i>
                </a>
            </div>
        </div>
    </div>

    <main>
        <!-- Page Header -->
        <section class="page-header" style="background: var(--bg-secondary); padding: var(--spacing-xl) 0;">
            <div class="container">
                <div class="row align-center">
                    <div class="col-12">
                        <h1><i class="fas fa-user-edit"></i> Profile Settings</h1>
                        <p class="text-muted">Manage your account information and preferences</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Profile Content -->
        <section class="profile-section" style="padding: var(--spacing-xl) 0;">
            <div class="container">
                <div class="row justify-center">
                    <div class="col-8">
                        <div class="profile-card card">
                            <div class="card-header">
                                <h2>Account Information</h2>
                                <p class="text-muted">Update your personal details and security settings</p>
                            </div>
                            
                            <div class="card-body">
                                <?php if ($error): ?>
                                    <div class="alert alert-error" style="background: var(--error-color); color: white; padding: var(--spacing-md); border-radius: var(--radius-md); margin-bottom: var(--spacing-lg);">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <?php echo htmlspecialchars($error); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($success): ?>
                                    <div class="alert alert-success" style="background: var(--success-color); color: white; padding: var(--spacing-md); border-radius: var(--radius-md); margin-bottom: var(--spacing-lg);">
                                        <i class="fas fa-check-circle"></i>
                                        <?php echo htmlspecialchars($success); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" class="profile-form">
                                    <!-- Basic Information -->
                                    <div class="form-section" style="margin-bottom: var(--spacing-xl);">
                                        <h3 style="margin-bottom: var(--spacing-lg); padding-bottom: var(--spacing-sm); border-bottom: 1px solid var(--border-color);">
                                            <i class="fas fa-user"></i>
                                            Basic Information
                                        </h3>
                                        
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label">
                                                        <i class="fas fa-user"></i>
                                                        Full Name
                                                    </label>
                                                    <input type="text" id="name" name="name" class="form-control" 
                                                           placeholder="Enter your full name" 
                                                           value="<?php echo htmlspecialchars($user['name']); ?>" 
                                                           required>
                                                </div>
                                            </div>
                                            
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label">
                                                        <i class="fas fa-envelope"></i>
                                                        Email Address
                                                    </label>
                                                    <input type="email" id="email" name="email" class="form-control" 
                                                           placeholder="Enter your email" 
                                                           value="<?php echo htmlspecialchars($user['email']); ?>" 
                                                           required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="account-info" style="background: var(--bg-secondary); padding: var(--spacing-md); border-radius: var(--radius-md); margin-top: var(--spacing-lg);">
                                            <div class="row">
                                                <div class="col-6">
                                                    <small class="text-muted">
                                                        <strong>Account Type:</strong> <?php echo ucfirst($user['role']); ?>
                                                    </small>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted">
                                                        <strong>Member Since:</strong> <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Password Change -->
                                    <div class="form-section" style="margin-bottom: var(--spacing-xl);">
                                        <h3 style="margin-bottom: var(--spacing-lg); padding-bottom: var(--spacing-sm); border-bottom: 1px solid var(--border-color);">
                                            <i class="fas fa-lock"></i>
                                            Change Password
                                        </h3>
                                        
                                        <p class="text-muted" style="margin-bottom: var(--spacing-lg);">
                                            Leave password fields empty if you don't want to change your password.
                                        </p>
                                        
                                        <div class="form-group">
                                            <label for="current_password" class="form-label">
                                                <i class="fas fa-key"></i>
                                                Current Password
                                            </label>
                                            <div class="password-input-wrapper" style="position: relative;">
                                                <input type="password" id="current_password" name="current_password" class="form-control" 
                                                       placeholder="Enter your current password">
                                                <button type="button" class="password-toggle" 
                                                        style="position: absolute; right: var(--spacing-md); top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); cursor: pointer;"
                                                        onclick="togglePassword('current_password')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="new_password" class="form-label">
                                                        <i class="fas fa-lock"></i>
                                                        New Password
                                                    </label>
                                                    <div class="password-input-wrapper" style="position: relative;">
                                                        <input type="password" id="new_password" name="new_password" class="form-control" 
                                                               placeholder="Enter new password (min. 6 characters)" 
                                                               minlength="6">
                                                        <button type="button" class="password-toggle" 
                                                                style="position: absolute; right: var(--spacing-md); top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); cursor: pointer;"
                                                                onclick="togglePassword('new_password')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="confirm_password" class="form-label">
                                                        <i class="fas fa-lock"></i>
                                                        Confirm New Password
                                                    </label>
                                                    <div class="password-input-wrapper" style="position: relative;">
                                                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                                                               placeholder="Confirm new password">
                                                        <button type="button" class="password-toggle" 
                                                                style="position: absolute; right: var(--spacing-md); top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); cursor: pointer;"
                                                                onclick="togglePassword('confirm_password')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="form-actions" style="display: flex; gap: var(--spacing-md); justify-content: flex-end;">
                                        <a href="/dashboard.php" class="btn btn-outline btn-lg">
                                            <i class="fas fa-times"></i>
                                            Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save"></i>
                                            Update Profile
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Danger Zone -->
                        <div class="danger-zone card" style="margin-top: var(--spacing-xl); border-color: var(--error-color);">
                            <div class="card-header" style="background: rgba(239, 68, 68, 0.1); border-bottom-color: var(--error-color);">
                                <h3 style="color: var(--error-color);">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Danger Zone
                                </h3>
                                <p class="text-muted">Irreversible actions that affect your account</p>
                            </div>
                            
                            <div class="card-body">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <h4>Delete Account</h4>
                                        <p class="text-muted">Permanently delete your account and all associated data. This action cannot be undone.</p>
                                    </div>
                                    <button class="btn btn-outline" style="border-color: var(--error-color); color: var(--error-color);" onclick="confirmDeleteAccount()">
                                        <i class="fas fa-trash"></i>
                                        Delete Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-nav">
        <div class="mobile-nav-items">
            <a href="/" class="mobile-nav-item">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="/products.php" class="mobile-nav-item">
                <i class="fas fa-th-large"></i>
                <span>Products</span>
            </a>
            <a href="/cart.php" class="mobile-nav-item">
                <i class="fas fa-shopping-cart"></i>
                <span>Cart</span>
                <span class="cart-count">0</span>
            </a>
            <a href="/profile.php" class="mobile-nav-item active">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </div>
    </nav>

    <script src="/assets/js/main.js"></script>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const toggle = input.nextElementSibling.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                toggle.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                toggle.className = 'fas fa-eye';
            }
        }
        
        function confirmDeleteAccount() {
            if (confirm('Are you sure you want to delete your account? This action cannot be undone and will permanently delete all your data.')) {
                if (confirm('This is your final warning. Are you absolutely sure you want to delete your account?')) {
                    // In a real implementation, you would send a request to delete the account
                    alert('Account deletion is not implemented in this demo.');
                }
            }
        }
        
        // Password strength validation
        document.getElementById('new_password').addEventListener('input', function(e) {
            const password = e.target.value;
            const confirmPassword = document.getElementById('confirm_password');
            
            if (password.length > 0 && password.length < 6) {
                e.target.setCustomValidity('Password must be at least 6 characters long');
            } else {
                e.target.setCustomValidity('');
            }
            
            // Check if passwords match
            if (confirmPassword.value && password !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Passwords do not match');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });
        
        document.getElementById('confirm_password').addEventListener('input', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = e.target.value;
            
            if (newPassword && confirmPassword && newPassword !== confirmPassword) {
                e.target.setCustomValidity('Passwords do not match');
            } else {
                e.target.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
