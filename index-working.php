<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SetpUP - AI-Powered Digital Products Marketplace</title>
    
    <!-- MDBootstrap 5 (Material Design + Bootstrap) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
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
                        <a class="nav-link" href="products.php">
                            <i class="fas fa-box me-1"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">
                            <i class="fas fa-tags me-1"></i>Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard-demo.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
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
                        <a href="cart.php" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-shopping-cart me-1"></i>
                            <span class="badge bg-warning text-dark">0</span>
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
    <section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="fas fa-rocket me-3"></i>Welcome to SetpUP
                    </h1>
                    <p class="lead mb-4">
                        Discover premium digital products with AI-powered recommendations. 
                        Your one-stop marketplace for templates, plugins, courses, and more.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="products.php" class="btn btn-light btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Browse Products
                        </a>
                        <a href="signup.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Get Started Free
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="hero-image mt-4 mt-lg-0">
                        <i class="fas fa-store fa-10x text-white opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Why Choose SetpUP?</h2>
                <p class="lead text-muted">Experience the future of digital product discovery</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm hover-shadow">
                        <div class="card-body text-center">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-brain fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title">AI-Powered Recommendations</h5>
                            <p class="card-text">Our smart algorithm learns your preferences and suggests products you'll love</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm hover-shadow">
                        <div class="card-body text-center">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-shield-alt fa-3x text-success"></i>
                            </div>
                            <h5 class="card-title">Secure & Reliable</h5>
                            <p class="card-text">Enterprise-grade security ensures your purchases and data are always protected</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm hover-shadow">
                        <div class="card-body text-center">
                            <div class="feature-icon mb-3">
                                <i class="fas fa-mobile-alt fa-3x text-info"></i>
                            </div>
                            <h5 class="card-title">Mobile-First Design</h5>
                            <p class="card-text">Seamless experience across all devices with native app-like interface</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Popular Categories</h2>
                <p class="lead text-muted">Explore our wide range of digital products</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card category-card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-paint-brush fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Digital Templates</h5>
                            <p class="card-text">Professional templates for websites, presentations, and more</p>
                            <a href="products.php?category=templates" class="btn btn-outline-primary">Explore</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card category-card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-mobile-alt fa-3x text-success mb-3"></i>
                            <h5 class="card-title">Mobile Apps</h5>
                            <p class="card-text">Ready-to-use mobile applications and UI kits</p>
                            <a href="products.php?category=mobile-apps" class="btn btn-outline-success">Explore</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card category-card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-graduation-cap fa-3x text-warning mb-3"></i>
                            <h5 class="card-title">Online Courses</h5>
                            <p class="card-text">Learn new skills with our comprehensive course library</p>
                            <a href="products.php?category=courses" class="btn btn-outline-warning">Explore</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card category-card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-puzzle-piece fa-3x text-info mb-3"></i>
                            <h5 class="card-title">Plugins & Extensions</h5>
                            <p class="card-text">Enhance your projects with powerful plugins and extensions</p>
                            <a href="products.php?category=plugins" class="btn btn-outline-info">Explore</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Ready to Get Started?</h2>
            <p class="lead mb-4">Join thousands of satisfied customers and discover amazing digital products today!</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="signup.php" class="btn btn-light btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Create Free Account
                </a>
                <a href="products.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-search me-2"></i>Browse Products
                </a>
            </div>
        </div>
    </section>

    <!-- Setup Notice -->
    <div class="alert alert-info alert-dismissible fade show m-0" role="alert">
        <div class="container">
            <i class="fas fa-info-circle me-2"></i>
            <strong>New to SetpUP?</strong> 
            <a href="quick-setup.php" class="alert-link">Setup your database</a> to unlock full functionality, or 
            <a href="dashboard-demo.php" class="alert-link">try our demo</a> to see what SetpUP can do!
        </div>
        <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-center text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h5><i class="fas fa-rocket me-2"></i>SetpUP</h5>
                    <p class="mb-0">Your AI-Powered Digital Products Marketplace</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6>Quick Links</h6>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="/" class="text-white-50">Home</a>
                        <a href="products.php" class="text-white-50">Products</a>
                        <a href="support.php" class="text-white-50">Support</a>
                        <a href="admin-demo.php" class="text-white-50">Admin</a>
                    </div>
                </div>
            </div>
            <hr class="my-3">
            <p class="mb-0">
                <i class="fas fa-heart text-danger me-1"></i>
                Made with love for digital creators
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
            // Add hover effects to cards
            const cards = document.querySelectorAll('.hover-shadow');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            console.log('✅ SetpUP Homepage Loaded Successfully');
        });
    </script>
</body>
</html>
