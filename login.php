<?php
require_once 'config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('/dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && verifyPassword($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                // Set remember me cookie if requested
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', true, true);
                    
                    // Store token in database (you might want to create a remember_tokens table)
                    $stmt = $db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                    $stmt->execute([$token, $user['id']]);
                }
                
                // Track login activity
                trackActivity($user['id'], null, 'login', 0, ['ip' => $_SERVER['REMOTE_ADDR']]);
                
                // Redirect to intended page or dashboard
                $redirect = $_GET['redirect'] ?? '/dashboard.php';
                redirect($redirect);
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            $error = 'An error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Login - SetpUP';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- MDBootstrap 5 (Material Design + Bootstrap) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
</head>
<body>
    <!-- MDBootstrap Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-rocket me-2"></i>SetpUP
            </a>
            
            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/products.php">
                            <i class="fas fa-box me-1"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/categories.php">
                            <i class="fas fa-tags me-1"></i>Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/support.php">
                            <i class="fas fa-life-ring me-1"></i>Support
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="signup.php" class="btn btn-light btn-sm">
                            <i class="fas fa-user-plus me-1"></i>Sign Up
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h2 class="mb-0">
                            <i class="fas fa-sign-in-alt me-2"></i>Welcome Back
                        </h2>
                        <p class="mb-0 mt-2 opacity-75">Sign in to your SetpUP account</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <!-- Email -->
                            <div class="form-outline mb-4">
                                <i class="fas fa-envelope trailing"></i>
                                <input type="email" id="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                       required />
                                <label class="form-label" for="email">Email Address</label>
                            </div>
                            
                            <!-- Password -->
                            <div class="form-outline mb-4">
                                <i class="fas fa-lock trailing"></i>
                                <input type="password" id="password" name="password" class="form-control" 
                                       required />
                                <label class="form-label" for="password">Password</label>
                            </div>
                            
                            <!-- Remember Me -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" value="1" 
                                       id="remember" />
                                <label class="form-check-label" for="remember">
                                    Remember me for 30 days
                                </label>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                </button>
                            </div>
                        </form>
                        
                        <!-- Divider -->
                        <div class="text-center my-3">
                            <span class="text-muted">or</span>
                        </div>
                        
                        <!-- Social Login Buttons -->
                        <div class="row mb-3">
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-danger w-100">
                                    <i class="fab fa-google me-2"></i>Google
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-dark w-100">
                                    <i class="fab fa-github me-2"></i>GitHub
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer text-center bg-light">
                        <p class="mb-2">
                            Don't have an account? 
                            <a href="signup.php" class="text-primary fw-bold">Sign up here</a>
                        </p>
                        <p class="mb-0">
                            <a href="#" class="text-muted">Forgot your password?</a>
                        </p>
                    </div>
                </div>
                
                <!-- Demo Credentials -->
                <div class="card mt-4">
                    <div class="card-body bg-warning bg-opacity-10">
                        <h6 class="card-title text-center">
                            <i class="fas fa-key text-warning me-2"></i>Demo Credentials
                        </h6>
                        <div class="text-center">
                            <small class="text-muted">
                                <strong>Email:</strong> admin@smartupsell.com<br>
                                <strong>Password:</strong> admin123
                            </small>
                        </div>
                        <div class="text-center mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                <a href="quick-setup.php" class="text-warning">Setup database</a> first for full functionality
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-center text-white py-3 mt-5">
        <div class="container">
            <p class="mb-0">
                <i class="fas fa-heart text-danger me-1"></i>
                SetpUP - Your Digital Products Marketplace
            </p>
        </div>
    </footer>

    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/utilities.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize MDBootstrap form validation
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const email = document.getElementById('email').value;
                    const password = document.getElementById('password').value;
                    
                    if (!email || !password) {
                        e.preventDefault();
                        alert('Please fill in all fields!');
                        return false;
                    }
                });
            });
            
            // Auto-fill demo credentials on demo button click
            const demoCard = document.querySelector('.bg-warning');
            if (demoCard) {
                demoCard.addEventListener('click', function() {
                    document.getElementById('email').value = 'admin@smartupsell.com';
                    document.getElementById('password').value = 'admin123';
                    
                    // Trigger MDBootstrap label animation
                    document.querySelectorAll('.form-outline').forEach(outline => {
                        const input = outline.querySelector('input');
                        const label = outline.querySelector('label');
                        if (input && input.value && label) {
                            label.classList.add('active');
                        }
                    });
                });
            }
            
            console.log('✅ SetpUP Login Page Loaded');
        });
    </script>
</body>
</html>
