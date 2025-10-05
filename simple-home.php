<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SetpUP - Home</title>
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- MDBootstrap Navbar -->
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
                        <a class="nav-link active" href="/">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mdbootstrap-demo.php">
                            <i class="fas fa-palette me-1"></i>UI Demo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="debug.php">
                            <i class="fas fa-bug me-1"></i>Debug
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="setup.php" class="btn btn-warning btn-sm me-2">
                            <i class="fas fa-database me-1"></i>Setup Database
                        </a>
                    </li>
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

    <!-- Hero Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center p-5 bg-image" style="
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 15px;
            ">
                <div class="mask" style="background-color: rgba(0, 0, 0, 0.3); border-radius: 15px;">
                    <div class="d-flex justify-content-center align-items-center h-100 text-white">
                        <div>
                            <h1 class="mb-3 display-4 fw-bold">
                                <i class="fas fa-rocket me-3"></i>SetpUP
                            </h1>
                            <h4 class="mb-4">AI-Powered Digital Product Platform</h4>
                            <p class="mb-4 lead">
                                Experience the future of digital commerce with intelligent recommendations, 
                                beautiful Material Design interface, and powerful analytics.
                            </p>
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                <a href="setup.php" class="btn btn-light btn-lg">
                                    <i class="fas fa-database me-2"></i>Setup Database
                                </a>
                                <a href="mdbootstrap-demo.php" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-palette me-2"></i>View UI Demo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">
                    <i class="fas fa-star text-warning me-2"></i>Platform Features
                </h2>
                <p class="text-muted">Everything you need for a modern SaaS platform</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-brain fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title fw-bold">AI-Powered Recommendations</h5>
                            <p class="card-text text-muted">
                                Smart algorithm learns user behavior and suggests relevant products 
                                to increase conversion rates.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-palette fa-3x text-success"></i>
                            </div>
                            <h5 class="card-title fw-bold">Material Design UI</h5>
                            <p class="card-text text-muted">
                                Beautiful MDBootstrap interface with smooth animations, 
                                responsive design, and modern components.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-mobile-alt fa-3x text-info"></i>
                            </div>
                            <h5 class="card-title fw-bold">Mobile-First Design</h5>
                            <p class="card-text text-muted">
                                Fully responsive design that works perfectly on all devices 
                                from mobile phones to desktop computers.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-shield-alt fa-3x text-warning"></i>
                            </div>
                            <h5 class="card-title fw-bold">Secure & Reliable</h5>
                            <p class="card-text text-muted">
                                Enterprise-grade security with encrypted data, secure payments, 
                                and comprehensive user authentication.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-chart-line fa-3x text-danger"></i>
                            </div>
                            <h5 class="card-title fw-bold">Advanced Analytics</h5>
                            <p class="card-text text-muted">
                                Comprehensive dashboard with sales tracking, user behavior analysis, 
                                and AI recommendation performance metrics.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 hover-shadow">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-cogs fa-3x text-secondary"></i>
                            </div>
                            <h5 class="card-title fw-bold">Easy Setup</h5>
                            <p class="card-text text-muted">
                                Quick installation with automated database setup, 
                                sample data, and comprehensive documentation.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Status Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Setup Status
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Database Setup Required:</strong> 
                                To see the full functionality with products and user management, 
                                please run the database setup first.
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="setup.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-database me-2"></i>Run Database Setup
                                </a>
                                <a href="debug.php" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-bug me-2"></i>Debug Information
                                </a>
                                <a href="mdbootstrap-demo.php" class="btn btn-outline-info btn-lg">
                                    <i class="fas fa-palette me-2"></i>UI Components Demo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-center text-white py-4">
        <div class="container">
            <p class="mb-0">
                <i class="fas fa-heart text-danger me-1"></i>
                Smart Upsell SaaS - Powered by MDBootstrap & AI
            </p>
        </div>
    </footer>

    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/utilities.js"></script>
    <script src="assets/js/main.js"></script>
    
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Add some interactive effects
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            console.log('✅ Smart Upsell SaaS - Simple Home Page Loaded');
            console.log('🎨 MDBootstrap styles should be visible');
            console.log('🔧 Run setup.php to initialize the database');
        });
    </script>
</body>
</html>
