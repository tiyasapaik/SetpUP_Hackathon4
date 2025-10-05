<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Demo - SetpUP</title>
    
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
                        <a class="nav-link active" href="dashboard-demo.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard Demo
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
                    <li class="nav-item">
                        <a href="signup.php" class="btn btn-light btn-sm">
                            <i class="fas fa-user-plus me-1"></i>Sign Up
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Welcome Banner -->
    <section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <div class="text-center text-white">
                <h1 class="display-4 mb-3">
                    <i class="fas fa-rocket me-3"></i>Welcome to SetpUP!
                </h1>
                <p class="lead mb-4">Experience the power of our AI-driven dashboard with Material Design</p>
                <div class="alert alert-warning d-inline-block">
                    <i class="fas fa-info-circle me-2"></i>
                    This is a demo dashboard. <a href="quick-setup.php" class="text-dark fw-bold">Setup database</a> for full functionality.
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard Header -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-1">Welcome back, Demo User!</h2>
                    <p class="text-muted mb-0">Here's what's happening with your SetpUP account</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="products.php" class="btn btn-primary">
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
                            <h3 class="fw-bold">12</h3>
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
                            <h3 class="fw-bold">$1,234.56</h3>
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
                            <h3 class="fw-bold">8</h3>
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
                            <h3 class="fw-bold">Jan 15</h3>
                            <p class="text-muted mb-0">Member Since</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Dashboard Content -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <!-- Recent Orders -->
                <div class="col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-shopping-bag me-2"></i>Recent Orders
                            </h5>
                            <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3 pb-3 border-bottom">
                                <div class="col-md-6">
                                    <h6 class="mb-1">Order #ORD-20241003-ABC123</h6>
                                    <small class="text-muted">3 items • Oct 3, 2024</small>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-success">Completed</span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <strong>$149.99</strong>
                                </div>
                            </div>
                            
                            <div class="row mb-3 pb-3 border-bottom">
                                <div class="col-md-6">
                                    <h6 class="mb-1">Order #ORD-20241002-DEF456</h6>
                                    <small class="text-muted">1 item • Oct 2, 2024</small>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-warning text-dark">Pending</span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <strong>$49.99</strong>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="mb-1">Order #ORD-20241001-GHI789</h6>
                                    <small class="text-muted">2 items • Oct 1, 2024</small>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-success">Completed</span>
                                </div>
                                <div class="col-md-3 text-end">
                                    <strong>$89.99</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- AI Recommendations -->
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-magic me-2 text-primary"></i>AI Recommendations
                            </h5>
                            <small class="text-muted">Personalized for you</small>
                        </div>
                        <div class="card-body">
                            <div class="d-flex mb-3">
                                <img src="https://mdbootstrap.com/img/new/standard/city/041.webp" 
                                     class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Premium Dashboard</h6>
                                    <div class="text-primary fw-bold mb-1">$49.99</div>
                                    <small class="text-muted">
                                        <i class="fas fa-lightbulb me-1"></i>AI recommended
                                    </small>
                                </div>
                            </div>
                            
                            <div class="d-flex mb-3">
                                <img src="https://mdbootstrap.com/img/new/standard/city/042.webp" 
                                     class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Mobile App Template</h6>
                                    <div class="text-primary fw-bold mb-1">$99.99</div>
                                    <small class="text-muted">
                                        <i class="fas fa-lightbulb me-1"></i>Popular choice
                                    </small>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <a href="#" class="btn btn-outline-primary btn-sm">View More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card hover-shadow">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-user-edit fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Edit Profile</h6>
                                <small class="text-muted">Update account info</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <div class="card hover-shadow">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-history fa-2x text-success"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Order History</h6>
                                <small class="text-muted">View all purchases</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <div class="card hover-shadow">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-headset fa-2x text-info"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Get Support</h6>
                                <small class="text-muted">Need help? Contact us</small>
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
                SetpUP - Your Digital Products Marketplace
            </p>
        </div>
    </footer>

    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
    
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
            
            console.log('✅ SetpUP Dashboard Demo Loaded');
        });
    </script>
</body>
</html>
