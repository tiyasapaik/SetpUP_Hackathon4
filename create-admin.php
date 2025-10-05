<?php
require_once 'config/config.php';

$message = '';
$messageType = '';

// Check if admin user already exists
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = 'admin@smartupsell.com'");
    $stmt->execute();
    $existingAdmin = $stmt->fetch();
    
    if ($existingAdmin) {
        $message = "Admin user already exists! You can login with: admin@smartupsell.com / admin123";
        $messageType = "info";
    }
} catch (Exception $e) {
    // Database might not exist yet
    $message = "Database connection failed. Please run quick-setup.php first.";
    $messageType = "error";
}

// Create admin user if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
    try {
        $db = getDB();
        
        // Check if users table exists
        $stmt = $db->query("SHOW TABLES LIKE 'users'");
        if (!$stmt->fetch()) {
            // Create users table if it doesn't exist
            $createTable = "
                CREATE TABLE users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) UNIQUE NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    role ENUM('user', 'admin') DEFAULT 'user',
                    status ENUM('active', 'inactive') DEFAULT 'active',
                    remember_token VARCHAR(255) NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                )
            ";
            $db->exec($createTable);
        }
        
        // Hash the password
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        
        // Insert or update admin user
        $stmt = $db->prepare("
            INSERT INTO users (name, email, password, role, status) 
            VALUES (?, ?, ?, 'admin', 'active')
            ON DUPLICATE KEY UPDATE 
            password = VALUES(password),
            role = 'admin',
            status = 'active'
        ");
        
        $stmt->execute(['Admin User', 'admin@smartupsell.com', $hashedPassword]);
        
        $message = "Admin user created successfully! You can now login with: admin@smartupsell.com / admin123";
        $messageType = "success";
        
    } catch (Exception $e) {
        $message = "Error creating admin user: " . $e->getMessage();
        $messageType = "error";
    }
}

$pageTitle = 'Create Admin User - SetpUP';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- MDBootstrap 5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .setup-card {
            max-width: 500px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg setup-card">
                    <div class="card-header bg-primary text-white text-center">
                        <h2 class="mb-0">
                            <i class="fas fa-user-shield me-2"></i>Create Admin User
                        </h2>
                        <p class="mb-0 mt-2 opacity-75">Setup your admin account for SetpUP</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType === 'error' ? 'danger' : ($messageType === 'success' ? 'success' : 'info'); ?>" role="alert">
                                <i class="fas fa-<?php echo $messageType === 'error' ? 'exclamation-circle' : ($messageType === 'success' ? 'check-circle' : 'info-circle'); ?> me-2"></i>
                                <?php echo htmlspecialchars($message); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <h5><i class="fas fa-info-circle text-primary me-2"></i>Admin Credentials</h5>
                            <div class="bg-light p-3 rounded">
                                <strong>Email:</strong> admin@smartupsell.com<br>
                                <strong>Password:</strong> admin123<br>
                                <strong>Role:</strong> Administrator
                            </div>
                        </div>
                        
                        <?php if (!$existingAdmin): ?>
                        <form method="POST">
                            <div class="d-grid mb-3">
                                <button type="submit" name="create_admin" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Create Admin User
                                </button>
                            </div>
                        </form>
                        <?php endif; ?>
                        
                        <div class="text-center">
                            <a href="login.php" class="btn btn-outline-primary me-2">
                                <i class="fas fa-sign-in-alt me-1"></i>Go to Login
                            </a>
                            <a href="quick-setup.php" class="btn btn-outline-secondary">
                                <i class="fas fa-database me-1"></i>Database Setup
                            </a>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <h6><i class="fas fa-list-check text-success me-2"></i>Setup Checklist</h6>
                            <div class="text-start">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="xampp" checked disabled>
                                    <label class="form-check-label text-success" for="xampp">
                                        <i class="fas fa-server me-1"></i>XAMPP Running
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="database" <?php echo $messageType !== 'error' ? 'checked' : ''; ?> disabled>
                                    <label class="form-check-label <?php echo $messageType !== 'error' ? 'text-success' : 'text-muted'; ?>" for="database">
                                        <i class="fas fa-database me-1"></i>Database Connection
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="admin" <?php echo $existingAdmin || $messageType === 'success' ? 'checked' : ''; ?> disabled>
                                    <label class="form-check-label <?php echo $existingAdmin || $messageType === 'success' ? 'text-success' : 'text-muted'; ?>" for="admin">
                                        <i class="fas fa-user-shield me-1"></i>Admin User Created
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer text-center bg-light">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            After creating the admin user, you can access the admin panel
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-redirect to login after successful creation
            <?php if ($messageType === 'success'): ?>
            setTimeout(function() {
                if (confirm('Admin user created! Go to login page now?')) {
                    window.location.href = 'login.php';
                }
            }, 2000);
            <?php endif; ?>
            
            console.log('✅ SetpUP Admin Creation Page Loaded');
        });
    </script>
</body>
</html>
