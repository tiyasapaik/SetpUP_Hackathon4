<?php
require_once 'config/config.php';

// Get filters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$minPrice = floatval($_GET['min_price'] ?? 0);
$maxPrice = floatval($_GET['max_price'] ?? 0);
$page = intval($_GET['page'] ?? 1);
$limit = 12;
$offset = ($page - 1) * $limit;

$db = getDB();

// Build query conditions
$conditions = ["p.status = 'active'"];
$params = [];

if (!empty($search)) {
    $conditions[] = "(p.title LIKE ? OR p.description LIKE ? OR p.short_description LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
}

if (!empty($category)) {
    $conditions[] = "c.slug = ?";
    $params[] = $category;
}

if ($minPrice > 0) {
    $conditions[] = "p.price >= ?";
    $params[] = $minPrice;
}

if ($maxPrice > 0) {
    $conditions[] = "p.price <= ?";
    $params[] = $maxPrice;
}

$whereClause = implode(' AND ', $conditions);

// Sort options
$sortOptions = [
    'newest' => 'p.created_at DESC',
    'oldest' => 'p.created_at ASC',
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'popular' => 'p.downloads_count DESC',
    'featured' => 'p.featured DESC, p.created_at DESC'
];
$orderBy = $sortOptions[$sort] ?? $sortOptions['newest'];

// Get total count
$countSql = "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereClause";
$stmt = $db->prepare($countSql);
$stmt->execute($params);
$totalProducts = $stmt->fetch()['total'];
$totalPages = ceil($totalProducts / $limit);

// Get products
$sql = "
    SELECT 
        p.*,
        c.name as category_name,
        c.slug as category_slug
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE $whereClause
    ORDER BY $orderBy
    LIMIT ? OFFSET ?
";
$params[] = $limit;
$params[] = $offset;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$categoriesStmt = $db->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
$categoriesStmt->execute();
$categories = $categoriesStmt->fetchAll();

// Get price range
$priceStmt = $db->prepare("SELECT MIN(price) as min_price, MAX(price) as max_price FROM products WHERE status = 'active'");
$priceStmt->execute();
$priceRange = $priceStmt->fetch();

