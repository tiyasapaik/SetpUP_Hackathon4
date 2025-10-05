<?php
require_once 'config/config.php';

// Get featured products and categories
$db = getDB();

// Fetch featured products
$featuredProducts = [];
try {
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'active' AND p.featured = 1 
        ORDER BY p.created_at DESC 
        LIMIT 8
    ");
    $stmt->execute();
    $featuredProducts = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching featured products: " . $e->getMessage());
}

// Fetch categories
$categories = [];
try {
    $stmt = $db->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Error fetching categories: " . $e->getMessage());
}

$recommendations = [];
if (isLoggedIn()) {
    $recommendations = getUserRecommendations($_SESSION['user_id'], 4);
}

$pageTitle = 'SetpUP - AI-Powered Digital Products Marketplace';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <meta name="description" content="Discover premium digital products with AI-powered recommendations. Software, templates, courses, and more.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- MDBootstrap 5 (Material Design + Bootstrap) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS (Always load last to override library styles) -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Critical CSS for immediate styling -->
    <style>
        /* Ensure basic styling loads immediately */
        body { 
            font-family: 'Roboto', sans-serif; 
            background-color: #f8f9fa; 
        }
        .navbar-brand { 
            font-weight: bold; 
        }
        .hover-shadow:hover { 
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important; 
            transform: translateY(-2px); 
            transition: all 0.3s ease; 
        }
        .bg-image { 
            background-size: cover; 
            background-position: center; 
        }
        .mask { 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
        }
    </style>
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#6366f1">
    <link rel="manifest" href="/manifest.json">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo $pageTitle; ?>">
    <meta property="og:description" content="Discover premium digital products with AI-powered recommendations">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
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
                        <a class="nav-link" href="/products.php">
                            <i class="fas fa-box me-1"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/categories.php">
                            <i class="fas fa-tags me-1"></i>Categories
                        </a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/support.php">
                            <i class="fas fa-life-ring me-1"></i>Support
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button class="btn btn-outline-light btn-sm theme-toggle me-2" title="Toggle theme">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a href="/cart.php" class="btn btn-outline-light btn-sm me-2">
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
                            <li><a class="dropdown-item" href="/profile.php">
                                <i class="fas fa-user-edit me-2"></i>Profile
                            </a></li>
                            <li><a class="dropdown-item" href="/dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/logout.php">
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
                
                <?php if (isLoggedIn()): ?>
                    <a href="/profile.php" class="btn btn-sm btn-outline">
                        <i class="fas fa-user"></i>
                    </a>
                <?php else: ?>
                    <a href="/login.php" class="btn btn-sm btn-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: var(--text-inverse); padding: var(--spacing-2xl) 0;">
            <div class="container">
                <div class="row align-center">
                    <div class="col-12 text-center">
                        <h1 class="hero-title" style="font-size: 3rem; margin-bottom: var(--spacing-lg);">
                            Discover Premium Digital Products
                        </h1>
                        <p class="hero-subtitle" style="font-size: 1.25rem; margin-bottom: var(--spacing-xl); opacity: 0.9;">
                            AI-powered recommendations help you find exactly what you need
                        </p>
                        <div class="hero-actions">
                            <a href="/products.php" class="btn btn-lg" style="background: var(--text-inverse); color: var(--primary-color); margin-right: var(--spacing-md);">
                                Explore Products
                            </a>
                            <?php if (!isLoggedIn()): ?>
                                <a href="/signup.php" class="btn btn-lg btn-outline" style="border-color: var(--text-inverse); color: var(--text-inverse);">
                                    Get Started Free
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Search Section -->
        <section class="search-section" style="padding: var(--spacing-xl) 0; background: var(--bg-secondary);">
            <div class="container">
                <div class="search-bar">
                    <div class="search-input-wrapper" style="position: relative; max-width: 600px; margin: 0 auto;">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="form-control search-input" placeholder="Search for products, templates, courses...">
                    </div>
                </div>
                
                <!-- Quick Categories -->
                <div class="quick-categories" style="display: flex; justify-content: center; gap: var(--spacing-md); margin-top: var(--spacing-lg); flex-wrap: wrap;">
                    <?php foreach (array_slice($categories, 0, 5) as $category): ?>
                        <a href="/products.php?category=<?php echo $category['slug']; ?>" class="btn btn-sm btn-outline">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- AI Recommendations Section (for logged-in users) -->
        <?php if (!empty($recommendations)): ?>
            <section class="recommendations">
                <div class="container">
                    <div class="recommendations-header">
                        <h2><i class="fas fa-magic" style="color: var(--primary-color);"></i> Recommended for You</h2>
                        <p>Based on your activity and preferences</p>
                    </div>
                    
                    <div class="recommendations-grid">
                        <?php foreach ($recommendations as $product): ?>
                            <div class="product-card recommendation-card fade-in" data-product-id="<?php echo $product['recommended_product_id']; ?>" data-recommendation-id="<?php echo $product['id']; ?>">
                                <?php 
                                $screenshots = json_decode($product['screenshots'], true);
                                $image = !empty($screenshots) ? $screenshots[0] : '/assets/images/placeholder.jpg';
                                ?>
                                <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">
                                
                                <div class="product-content">
                                    <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                                    <p class="product-description"><?php echo htmlspecialchars($product['short_description']); ?></p>
                                    <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                                    
                                    <div class="recommendation-reason">
                                        <small class="text-muted">
                                            <i class="fas fa-lightbulb"></i>
                                            <?php echo htmlspecialchars($product['reason'] ?: 'AI recommended'); ?>
                                        </small>
                                    </div>
                                    
                                    <div class="product-actions">
                                        <button class="btn btn-primary add-to-cart" 
                                                data-product-id="<?php echo $product['recommended_product_id']; ?>"
                                                data-product-title="<?php echo htmlspecialchars($product['title']); ?>"
                                                data-product-price="<?php echo $product['price']; ?>">
                                            <i class="fas fa-cart-plus"></i>
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Featured Products with MDBootstrap -->
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">
                        <i class="fas fa-star text-warning me-2"></i>Featured Products
                    </h2>
                    <p class="text-muted">Hand-picked premium digital products with AI-powered recommendations</p>
                </div>
                
                <div class="row">
                    <?php if (empty($featuredProducts)): ?>
                        <div class="col-12 text-center">
                            <div class="card">
                                <div class="card-body py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <h5>No featured products available</h5>
                                    <p class="text-muted">Check back later for amazing digital products!</p>
                                    <a href="/products.php" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Browse All Products
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($featuredProducts as $product): ?>
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="card h-100 hover-shadow" data-product-id="<?php echo $product['id']; ?>">
                                    <?php 
                                    $screenshots = json_decode($product['screenshots'], true);
                                    $image = !empty($screenshots) ? $screenshots[0] : 'https://mdbootstrap.com/img/new/standard/city/041.webp';
                                    ?>
                                    
                                    <!-- Product Image with Overlay -->
                                    <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                                        <img src="<?php echo htmlspecialchars($image); ?>" 
                                             class="img-fluid" 
                                             alt="<?php echo htmlspecialchars($product['title']); ?>"
                                             style="height: 200px; object-fit: cover;">
                                        <a href="/product.php?id=<?php echo $product['id']; ?>">
                                            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                                        </a>
                                        
                                        <!-- Featured Badge -->
                                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">
                                            <i class="fas fa-star me-1"></i>Featured
                                        </span>
                                        
                                        <!-- Category Badge -->
                                        <span class="badge bg-primary position-absolute top-0 end-0 m-2">
                                            <?php echo htmlspecialchars($product['category_name'] ?: 'Digital'); ?>
                                        </span>
                                    </div>
                                    
                                    <!-- Card Body -->
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title fw-bold">
                                            <?php echo htmlspecialchars($product['title']); ?>
                                        </h5>
                                        
                                        <p class="card-text text-muted flex-grow-1">
                                            <?php echo htmlspecialchars(substr($product['short_description'], 0, 100)); ?>
                                            <?php if (strlen($product['short_description']) > 100): ?>...<?php endif; ?>
                                        </p>
                                        
                                        <!-- Downloads Info -->
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-download me-1"></i>
                                                <?php echo number_format($product['downloads_count']); ?> downloads
                                            </small>
                                            <div class="text-end">
                                                <?php for($i = 0; $i < 5; $i++): ?>
                                                    <i class="fas fa-star text-warning" style="font-size: 0.8rem;"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Price -->
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h4 class="text-primary mb-0 fw-bold">
                                                <?php echo formatPrice($product['price']); ?>
                                            </h4>
                                            <small class="text-muted text-decoration-line-through">
                                                <?php echo formatPrice($product['price'] * 1.5); ?>
                                            </small>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="mt-auto">
                                            <div class="d-grid gap-2">
                                                <button class="btn btn-primary add-to-cart" 
                                                        data-product-id="<?php echo $product['id']; ?>"
                                                        data-product-title="<?php echo htmlspecialchars($product['title']); ?>"
                                                        data-product-price="<?php echo $product['price']; ?>">
                                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                                </button>
                                                <div class="btn-group" role="group">
                                                    <a href="/product.php?id=<?php echo $product['id']; ?>" 
                                                       class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye me-1"></i>Details
                                                    </a>
                                                    <button class="btn btn-outline-secondary btn-sm" 
                                                            data-mdb-toggle="tooltip" 
                                                            title="Add to Wishlist">
                                                        <i class="fas fa-heart"></i>
                                                    </button>
                                                    <button class="btn btn-outline-info btn-sm"
                                                            data-mdb-toggle="tooltip" 
                                                            title="Quick Preview">
                                                        <i class="fas fa-search-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="text-center" style="margin-top: var(--spacing-xl);">
                    <a href="/products.php" class="btn btn-lg btn-primary">
                        View All Products
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features" style="padding: var(--spacing-2xl) 0; background: var(--bg-secondary);">
            <div class="container">
                <div class="section-header text-center" style="margin-bottom: var(--spacing-xl);">
                    <h2>Why Choose Smart Upsell?</h2>
                    <p>Experience the future of digital product discovery</p>
                </div>
                
                <div class="row">
                    <div class="col-4">
                        <div class="feature-card text-center" style="padding: var(--spacing-xl); background: var(--bg-card); border-radius: var(--radius-lg); height: 100%;">
                            <div class="feature-icon" style="font-size: 3rem; color: var(--primary-color); margin-bottom: var(--spacing-lg);">
                                <i class="fas fa-brain"></i>
                            </div>
                            <h3>AI-Powered Recommendations</h3>
                            <p>Our smart algorithm learns your preferences and suggests products you'll love</p>
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="feature-card text-center" style="padding: var(--spacing-xl); background: var(--bg-card); border-radius: var(--radius-lg); height: 100%;">
                            <div class="feature-icon" style="font-size: 3rem; color: var(--success-color); margin-bottom: var(--spacing-lg);">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Secure & Reliable</h3>
                            <p>Enterprise-grade security ensures your purchases and data are always protected</p>
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="feature-card text-center" style="padding: var(--spacing-xl); background: var(--bg-card); border-radius: var(--radius-lg); height: 100%;">
                            <div class="feature-icon" style="font-size: 3rem; color: var(--accent-color); margin-bottom: var(--spacing-lg);">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3>Mobile-First Design</h3>
                            <p>Seamless experience across all devices with native app-like interface</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Search Results (Hidden by default) -->
        <section class="search-results-section" style="display: none; padding: var(--spacing-xl) 0;">
            <div class="container">
                <h2>Search Results</h2>
                <div class="search-results products-grid">
                    <!-- Results will be populated by JavaScript -->
                </div>
            </div>
        </section>
    </main>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-nav">
        <div class="mobile-nav-items">
            <a href="/" class="mobile-nav-item active">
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
            <?php if (isLoggedIn()): ?>
                <a href="/profile.php" class="mobile-nav-item">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
            <?php else: ?>
                <a href="/login.php" class="mobile-nav-item">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login</span>
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- JavaScript -->
    <script src="/assets/js/main.js"></script>
    
    <!-- Track page view for AI recommendations -->
    <?php if (isLoggedIn()): ?>
        <script>
            // Track homepage visit for AI recommendations
            fetch('/api/track-activity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action_type: 'homepage_visit',
                    metadata: {
                        featured_products_shown: <?php echo count($featuredProducts); ?>,
                        recommendations_shown: <?php echo count($recommendations); ?>
                    }
                })
            }).catch(error => console.log('Tracking failed:', error));
        </script>
    <?php endif; ?>
    
    <!-- MDBootstrap 5 JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/utilities.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
