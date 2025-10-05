<?php
require_once 'config/config.php';

// Get categories from database
$categories = [];
try {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT c.*, COUNT(p.id) as product_count 
        FROM categories c 
        LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active'
        WHERE c.status = 'active' 
        GROUP BY c.id 
        ORDER BY c.name
    ");
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Categories error: " . $e->getMessage());
}

$pageTitle = 'Categories - SetpUP';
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
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">
                            <i class="fas fa-box me-1"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="categories.php">
                            <i class="fas fa-tags me-1"></i>Categories
                        </a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <?php endif; ?>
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
                    
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars(getCurrentUser()['name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user-edit me-2"></i>Profile
                            </a></li>
                            <li><a class="dropdown-item" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                    <?php else: ?>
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
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-tags me-3 text-primary"></i>Product Categories
                </h1>
                <p class="lead text-muted">Explore our wide range of digital products organized by category</p>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container">
            <?php if (empty($categories)): ?>
                <!-- Demo Categories -->
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Demo Mode:</strong> Showing sample categories. 
                    <a href="quick-setup.php" class="alert-link">Setup database</a> to add real categories.
                </div>
                
                <div class="row">
                    <!-- Templates Category -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card category-card h-100 shadow-sm hover-shadow">
                            <img src="https://mdbootstrap.com/img/new/standard/city/041.webp" 
                                 class="card-img-top" 
                                 alt="Digital Templates"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h4 class="card-title">Digital Templates</h4>
                                <p class="card-text text-muted">Professional website templates, admin dashboards, and landing pages</p>
                                <div class="mb-3">
                                    <span class="badge bg-primary fs-6">8+ Products</span>
                                </div>
                                <a href="products.php?category=templates" class="btn btn-primary">
                                    <i class="fas fa-arrow-right me-2"></i>Browse Templates
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mobile Apps Category -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card category-card h-100 shadow-sm hover-shadow">
                            <img src="https://mdbootstrap.com/img/new/standard/city/049.webp" 
                                 class="card-img-top" 
                                 alt="Mobile Apps"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h4 class="card-title">Mobile Apps</h4>
                                <p class="card-text text-muted">Ready-to-use mobile applications and comprehensive UI kits</p>
                                <div class="mb-3">
                                    <span class="badge bg-success fs-6">8+ Products</span>
                                </div>
                                <a href="products.php?category=mobile-apps" class="btn btn-success">
                                    <i class="fas fa-arrow-right me-2"></i>Browse Apps
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Online Courses Category -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card category-card h-100 shadow-sm hover-shadow">
                            <img src="https://mdbootstrap.com/img/new/standard/city/043.webp" 
                                 class="card-img-top" 
                                 alt="Online Courses"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h4 class="card-title">Online Courses</h4>
                                <p class="card-text text-muted">Learn new skills with comprehensive courses and tutorials</p>
                                <div class="mb-3">
                                    <span class="badge bg-info fs-6">Coming Soon</span>
                                </div>
                                <a href="products.php?category=courses" class="btn btn-info">
                                    <i class="fas fa-arrow-right me-2"></i>Browse Courses
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Plugins & Extensions Category -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card category-card h-100 shadow-sm hover-shadow">
                            <img src="https://mdbootstrap.com/img/new/standard/city/044.webp" 
                                 class="card-img-top" 
                                 alt="Plugins & Extensions"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h4 class="card-title">Plugins & Extensions</h4>
                                <p class="card-text text-muted">Enhance your projects with powerful plugins and extensions</p>
                                <div class="mb-3">
                                    <span class="badge bg-warning text-dark fs-6">Coming Soon</span>
                                </div>
                                <a href="products.php?category=plugins" class="btn btn-warning text-dark">
                                    <i class="fas fa-arrow-right me-2"></i>Browse Plugins
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Software Tools Category -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card category-card h-100 shadow-sm hover-shadow">
                            <img src="https://mdbootstrap.com/img/new/standard/city/045.webp" 
                                 class="card-img-top" 
                                 alt="Software Tools"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h4 class="card-title">Software Tools</h4>
                                <p class="card-text text-muted">Professional software applications and development tools</p>
                                <div class="mb-3">
                                    <span class="badge bg-danger fs-6">Coming Soon</span>
                                </div>
                                <a href="products.php?category=software" class="btn btn-danger">
                                    <i class="fas fa-arrow-right me-2"></i>Browse Tools
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Web Templates Category -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card category-card h-100 shadow-sm hover-shadow">
                            <img src="https://mdbootstrap.com/img/new/standard/city/046.webp" 
                                 class="card-img-top" 
                                 alt="Web Templates"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h4 class="card-title">Web Templates</h4>
                                <p class="card-text text-muted">Responsive website templates for businesses, portfolios, and blogs</p>
                                <div class="mb-3">
                                    <span class="badge bg-secondary fs-6">Coming Soon</span>
                                </div>
                                <a href="products.php?category=web-templates" class="btn btn-secondary">
                                    <i class="fas fa-arrow-right me-2"></i>Browse Web Templates
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Database Categories -->
                <div class="row">
                    <?php foreach ($categories as $category): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card category-card h-100 shadow-sm hover-shadow">
                            <div class="card-body text-center">
                                <div class="category-icon mb-3">
                                    <i class="fas fa-folder fa-4x text-primary"></i>
                                </div>
                                <h4 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h4>
                                <p class="card-text text-muted"><?php echo htmlspecialchars($category['description'] ?: 'Explore products in this category'); ?></p>
                                <div class="mb-3">
                                    <span class="badge bg-primary fs-6"><?php echo $category['product_count']; ?> Products</span>
                                </div>
                                <a href="products.php?category=<?php echo urlencode($category['slug']); ?>" class="btn btn-primary">
                                    <i class="fas fa-arrow-right me-2"></i>Browse Category
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Can't Find What You're Looking For?</h2>
            <p class="lead mb-4">Browse all our products or contact our support team for assistance</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="products.php" class="btn btn-light btn-lg">
                    <i class="fas fa-search me-2"></i>Browse All Products
                </a>
                <a href="support.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-headset me-2"></i>Contact Support
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-center text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h5><i class="fas fa-rocket me-2"></i>SetpUP</h5>
                    <p class="mb-0">Your Digital Products Marketplace</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6>Quick Links</h6>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="/" class="text-white-50">Home</a>
                        <a href="products.php" class="text-white-50">Products</a>
                        <a href="categories.php" class="text-white-50">Categories</a>
                        <a href="support.php" class="text-white-50">Support</a>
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
            // Add hover effects to category cards
            const cards = document.querySelectorAll('.hover-shadow');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Add click tracking for categories
            const categoryLinks = document.querySelectorAll('.category-card a');
            categoryLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const categoryName = this.closest('.category-card').querySelector('.card-title').textContent;
                    console.log(`Category clicked: ${categoryName}`);
                });
            });
            
            console.log('✅ SetpUP Categories Page Loaded');
        });
    </script>
</body>
</html>
