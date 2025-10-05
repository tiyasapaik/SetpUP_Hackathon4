<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SetpUP</title>
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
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
                        <a class="nav-link" href="support.php">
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
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <!-- Status Alert -->
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Database Setup Required:</strong> Please run the database setup first.
                    <a href="quick-setup.php" class="btn btn-warning btn-sm ms-2">Setup Now</a>
                </div>
                
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h2 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </h2>
                        <p class="mb-0 mt-2 opacity-75">Join SetpUP and discover amazing digital products</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <form method="POST" action="signup.php">
                            <!-- Full Name -->
                            <div class="form-outline mb-4">
                                <i class="fas fa-user trailing"></i>
                                <input type="text" id="name" name="name" class="form-control" required />
                                <label class="form-label" for="name">Full Name</label>
                            </div>
                            
                            <!-- Email -->
                            <div class="form-outline mb-4">
                                <i class="fas fa-envelope trailing"></i>
                                <input type="email" id="email" name="email" class="form-control" required />
                                <label class="form-label" for="email">Email Address</label>
                            </div>
                            
                            <!-- Password -->
                            <div class="form-outline mb-4">
                                <i class="fas fa-lock trailing"></i>
                                <input type="password" id="password" name="password" class="form-control" 
                                       minlength="6" required />
                                <label class="form-label" for="password">Password</label>
                                <div class="form-helper">Must be at least 6 characters long</div>
                            </div>
                            
                            <!-- Confirm Password -->
                            <div class="form-outline mb-4">
                                <i class="fas fa-lock trailing"></i>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                                       required />
                                <label class="form-label" for="confirm_password">Confirm Password</label>
                            </div>
                            
                            <!-- Terms Checkbox -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="terms" value="1" 
                                       id="terms" required />
                                <label class="form-check-label" for="terms">
                                    I agree to the 
                                    <a href="#" class="text-primary">Terms of Service</a> 
                                    and 
                                    <a href="#" class="text-primary">Privacy Policy</a>
                                </label>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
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
                        <p class="mb-0">
                            Already have an account? 
                            <a href="login.php" class="text-primary fw-bold">Sign in here</a>
                        </p>
                    </div>
                </div>
                
                <!-- Benefits Section -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title text-center mb-4">
                            <i class="fas fa-star text-warning me-2"></i>Why Join SetpUP?
                        </h5>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <small>AI-powered recommendations</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <small>Instant downloads</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <small>Secure payments</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <small>24/7 support</small>
                                </div>
                            </div>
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password confirmation validation
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            
            confirmPasswordInput.addEventListener('input', function() {
                const password = passwordInput.value;
                const confirmPassword = this.value;
                
                if (confirmPassword && password !== confirmPassword) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            console.log('✅ SetpUP Simple Signup Page Loaded');
        });
    </script>
</body>
</html>
