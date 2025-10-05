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
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-rocket me-2"></i>SetpUP
            </a>
            
            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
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
                            <span class="badge bg-warning text-dark cart-count">0</span>
                        </a>
                    </li>
                    
                    <!-- Always show Login and Sign Up for demo -->
                    <li class="nav-item me-2">
                        <a href="login.php" class="btn btn-outline-light btn-sm">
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
                    <p class="lead mb-4 text-white">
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


    <!-- Recommended Products Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Recommended Products</h2>
                <p class="lead text-muted">Hand-picked premium digital products just for you</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100 shadow-sm hover-shadow">
                        <img src="https://mdbootstrap.com/img/new/standard/city/041.webp" 
                             class="card-img-top" 
                             alt="Premium Dashboard Template"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">Template</span>
                            <h5 class="card-title">Premium Dashboard Template</h5>
                            <p class="card-text text-muted">Modern admin dashboard with Material Design components and responsive layout</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$149.99</span>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <small class="text-muted ms-1">(4.9)</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100 shadow-sm hover-shadow">
                        <img src="https://mdbootstrap.com/img/new/standard/city/042.webp" 
                             class="card-img-top" 
                             alt="Mobile App UI Kit"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-success mb-2">UI Kit</span>
                            <h5 class="card-title">Mobile App UI Kit</h5>
                            <p class="card-text text-muted">Complete UI kit for iOS and Android applications with 50+ screens</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$89.99</span>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <small class="text-muted ms-1">(4.7)</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100 shadow-sm hover-shadow">
                        <img src="https://mdbootstrap.com/img/new/standard/city/043.webp" 
                             class="card-img-top" 
                             alt="Web Development Course"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-info mb-2">Course</span>
                            <h5 class="card-title">Web Development Course</h5>
                            <p class="card-text text-muted">Complete full-stack development course with 20+ projects and certificates</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$199.99</span>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <small class="text-muted ms-1">(5.0)</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100 shadow-sm hover-shadow">
                        <img src="https://mdbootstrap.com/img/new/standard/city/044.webp" 
                             class="card-img-top" 
                             alt="E-commerce Plugin"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-warning text-dark mb-2">Plugin</span>
                            <h5 class="card-title">E-commerce Plugin</h5>
                            <p class="card-text text-muted">Powerful WordPress plugin for online stores with payment integration</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">$79.99</span>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <small class="text-muted ms-1">(4.6)</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-arrow-right me-2"></i>View All Products
                </a>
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
            
            // Add to cart functionality for recommended products
            const addToCartButtons = document.querySelectorAll('.product-card .btn-primary');
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Get product info from card
                    const card = this.closest('.product-card');
                    const title = card.querySelector('.card-title').textContent;
                    const price = card.querySelector('.h5').textContent;
                    
                    // Show success message
                    this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
                    this.classList.remove('btn-primary');
                    this.classList.add('btn-success');
                    
                    // Show toast notification
                    showToast(`${title} added to cart!`, 'success');
                    
                    // Reset button after 2 seconds
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-cart-plus me-2"></i>Add to Cart';
                        this.classList.remove('btn-success');
                        this.classList.add('btn-primary');
                    }, 2000);
                });
            });
            
            // Toast notification function
            function showToast(message, type = 'info') {
                // Create toast element
                const toast = document.createElement('div');
                toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
                toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                toast.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
                `;
                
                // Add to page
                document.body.appendChild(toast);
                
                // Auto remove after 3 seconds
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.remove();
                    }
                }, 3000);
            }
            
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
            
            console.log('✅ SetpUP Homepage with Recommended Products Loaded Successfully');
        });
    </script>
</body>
</html>