$pageTitle = 'Products - SetpUP';
if (!empty($search)) {
    $pageTitle = "Search: $search - SetpUP";
} elseif (!empty($category)) {
    $categoryName = '';
    foreach ($categories as $cat) {
        if ($cat['slug'] === $category) {
            $categoryName = $cat['name'];
            break;
        }
    }
    if ($categoryName) {
        $pageTitle = "$categoryName - SetpUP";
    }
}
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
                        <a class="nav-link active" href="/products.php">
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

    <!-- Main Content -->
    <div class="container my-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 mb-3">
                            <?php if (!empty($search)): ?>
                                Search Results for "<?php echo htmlspecialchars($search); ?>"
                            <?php elseif (!empty($category)): ?>
                                <?php 
                                $categoryName = 'Products';
                                foreach ($categories as $cat) {
                                    if ($cat['slug'] === $category) {
                                        $categoryName = $cat['name'];
                                        break;
                                    }
                                }
                                echo htmlspecialchars($categoryName);
                                ?>
                            <?php else: ?>
                                All Products
                            <?php endif; ?>
                        </h1>
                        <p class="text-muted">
                            <?php echo number_format($totalProducts); ?> products found
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Filters and Search -->
        <section class="filters-section" style="padding: var(--spacing-lg) 0; background: var(--bg-card); border-bottom: 1px solid var(--border-color);">
            <div class="container">
                <form method="GET" class="filters-form">
                    <!-- Search Bar -->
                    <div class="search-bar mb-3">
                        <div class="search-input-wrapper" style="position: relative;">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" name="search" class="form-control search-input" 
                                   placeholder="Search products..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    
                    <!-- Filters Row -->
                    <div class="filters">
                        <!-- Category Filter -->
                        <div class="filter-group">
                            <select name="category" class="form-control filter-select">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['slug']; ?>" 
                                            <?php echo $category === $cat['slug'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="filter-group">
                            <input type="number" name="min_price" class="form-control" 
                                   placeholder="Min Price" 
                                   value="<?php echo $minPrice > 0 ? $minPrice : ''; ?>"
                                   min="0" step="0.01">
                        </div>
                        
                        <div class="filter-group">
                            <input type="number" name="max_price" class="form-control" 
                                   placeholder="Max Price" 
                                   value="<?php echo $maxPrice > 0 ? $maxPrice : ''; ?>"
                                   min="0" step="0.01">
                        </div>
                        
                        <!-- Sort -->
                        <div class="filter-group">
                            <select name="sort" class="form-control filter-select">
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                                <option value="featured" <?php echo $sort === 'featured' ? 'selected' : ''; ?>>Featured</option>
                            </select>
                        </div>
                        
                        <!-- Filter Button -->
                        <div class="filter-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i>
                                Filter
                            </button>
                        </div>
                        
                        <!-- Clear Filters -->
                        <?php if (!empty($search) || !empty($category) || $minPrice > 0 || $maxPrice > 0): ?>
                            <div class="filter-group">
                                <a href="/products.php" class="btn btn-outline">
                                    <i class="fas fa-times"></i>
                                    Clear
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </section>

        <!-- Products Grid -->
        <section class="products-section" style="padding: var(--spacing-xl) 0;">
            <div class="container">
                <?php if (empty($products)): ?>
                    <!-- Demo Products Section -->
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Demo Mode:</strong> Showing sample products. 
                        <a href="quick-setup.php" class="alert-link">Setup database</a> to add real products.
                    </div>
                    
                    <div class="row">
                        <?php if ($category === 'mobile-apps'): ?>
                        <!-- Demo Mobile App Products -->
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/049.webp" 
                                     class="card-img-top" 
                                     alt="E-commerce Mobile App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">Mobile App</span>
                                    <h5 class="card-title">E-commerce Mobile App</h5>
                                    <p class="card-text text-muted">Complete shopping app with cart, payments, user profiles, and admin dashboard</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$299.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.9)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/050.webp" 
                                     class="card-img-top" 
                                     alt="Social Media App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-info mb-2">Mobile App</span>
                                    <h5 class="card-title">Social Media App</h5>
                                    <p class="card-text text-muted">Full-featured social networking app with posts, stories, messaging, and live chat</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$399.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="far fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.8)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/051.webp" 
                                     class="card-img-top" 
                                     alt="Food Delivery App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-warning text-dark mb-2">Mobile App</span>
                                    <h5 class="card-title">Food Delivery App</h5>
                                    <p class="card-text text-muted">Restaurant delivery app with GPS tracking, payment gateway, and rating system</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$349.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(5.0)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/052.webp" 
                                     class="card-img-top" 
                                     alt="Fitness Tracker App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-danger mb-2">Mobile App</span>
                                    <h5 class="card-title">Fitness Tracker App</h5>
                                    <p class="card-text text-muted">Health and fitness app with workout plans, calorie tracking, and progress analytics</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$249.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="far fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.7)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/053.webp" 
                                     class="card-img-top" 
                                     alt="Banking Mobile App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-primary mb-2">Mobile App</span>
                                    <h5 class="card-title">Banking Mobile App</h5>
                                    <p class="card-text text-muted">Secure banking app with transfers, bill payments, budgeting, and investment tracking</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$499.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.9)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/054.webp" 
                                     class="card-img-top" 
                                     alt="Music Streaming App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-secondary mb-2">Mobile App</span>
                                    <h5 class="card-title">Music Streaming App</h5>
                                    <p class="card-text text-muted">Music player app with playlists, offline mode, social sharing, and artist profiles</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$279.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="far fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.6)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/055.webp" 
                                     class="card-img-top" 
                                     alt="Travel Booking App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-info mb-2">Mobile App</span>
                                    <h5 class="card-title">Travel Booking App</h5>
                                    <p class="card-text text-muted">Complete travel app with flight bookings, hotel reservations, and trip planning</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$329.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.8)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/056.webp" 
                                     class="card-img-top" 
                                     alt="Learning Management App"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">Mobile App</span>
                                    <h5 class="card-title">Learning Management App</h5>
                                    <p class="card-text text-muted">Educational app with courses, quizzes, progress tracking, and certificates</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$199.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="far fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.7)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Live Demo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php else: ?>
                        <!-- Default Template Products -->
                        <!-- Demo Template Products -->
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/041.webp" 
                                     class="card-img-top" 
                                     alt="Admin Dashboard Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-primary mb-2">Template</span>
                                    <h5 class="card-title">Admin Dashboard Template</h5>
                                    <p class="card-text text-muted">Modern admin dashboard with Material Design components, charts, and responsive layout</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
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
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/042.webp" 
                                     class="card-img-top" 
                                     alt="E-commerce Website Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">Template</span>
                                    <h5 class="card-title">E-commerce Website Template</h5>
                                    <p class="card-text text-muted">Complete online store template with shopping cart, payment integration, and admin panel</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$199.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="far fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.8)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/043.webp" 
                                     class="card-img-top" 
                                     alt="Portfolio Website Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-info mb-2">Template</span>
                                    <h5 class="card-title">Portfolio Website Template</h5>
                                    <p class="card-text text-muted">Creative portfolio template for designers, developers, and freelancers with gallery</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$89.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(5.0)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/044.webp" 
                                     class="card-img-top" 
                                     alt="Landing Page Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-warning text-dark mb-2">Template</span>
                                    <h5 class="card-title">Landing Page Template</h5>
                                    <p class="card-text text-muted">High-converting landing page template with lead capture forms and call-to-actions</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$69.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="far fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.7)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/045.webp" 
                                     class="card-img-top" 
                                     alt="Blog Website Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-secondary mb-2">Template</span>
                                    <h5 class="card-title">Blog Website Template</h5>
                                    <p class="card-text text-muted">Modern blog template with article management, comments system, and SEO optimization</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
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
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/046.webp" 
                                     class="card-img-top" 
                                     alt="Corporate Website Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-dark mb-2">Template</span>
                                    <h5 class="card-title">Corporate Website Template</h5>
                                    <p class="card-text text-muted">Professional corporate website template with team pages, services, and contact forms</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$129.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.9)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/047.webp" 
                                     class="card-img-top" 
                                     alt="Restaurant Website Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-danger mb-2">Template</span>
                                    <h5 class="card-title">Restaurant Website Template</h5>
                                    <p class="card-text text-muted">Beautiful restaurant template with menu display, online reservations, and gallery</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$99.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="far fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(4.8)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100 shadow-sm hover-shadow">
                                <img src="https://mdbootstrap.com/img/new/standard/city/048.webp" 
                                     class="card-img-top" 
                                     alt="Real Estate Website Template"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">Template</span>
                                    <h5 class="card-title">Real Estate Website Template</h5>
                                    <p class="card-text text-muted">Complete real estate template with property listings, search filters, and agent profiles</p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="h5 text-primary mb-0">$179.99</span>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="text-muted ms-1">(5.0)</small>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary add-to-cart">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <button class="btn btn-outline-primary">
                                            <i class="fas fa-eye me-2"></i>Preview
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card fade-in" data-product-id="<?php echo $product['id']; ?>">
                                <?php 
                                $screenshots = json_decode($product['screenshots'], true);
                                $image = !empty($screenshots) ? $screenshots[0] : '/assets/images/placeholder.jpg';
                                ?>
                                
                                <?php if ($product['featured']): ?>
                                    <div class="product-badge" style="position: absolute; top: var(--spacing-sm); left: var(--spacing-sm); background: var(--primary-color); color: white; padding: var(--spacing-xs) var(--spacing-sm); border-radius: var(--radius-sm); font-size: 0.75rem; font-weight: 600; z-index: 1;">
                                        Featured
                                    </div>
                                <?php endif; ?>
                                
                                <img src="<?php echo htmlspecialchars($image); ?>" 
                                     alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                     class="product-image">
                                
                                <div class="product-content">
                                    <div class="product-category">
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($product['category_name'] ?: 'Uncategorized'); ?>
                                        </small>
                                    </div>
                                    
                                    <h3 class="product-title">
                                        <a href="/product.php?id=<?php echo $product['id']; ?>" style="color: inherit; text-decoration: none;">
                                            <?php echo htmlspecialchars($product['title']); ?>
                                        </a>
                                    </h3>
                                    
                                    <p class="product-description">
                                        <?php echo htmlspecialchars($product['short_description']); ?>
                                    </p>
                                    
                                    <div class="product-price">
                                        <?php echo formatPrice($product['price']); ?>
                                    </div>
                                    
                                    <div class="product-meta" style="margin-bottom: var(--spacing-md);">
                                        <small class="text-muted">
                                            <i class="fas fa-download"></i>
                                            <?php echo number_format($product['downloads_count']); ?> downloads
                                        </small>
                                    </div>
                                    
                                    <div class="product-actions">
                                        <button class="btn btn-primary add-to-cart" 
                                                data-product-id="<?php echo $product['id']; ?>"
                                                data-product-title="<?php echo htmlspecialchars($product['title']); ?>"
                                                data-product-price="<?php echo $product['price']; ?>">
                                            <i class="fas fa-cart-plus"></i>
                                            Add to Cart
                                        </button>
                                        <a href="/product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline">
                                            <i class="fas fa-eye"></i>
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination-wrapper" style="margin-top: var(--spacing-xl); text-align: center;">
                            <div class="pagination" style="display: inline-flex; gap: var(--spacing-sm); align-items: center;">
                                <?php if ($page > 1): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                                       class="btn btn-outline">
                                        <i class="fas fa-chevron-left"></i>
                                        Previous
                                    </a>
                                <?php endif; ?>
                                
                                <?php
                                $startPage = max(1, $page - 2);
                                $endPage = min($totalPages, $page + 2);
                                
                                if ($startPage > 1): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>" 
                                       class="btn btn-outline">1</a>
                                    <?php if ($startPage > 2): ?>
                                        <span class="pagination-dots">...</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                                       class="btn <?php echo $i === $page ? 'btn-primary' : 'btn-outline'; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                                
                                <?php if ($endPage < $totalPages): ?>
                                    <?php if ($endPage < $totalPages - 1): ?>
                                        <span class="pagination-dots">...</span>
                                    <?php endif; ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $totalPages])); ?>" 
                                       class="btn btn-outline"><?php echo $totalPages; ?></a>
                                <?php endif; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                                       class="btn btn-outline">
                                        Next
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <div class="pagination-info" style="margin-top: var(--spacing-md); color: var(--text-muted);">
                                Showing <?php echo (($page - 1) * $limit) + 1; ?> - <?php echo min($page * $limit, $totalProducts); ?> 
                                of <?php echo number_format($totalProducts); ?> products
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-center text-white py-4 mt-5">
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
                        <a href="/products.php" class="text-white-50">Products</a>
                        <a href="/support.php" class="text-white-50">Support</a>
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
            // Add hover effects to product cards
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
            
            // Add to cart functionality
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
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
            
            // Preview button functionality
            const previewButtons = document.querySelectorAll('.btn-outline-primary');
            previewButtons.forEach(button => {
                if (button.textContent.includes('Preview')) {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        const card = this.closest('.product-card');
                        const title = card.querySelector('.card-title').textContent;
                        showToast(`Preview for ${title} coming soon!`, 'info');
                    });
                }
            });
            
            // Toast notification function
            function showToast(message, type = 'info') {
                const toast = document.createElement('div');
                toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
                toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                toast.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
                `;
                
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.remove();
                    }
                }, 3000);
            }
            
            console.log('✅ SetpUP Products Page with Templates Loaded');
        });
    </script>
</body>
</html>
