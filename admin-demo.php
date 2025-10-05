<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Demo - SetpUP</title>
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin-demo.php">
                <i class="fas fa-cogs me-2"></i>SetpUP Admin Demo
            </a>
            
            <div class="navbar-nav ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-home me-1"></i>Back to Site
                </a>
            </div>
        </div>
    </nav>

    <!-- Alert Banner -->
    <div class="alert alert-warning alert-dismissible fade show m-0" role="alert">
        <div class="container">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Demo Mode:</strong> This is a demo admin dashboard. 
            <a href="quick-setup.php" class="alert-link">Setup database</a> and 
            <a href="login.php" class="alert-link">login as admin</a> for full functionality.
        </div>
        <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
    </div>

    <div class="container-fluid py-4">
        <!-- Welcome Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Admin Dashboard</h1>
                <p class="text-muted">Welcome to SetpUP Admin! Here's your marketplace overview.</p>
            </div>
            <div>
                <button class="btn btn-primary" data-mdb-toggle="modal" data-mdb-target="#setupModal">
                    <i class="fas fa-database me-2"></i>Setup Guide
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-primary border-4 shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Users</div>
                                <div class="h5 mb-0 fw-bold text-gray-800">1,247</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-success border-4 shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Revenue</div>
                                <div class="h5 mb-0 fw-bold text-gray-800">$45,678.90</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-info border-4 shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Products</div>
                                <div class="h5 mb-0 fw-bold text-gray-800">156</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-box fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-start border-warning border-4 shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1">Total Orders</div>
                                <div class="h5 mb-0 fw-bold text-gray-800">892</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="row">
            <!-- Recent Orders -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-primary">Recent Orders</h6>
                        <span class="badge bg-primary">Demo Data</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>ORD-001</td>
                                        <td>John Doe</td>
                                        <td>$149.99</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>ORD-002</td>
                                        <td>Jane Smith</td>
                                        <td>$89.99</td>
                                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                                    </tr>
                                    <tr>
                                        <td>ORD-003</td>
                                        <td>Mike Johnson</td>
                                        <td>$199.99</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>ORD-004</td>
                                        <td>Sarah Wilson</td>
                                        <td>$49.99</td>
                                        <td><span class="badge bg-info">Processing</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-success">Recent Users</h6>
                        <span class="badge bg-success">Demo Data</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Alice Brown</td>
                                        <td>alice@example.com</td>
                                        <td><span class="badge bg-primary">User</span></td>
                                        <td>Oct 3, 2024</td>
                                    </tr>
                                    <tr>
                                        <td>Bob Davis</td>
                                        <td>bob@example.com</td>
                                        <td><span class="badge bg-primary">User</span></td>
                                        <td>Oct 2, 2024</td>
                                    </tr>
                                    <tr>
                                        <td>Carol White</td>
                                        <td>carol@example.com</td>
                                        <td><span class="badge bg-danger">Admin</span></td>
                                        <td>Oct 1, 2024</td>
                                    </tr>
                                    <tr>
                                        <td>David Green</td>
                                        <td>david@example.com</td>
                                        <td><span class="badge bg-primary">User</span></td>
                                        <td>Sep 30, 2024</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popular Products -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-info">Popular Products</h6>
                        <span class="badge bg-info">Demo Data</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">Premium Dashboard Template</h6>
                                        <p class="card-text text-muted">$149.99</p>
                                        <small class="text-success">
                                            <i class="fas fa-shopping-cart me-1"></i>45 orders
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">Mobile App UI Kit</h6>
                                        <p class="card-text text-muted">$89.99</p>
                                        <small class="text-success">
                                            <i class="fas fa-shopping-cart me-1"></i>32 orders
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">E-commerce Plugin</h6>
                                        <p class="card-text text-muted">$199.99</p>
                                        <small class="text-success">
                                            <i class="fas fa-shopping-cart me-1"></i>28 orders
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Setup Modal -->
    <div class="modal fade" id="setupModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-rocket me-2"></i>SetpUP Admin Setup Guide
                    </h5>
                    <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Follow these steps to access the full admin dashboard:
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-database text-primary me-2"></i>Step 1: Setup Database</h6>
                            <p class="text-muted mb-3">Initialize your MySQL database with tables and sample data.</p>
                            <a href="quick-setup.php" class="btn btn-primary btn-sm mb-3">
                                <i class="fas fa-database me-1"></i>Run Database Setup
                            </a>
                        </div>
                        
                        <div class="col-md-6">
                            <h6><i class="fas fa-user-shield text-success me-2"></i>Step 2: Login as Admin</h6>
                            <p class="text-muted mb-3">Use the demo admin credentials to access the dashboard.</p>
                            <a href="login.php" class="btn btn-success btn-sm mb-3">
                                <i class="fas fa-sign-in-alt me-1"></i>Admin Login
                            </a>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6><i class="fas fa-key text-warning me-2"></i>Admin Credentials</h6>
                    <div class="bg-light p-3 rounded">
                        <strong>Email:</strong> admin@smartupsell.com<br>
                        <strong>Password:</strong> admin123<br>
                        <small class="text-muted">These will be created during database setup</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Close</button>
                    <a href="quick-setup.php" class="btn btn-primary">Start Setup</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            console.log('✅ SetpUP Admin Demo Loaded');
        });
    </script>
</body>
</html>
