<?php
require_once 'config/config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('/login.php');
}

$user = getCurrentUser();
$db = getDB();

// Get user statistics
$stats = [];
try {
    // Total orders
    $stmt = $db->prepare("SELECT COUNT(*) as total_orders, COALESCE(SUM(total_amount), 0) as total_spent FROM orders WHERE user_id = ?");
    $stmt->execute([$user['id']]);
    $orderStats = $stmt->fetch();
    $stats['total_orders'] = $orderStats['total_orders'];
    $stats['total_spent'] = $orderStats['total_spent'];
    
    // Recent orders
    $stmt = $db->prepare("
        SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = ? 
        GROUP BY o.id 
        ORDER BY o.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$user['id']]);
    $recentOrders = $stmt->fetchAll();
    
    // User activity summary
    $stmt = $db->prepare("
        SELECT 
            action_type,
            COUNT(*) as count,
            DATE(created_at) as date
        FROM user_activity 
        WHERE user_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY action_type, DATE(created_at)
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user['id']]);
    $activityData = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
}

// Get personalized recommendations
$recommendations = getUserRecommendations($user['id'], 6);

$pageTitle = 'Dashboard - SetpUP';
$welcomeMessage = isset($_GET['welcome']) ? true : false;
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
                        <a class="nav-link" href="/">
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
                        <a class="nav-link active" href="/dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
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
                        <a href="/cart.php" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-shopping-cart me-1"></i>
                            <span class="badge bg-warning text-dark cart-count">0</span>
                        </a>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($user['name']); ?>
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
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <?php if ($welcomeMessage): ?>
            <!-- Welcome Banner -->
            <section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="container">
                    <div class="text-center text-white">
                        <h1 class="display-4 mb-3">
                            <i class="fas fa-rocket me-3"></i>Welcome to SetpUP!
                        </h1>
                        <p class="lead mb-4">Your account has been created successfully. Start exploring our AI-powered digital marketplace!</p>
                        <a href="/products.php" class="btn btn-light btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Browse Products
                        </a>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Dashboard Header -->
        <section class="py-4 bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-1">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h2>
                        <p class="text-muted mb-0">Here's what's happening with your SetpUP account</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="/products.php" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Browse Products
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Cards -->
        <section class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card text-center hover-shadow">
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="fas fa-shopping-bag fa-3x text-primary"></i>
                                </div>
                                <h3 class="fw-bold"><?php echo number_format($stats['total_orders'] ?? 0); ?></h3>
                                <p class="text-muted mb-0">Total Orders</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card text-center hover-shadow">
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="fas fa-dollar-sign fa-3x text-success"></i>
                                </div>
                                <h3 class="fw-bold"><?php echo formatPrice($stats['total_spent'] ?? 0); ?></h3>
                                <p class="text-muted mb-0">Total Spent</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card text-center hover-shadow">
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="fas fa-star fa-3x text-warning"></i>
                                </div>
                                <h3 class="fw-bold"><?php echo count($recommendations); ?></h3>
                                <p class="text-muted mb-0">AI Recommendations</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card text-center hover-shadow">
                            <div class="card-body">
                                <div class="mb-3">
                                    <i class="fas fa-calendar fa-3x text-info"></i>
                                </div>
                                <h3 class="fw-bold"><?php echo date('M j', strtotime($user['created_at'])); ?></h3>
                                <p class="text-muted mb-0">Member Since</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Dashboard Content -->
        <section class="dashboard-content" style="padding: 0 0 var(--spacing-2xl) 0;">
            <div class="container">
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-8">
                        <!-- Recent Orders -->
                        <div class="dashboard-section">
                            <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-lg);">
                                <h2>Recent Orders</h2>
                                <a href="/orders.php" class="btn btn-outline btn-sm">View All</a>
                            </div>
                            
                            <div class="orders-list card">
                                <?php if (empty($recentOrders)): ?>
                                    <div class="card-body text-center" style="padding: var(--spacing-2xl);">
                                        <i class="fas fa-shopping-bag" style="font-size: 3rem; color: var(--text-muted); margin-bottom: var(--spacing-lg);"></i>
                                        <h3>No orders yet</h3>
                                        <p class="text-muted">Start shopping to see your orders here</p>
                                        <a href="/products.php" class="btn btn-primary">Browse Products</a>
                                    </div>
                                <?php else: ?>
                                    <div class="card-body p-0">
                                        <?php foreach ($recentOrders as $order): ?>
                                            <div class="order-item" style="padding: var(--spacing-lg); border-bottom: 1px solid var(--border-color);">
                                                <div class="row align-center">
                                                    <div class="col-6">
                                                        <div class="order-info">
                                                            <h4 style="margin-bottom: var(--spacing-xs);">Order #<?php echo $order['order_number']; ?></h4>
                                                            <p class="text-muted"><?php echo $order['item_count']; ?> item(s) • <?php echo date('M j, Y', strtotime($order['created_at'])); ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="order-status">
                                                            <span class="status-badge <?php echo $order['payment_status']; ?>" 
                                                                  style="padding: var(--spacing-xs) var(--spacing-sm); border-radius: var(--radius-sm); font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">
                                                                <?php echo ucfirst($order['payment_status']); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-3 text-right">
                                                        <div class="order-total">
                                                            <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Activity Chart -->
                        <div class="dashboard-section" style="margin-top: var(--spacing-xl);">
                            <div class="section-header" style="margin-bottom: var(--spacing-lg);">
                                <h2>Activity Overview</h2>
                                <p class="text-muted">Your activity over the last 30 days</p>
                            </div>
                            
                            <div class="activity-chart card">
                                <div class="card-body">
                                    <canvas id="activityChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="col-4">
                        <!-- AI Recommendations -->
                        <?php if (!empty($recommendations)): ?>
                            <div class="dashboard-section">
                                <div class="section-header" style="margin-bottom: var(--spacing-lg);">
                                    <h2><i class="fas fa-magic" style="color: var(--primary-color);"></i> AI Recommendations</h2>
                                    <p class="text-muted">Personalized for you</p>
                                </div>
                                
                                <div class="recommendations-list">
                                    <?php foreach (array_slice($recommendations, 0, 4) as $product): ?>
                                        <div class="recommendation-card card" style="margin-bottom: var(--spacing-md);" data-product-id="<?php echo $product['recommended_product_id']; ?>" data-recommendation-id="<?php echo $product['id']; ?>">
                                            <div class="card-body" style="padding: var(--spacing-md);">
                                                <div style="display: flex; gap: var(--spacing-md);">
                                                    <?php 
                                                    $screenshots = json_decode($product['screenshots'], true);
                                                    $image = !empty($screenshots) ? $screenshots[0] : '/assets/images/placeholder.jpg';
                                                    ?>
                                                    <img src="<?php echo htmlspecialchars($image); ?>" 
                                                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm);">
                                                    
                                                    <div style="flex: 1;">
                                                        <h4 style="margin-bottom: var(--spacing-xs); font-size: 0.875rem;"><?php echo htmlspecialchars($product['title']); ?></h4>
                                                        <div style="color: var(--primary-color); font-weight: 600; margin-bottom: var(--spacing-xs);"><?php echo formatPrice($product['price']); ?></div>
                                                        <small class="text-muted">
                                                            <i class="fas fa-lightbulb"></i>
                                                            <?php echo htmlspecialchars($product['reason'] ?: 'AI recommended'); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                                
                                                <button class="btn btn-sm btn-primary btn-full add-to-cart" 
                                                        style="margin-top: var(--spacing-md);"
                                                        data-product-id="<?php echo $product['recommended_product_id']; ?>"
                                                        data-product-title="<?php echo htmlspecialchars($product['title']); ?>"
                                                        data-product-price="<?php echo $product['price']; ?>">
                                                    <i class="fas fa-cart-plus"></i>
                                                    Add to Cart
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="text-center">
                                    <a href="/products.php" class="btn btn-outline btn-sm">View More Products</a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Quick Actions -->
                        <div class="dashboard-section" style="margin-top: var(--spacing-xl);">
                            <div class="section-header" style="margin-bottom: var(--spacing-lg);">
                                <h2>Quick Actions</h2>
                            </div>
                            
                            <div class="quick-actions">
                                <a href="/profile.php" class="action-card card" style="display: block; text-decoration: none; margin-bottom: var(--spacing-md);">
                                    <div class="card-body" style="display: flex; align-items: center; gap: var(--spacing-md);">
                                        <div class="action-icon" style="font-size: 1.5rem; color: var(--primary-color);">
                                            <i class="fas fa-user-edit"></i>
                                        </div>
                                        <div>
                                            <h4 style="margin-bottom: var(--spacing-xs);">Edit Profile</h4>
                                            <small class="text-muted">Update your account information</small>
                                        </div>
                                    </div>
                                </a>
                                
                                <a href="/orders.php" class="action-card card" style="display: block; text-decoration: none; margin-bottom: var(--spacing-md);">
                                    <div class="card-body" style="display: flex; align-items: center; gap: var(--spacing-md);">
                                        <div class="action-icon" style="font-size: 1.5rem; color: var(--success-color);">
                                            <i class="fas fa-history"></i>
                                        </div>
                                        <div>
                                            <h4 style="margin-bottom: var(--spacing-xs);">Order History</h4>
                                            <small class="text-muted">View all your purchases</small>
                                        </div>
                                    </div>
                                </a>
                                
                                <a href="/support.php" class="action-card card" style="display: block; text-decoration: none;">
                                    <div class="card-body" style="display: flex; align-items: center; gap: var(--spacing-md);">
                                        <div class="action-icon" style="font-size: 1.5rem; color: var(--accent-color);">
                                            <i class="fas fa-headset"></i>
                                        </div>
                                        <div>
                                            <h4 style="margin-bottom: var(--spacing-xs);">Get Support</h4>
                                            <small class="text-muted">Need help? Contact us</small>
                                        </div>
                                    </div>
                                </a>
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

    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/utilities.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Activity Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('activityChart').getContext('2d');
            
            // Process activity data for chart
            const activityData = <?php echo json_encode($activityData); ?>;
            const chartData = processActivityData(activityData);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Views',
                        data: chartData.views,
                        borderColor: 'rgb(99, 102, 241)',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        tension: 0.4
                    }, {
                        label: 'Clicks',
                        data: chartData.clicks,
                        borderColor: 'rgb(16, 185, 129)',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
        
        function processActivityData(data) {
            const last7Days = [];
            const today = new Date();
            
            for (let i = 6; i >= 0; i--) {
                const date = new Date(today);
                date.setDate(date.getDate() - i);
                last7Days.push(date.toISOString().split('T')[0]);
            }
            
            const views = last7Days.map(date => {
                const dayData = data.filter(item => item.date === date && item.action_type === 'view');
                return dayData.reduce((sum, item) => sum + parseInt(item.count), 0);
            });
            
            const clicks = last7Days.map(date => {
                const dayData = data.filter(item => item.date === date && item.action_type === 'click');
                return dayData.reduce((sum, item) => sum + parseInt(item.count), 0);
            });
            
            return {
                labels: last7Days.map(date => new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })),
                views: views,
                clicks: clicks
            };
        }
        
        // Status badge styling
        document.addEventListener('DOMContentLoaded', function() {
            const statusBadges = document.querySelectorAll('.status-badge');
            statusBadges.forEach(badge => {
                const status = badge.textContent.toLowerCase().trim();
                switch(status) {
                    case 'completed':
                        badge.style.background = 'var(--success-color)';
                        badge.style.color = 'white';
                        break;
                    case 'pending':
                        badge.style.background = 'var(--warning-color)';
                        badge.style.color = 'white';
                        break;
                    case 'failed':
                        badge.style.background = 'var(--error-color)';
                        badge.style.color = 'white';
                        break;
                    default:
                        badge.style.background = 'var(--text-muted)';
                        badge.style.color = 'white';
                }
            });
        });
    </script>
</body>
</html>
