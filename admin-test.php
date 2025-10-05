<?php
// Simple test admin page without authentication
session_start();

// Mock data for testing
$stats = [
    'total_users' => 25,
    'total_products' => 12,
    'total_orders' => 48,
    'total_revenue' => 2450.00
];

$recentOrders = [
    ['order_number' => 'ORD-20241005-001', 'user_name' => 'John Doe', 'total_amount' => 99.99, 'payment_status' => 'completed'],
    ['order_number' => 'ORD-20241005-002', 'user_name' => 'Jane Smith', 'total_amount' => 149.99, 'payment_status' => 'pending']
];

$recentUsers = [
    ['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'role' => 'user', 'created_at' => '2024-10-05 10:30:00'],
    ['name' => 'Bob Wilson', 'email' => 'bob@example.com', 'role' => 'user', 'created_at' => '2024-10-05 09:15:00']
];

$popularProducts = [
    ['title' => 'Premium Template Pack', 'price' => 49.99, 'order_count' => 15],
    ['title' => 'WordPress Plugin Suite', 'price' => 79.99, 'order_count' => 12]
];

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

$pageTitle = 'Admin Dashboard - SetpUP (Test)';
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
    
    <style>
        .admin-sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .admin-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .test-banner {
            background: #fef3c7;
            color: #92400e;
            padding: 10px;
            text-align: center;
            border-bottom: 2px solid #f59e0b;
        }
        
        /* Modal Fixes */
        .modal {
            z-index: 1050;
        }
        .modal-backdrop {
            z-index: 1040;
        }
        .modal.show {
            display: block !important;
        }
        
        /* Ensure modal content is visible */
        .modal-dialog {
            margin: 1.75rem auto;
        }
        
        /* Fix for modal scrolling */
        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <!-- Test Banner -->
    <div class="test-banner">
        <i class="fas fa-flask me-2"></i>
        <strong>TEST MODE:</strong> This is a test version of the admin panel without authentication
    </div>

    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin-test.php">
                <i class="fas fa-cogs me-2"></i>SetpUP Admin (Test)
            </a>
            
            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#adminNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="admin-test.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="alert('Create admin user first!')">
                            <i class="fas fa-users me-1"></i>Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="alert('Create admin user first!')">
                            <i class="fas fa-box me-1"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="alert('Create admin user first!')">
                            <i class="fas fa-shopping-cart me-1"></i>Orders
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="index.php" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-home me-1"></i>View Site
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="create-admin.php" class="btn btn-warning btn-sm me-2">
                            <i class="fas fa-user-plus me-1"></i>Create Admin
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>Test Admin
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="login.php">
                                <i class="fas fa-sign-in-alt me-2"></i>Real Login
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Admin Content -->
            <main class="col-12 admin-content p-4">
                <!-- Welcome Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-1">Admin Dashboard</h1>
                        <p class="text-muted">Welcome to SetpUP Admin Panel! This is a test version.</p>
                    </div>
                    <div>
                        <a href="create-admin.php" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Create Real Admin
                        </a>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Users</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['total_users']); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo formatPrice($stats['total_revenue']); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Products</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['total_products']); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-box fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Orders</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['total_orders']); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-shopping-cart fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Setup Instructions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Setup Required
                                </h5>
                            </div>
                            <div class="card-body">
                                <p>To use the full admin panel, please complete these steps:</p>
                                <ol>
                                    <li><strong>Create Admin User:</strong> <a href="create-admin.php" class="btn btn-sm btn-primary">Go to Admin Creation</a></li>
                                    <li><strong>Login:</strong> <a href="login.php" class="btn btn-sm btn-success">Go to Login Page</a></li>
                                    <li><strong>Access Full Admin:</strong> <a href="admin.php" class="btn btn-sm btn-info">Try Admin Panel</a></li>
                                </ol>
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Demo Credentials:</strong> admin@smartupsell.com / admin123
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AI Email Recommendations Section -->
                <div class="row mb-5">
                    <div class="col-12">
                        <h2 class="mb-3">
                            <i class="fas fa-envelope me-2"></i>📧 AI-Driven Email Recommendations — Personalized Emails Sent Based on User Behavior
                        </h2>
                        
                        <!-- Summary Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white" style="cursor: pointer;" onclick="openEmailsModal()">
                                    <div class="card-body text-center">
                                        <h4>1,247</h4>
                                        <small>Total Emails Sent</small>
                                        <div class="mt-2">
                                            <i class="fas fa-eye"></i> Click to view all
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white" style="cursor: pointer;" onclick="openOpenRateModal()">
                                    <div class="card-body text-center">
                                        <h4>68.3%</h4>
                                        <small>Open Rate</small>
                                        <div class="mt-2">
                                            <i class="fas fa-chart-line"></i> View details
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white" style="cursor: pointer;" onclick="openClickRateModal()">
                                    <div class="card-body text-center">
                                        <h4>24.7%</h4>
                                        <small>Click Rate</small>
                                        <div class="mt-2">
                                            <i class="fas fa-mouse-pointer"></i> View details
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white" style="cursor: pointer;" onclick="openConversionRateModal()">
                                    <div class="card-body text-center">
                                        <h4>12.4%</h4>
                                        <small>Conversion Rate</small>
                                        <div class="mt-2">
                                            <i class="fas fa-shopping-cart"></i> View details
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bulk AI Email Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card shadow border-0">
                                    <div class="card-header text-white" style="background-color: #007bff !important;">
                                        <h5 class="mb-0" style="color: white !important;">
                                            <i class="fas fa-paper-plane me-2"></i>📨 Send Bulk AI-Personalized Emails
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <p class="mb-2">
                                                    <strong>Send personalized upgrade or feature suggestion emails to all users in one click.</strong>
                                                </p>
                                                <p class="text-muted mb-0">
                                                    The AI model will automatically tailor each message based on user activity, purchase history, and behavior patterns. 
                                                    Each email will include relevant product recommendations and personalized content.
                                                </p>
                                                
                                                <!-- Status Indicator -->
                                                <div class="mt-3">
                                                    <div id="emailStatus" class="d-flex align-items-center">
                                                        <span class="badge bg-secondary me-2" id="statusBadge">Ready</span>
                                                        <small class="text-muted" id="statusText">Ready to send personalized emails to 1,247 users</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- Progress Bar (hidden initially) -->
                                                <div id="progressContainer" class="mt-3" style="display: none;">
                                                    <div class="progress" style="height: 8px;">
                                                        <div id="progressBar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
                                                             role="progressbar" style="width: 0%"></div>
                                                    </div>
                                                    <small class="text-muted mt-1" id="progressText">Preparing emails...</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <div class="d-grid gap-2">
                                                    <button id="sendBulkEmailBtn" class="btn btn-primary btn-lg" onclick="sendBulkEmails()">
                                                        <i class="fas fa-paper-plane me-2"></i>Send Emails Now
                                                    </button>
                                                    <button class="btn btn-outline-secondary btn-sm" onclick="previewBulkEmail()">
                                                        <i class="fas fa-eye me-2"></i>Preview Sample Email
                                                    </button>
                                                </div>
                                                
                                                <!-- Quick Stats -->
                                                <div class="mt-3">
                                                    <div class="row text-center">
                                                        <div class="col-4">
                                                            <div class="border rounded p-2">
                                                                <h6 class="mb-0 text-primary">1,247</h6>
                                                                <small class="text-muted">Total Users</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <div class="border rounded p-2">
                                                                <h6 class="mb-0 text-success">892</h6>
                                                                <small class="text-muted">Active Users</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <div class="border rounded p-2">
                                                                <h6 class="mb-0 text-info">355</h6>
                                                                <small class="text-muted">Premium Users</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- AI Email Recommendations Table -->
                        <div class="card shadow">
                            <div class="card-header text-white" style="background-color: #007bff !important;">
                                <h5 class="mb-0" style="color: white !important;">
                                    <i class="fas fa-robot me-2"></i>AI Email Campaign Analytics
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" style="font-size: 14px;">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>User ID</th>
                                                <th>Email Type</th>
                                                <th>Recommended Products</th>
                                                <th>Trigger Reason</th>
                                                <th>AI Confidence</th>
                                                <th>Sent Time</th>
                                                <th>Opened</th>
                                                <th>Clicked</th>
                                                <th>Converted</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-light">
                                                <td><strong>#U1247</strong></td>
                                                <td><span class="badge bg-primary">Upsell</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=60&h=60&fit=crop&crop=center" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="WordPress Theme">
                                                        <small>Premium WordPress Theme<br><span class="text-muted">$79.99</span></small>
                                                    </div>
                                                </td>
                                                <td><small>Viewed "Basic Theme" 8 times<br>Spent 15+ min on product page</small></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-success" style="width: 92%">92%</div>
                                                    </div>
                                                </td>
                                                <td><small>Oct 5, 2:30 PM</small></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                            </tr>
                                            <tr>
                                                <td><strong>#U1156</strong></td>
                                                <td><span class="badge bg-info">Cross-Sell</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=60&h=60&fit=crop&crop=center" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="SEO Plugin">
                                                        <small>SEO Plugin Bundle<br><span class="text-muted">$49.99</span></small>
                                                    </div>
                                                </td>
                                                <td><small>Purchased "Website Builder"<br>Similar users bought SEO tools</small></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-info" style="width: 78%">78%</div>
                                                    </div>
                                                </td>
                                                <td><small>Oct 5, 1:45 PM</small></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                            </tr>
                                            <tr class="table-light">
                                                <td><strong>#U0892</strong></td>
                                                <td><span class="badge bg-warning">Reminder</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=60&h=60&fit=crop&crop=center" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="E-commerce Template">
                                                        <small>E-commerce Template<br><span class="text-muted">$129.99</span></small>
                                                    </div>
                                                </td>
                                                <td><small>Abandoned cart 3 days ago<br>High-value item ($129.99)</small></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-warning" style="width: 65%">65%</div>
                                                    </div>
                                                </td>
                                                <td><small>Oct 5, 12:15 PM</small></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-clock text-warning"></i></td>
                                            </tr>
                                            <tr>
                                                <td><strong>#U2341</strong></td>
                                                <td><span class="badge bg-secondary">Seasonal</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://images.unsplash.com/photo-1512389142860-9c449e58a543?w=60&h=60&fit=crop&crop=center" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="Holiday Templates">
                                                        <small>Holiday Templates Pack<br><span class="text-muted">$39.99</span></small>
                                                    </div>
                                                </td>
                                                <td><small>Seasonal pattern detected<br>Bought holiday items last year</small></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-secondary" style="width: 84%">84%</div>
                                                    </div>
                                                </td>
                                                <td><small>Oct 5, 11:30 AM</small></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                            </tr>
                                            <tr class="table-light">
                                                <td><strong>#U1789</strong></td>
                                                <td><span class="badge bg-danger">Win-Back</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=60&h=60&fit=crop&crop=center" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="Starter Bundle">
                                                        <small>Starter Bundle (50% OFF)<br><span class="text-muted">$24.99</span></small>
                                                    </div>
                                                </td>
                                                <td><small>Inactive for 45 days<br>Previous high-value customer</small></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-danger" style="width: 71%">71%</div>
                                                    </div>
                                                </td>
                                                <td><small>Oct 5, 10:00 AM</small></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                            </tr>
                                            <tr>
                                                <td><strong>#U3456</strong></td>
                                                <td><span class="badge bg-success">New Customer</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://images.unsplash.com/photo-1481487196290-c152efe083f5?w=60&h=60&fit=crop&crop=center" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="Beginner Guide">
                                                        <small>Beginner's Guide Bundle<br><span class="text-muted">$19.99</span></small>
                                                    </div>
                                                </td>
                                                <td><small>First-time visitor<br>Browsed "Getting Started" section</small></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-success" style="width: 89%">89%</div>
                                                    </div>
                                                </td>
                                                <td><small>Oct 5, 9:15 AM</small></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-check-circle text-success"></i></td>
                                                <td><i class="fas fa-clock text-warning"></i></td>
                                            </tr>
                                            <tr class="table-light">
                                                <td><strong>#U0567</strong></td>
                                                <td><span class="badge bg-info">Recommendation</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=60&h=60&fit=crop&crop=center" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="Analytics Tool">
                                                        <small>Advanced Analytics Tool<br><span class="text-muted">$99.99</span></small>
                                                    </div>
                                                </td>
                                                <td><small>Similar users with same behavior<br>Collaborative filtering match</small></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-info" style="width: 76%">76%</div>
                                                    </div>
                                                </td>
                                                <td><small>Oct 5, 8:45 AM</small></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                                <td><i class="fas fa-times-circle text-danger"></i></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- AI Insights Panel -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card border-left-primary">
                                    <div class="card-body">
                                        <h6 class="text-primary"><i class="fas fa-brain me-2"></i>AI Behavior Analysis</h6>
                                        <ul class="list-unstyled mb-0">
                                            <li><i class="fas fa-eye text-info me-2"></i>Page views & time spent</li>
                                            <li><i class="fas fa-mouse-pointer text-success me-2"></i>Click patterns & interactions</li>
                                            <li><i class="fas fa-search text-warning me-2"></i>Search queries & filters</li>
                                            <li><i class="fas fa-shopping-cart text-primary me-2"></i>Cart additions & abandonments</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-left-success">
                                    <div class="card-body">
                                        <h6 class="text-success"><i class="fas fa-chart-line me-2"></i>Purchase Intelligence</h6>
                                        <ul class="list-unstyled mb-0">
                                            <li><i class="fas fa-history text-info me-2"></i>Order history & frequency</li>
                                            <li><i class="fas fa-tags text-success me-2"></i>Preferred categories & brands</li>
                                            <li><i class="fas fa-calendar text-warning me-2"></i>Seasonal buying patterns</li>
                                            <li><i class="fas fa-users text-primary me-2"></i>Similar customer behaviors</li>
                                        </ul>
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
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Recent Orders (Sample Data)</h6>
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
                                            <?php foreach ($recentOrders as $order): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                                <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                                <td><?php echo formatPrice($order['total_amount']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $order['payment_status'] == 'completed' ? 'success' : 'warning'; ?>">
                                                        <?php echo ucfirst($order['payment_status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Users -->
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-success">Recent Users (Sample Data)</h6>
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
                                            <?php foreach ($recentUsers as $recentUser): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($recentUser['name']); ?></td>
                                                <td><?php echo htmlspecialchars($recentUser['email']); ?></td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        <?php echo ucfirst($recentUser['role']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($recentUser['created_at'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- All Emails Modal -->
    <div class="modal fade" id="allEmailsModal" tabindex="-1" aria-labelledby="allEmailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="allEmailsModalLabel">
                        <i class="fas fa-envelope-open me-2"></i>All Sent Emails (1,247 Total)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <!-- Filter Bar -->
                    <div class="p-3 bg-light border-bottom">
                        <div class="row">
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" id="emailTypeFilter">
                                    <option value="">All Email Types</option>
                                    <option value="upsell">Upsell</option>
                                    <option value="cross-sell">Cross-Sell</option>
                                    <option value="reminder">Reminder</option>
                                    <option value="seasonal">Seasonal</option>
                                    <option value="win-back">Win-Back</option>
                                    <option value="new-customer">New Customer</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select form-select-sm" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="opened">Opened</option>
                                    <option value="clicked">Clicked</option>
                                    <option value="converted">Converted</option>
                                    <option value="not-opened">Not Opened</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="date" class="form-control form-control-sm" id="dateFilter" value="2024-10-05">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" placeholder="Search users..." id="userSearch">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Emails Table -->
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover mb-0" style="font-size: 13px;">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th>Time</th>
                                    <th>User</th>
                                    <th>Email Type</th>
                                    <th>Subject</th>
                                    <th>Product</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="emailsTableBody">
                                <!-- Email rows will be populated here -->
                                <tr>
                                    <td><small>Oct 5, 2:30 PM</small></td>
                                    <td><strong>#U1247</strong><br><small>john.doe@email.com</small></td>
                                    <td><span class="badge bg-primary">Upsell</span></td>
                                    <td><small>Upgrade to Premium WordPress Theme</small></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=30&h=30&fit=crop" class="rounded me-1" style="width: 25px; height: 25px;">
                                            <small>Premium Theme</small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-check-circle text-success me-1" title="Opened"></i>
                                        <i class="fas fa-mouse-pointer text-info me-1" title="Clicked"></i>
                                        <i class="fas fa-shopping-cart text-warning" title="Converted"></i>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewEmail('email1')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><small>Oct 5, 2:15 PM</small></td>
                                    <td><strong>#U1156</strong><br><small>jane.smith@email.com</small></td>
                                    <td><span class="badge bg-info">Cross-Sell</span></td>
                                    <td><small>Complete Your Website with SEO Tools</small></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=30&h=30&fit=crop" class="rounded me-1" style="width: 25px; height: 25px;">
                                            <small>SEO Bundle</small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-check-circle text-success me-1" title="Opened"></i>
                                        <i class="fas fa-times-circle text-danger me-1" title="Not Clicked"></i>
                                        <i class="fas fa-times-circle text-danger" title="Not Converted"></i>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewEmail('email2')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><small>Oct 5, 2:00 PM</small></td>
                                    <td><strong>#U0892</strong><br><small>mike.wilson@email.com</small></td>
                                    <td><span class="badge bg-warning">Reminder</span></td>
                                    <td><small>Don't Miss Out - Complete Your Purchase</small></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=30&h=30&fit=crop" class="rounded me-1" style="width: 25px; height: 25px;">
                                            <small>E-commerce Template</small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-check-circle text-success me-1" title="Opened"></i>
                                        <i class="fas fa-check-circle text-success me-1" title="Clicked"></i>
                                        <i class="fas fa-clock text-warning" title="Pending"></i>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewEmail('email3')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><small>Oct 5, 1:45 PM</small></td>
                                    <td><strong>#U2341</strong><br><small>sarah.brown@email.com</small></td>
                                    <td><span class="badge bg-secondary">Seasonal</span></td>
                                    <td><small>Get Ready for the Holidays - Special Templates</small></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1512389142860-9c449e58a543?w=30&h=30&fit=crop" class="rounded me-1" style="width: 25px; height: 25px;">
                                            <small>Holiday Pack</small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-times-circle text-danger me-1" title="Not Opened"></i>
                                        <i class="fas fa-times-circle text-danger me-1" title="Not Clicked"></i>
                                        <i class="fas fa-times-circle text-danger" title="Not Converted"></i>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewEmail('email4')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><small>Oct 5, 1:30 PM</small></td>
                                    <td><strong>#U1789</strong><br><small>david.lee@email.com</small></td>
                                    <td><span class="badge bg-danger">Win-Back</span></td>
                                    <td><small>We Miss You! 50% Off Everything</small></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=30&h=30&fit=crop" class="rounded me-1" style="width: 25px; height: 25px;">
                                            <small>Starter Bundle</small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-check-circle text-success me-1" title="Opened"></i>
                                        <i class="fas fa-times-circle text-danger me-1" title="Not Clicked"></i>
                                        <i class="fas fa-times-circle text-danger" title="Not Converted"></i>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewEmail('email5')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><small>Oct 5, 1:15 PM</small></td>
                                    <td><strong>#U3456</strong><br><small>emma.davis@email.com</small></td>
                                    <td><span class="badge bg-success">New Customer</span></td>
                                    <td><small>Welcome! Start Your Journey with Our Beginner's Guide</small></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1481487196290-c152efe083f5?w=30&h=30&fit=crop" class="rounded me-1" style="width: 25px; height: 25px;">
                                            <small>Beginner Guide</small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-check-circle text-success me-1" title="Opened"></i>
                                        <i class="fas fa-check-circle text-success me-1" title="Clicked"></i>
                                        <i class="fas fa-clock text-warning" title="Pending"></i>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewEmail('email6')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><small>Oct 5, 1:00 PM</small></td>
                                    <td><strong>#U0567</strong><br><small>alex.johnson@email.com</small></td>
                                    <td><span class="badge bg-info">Recommendation</span></td>
                                    <td><small>Based on Your Activity - Advanced Analytics</small></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=30&h=30&fit=crop" class="rounded me-1" style="width: 25px; height: 25px;">
                                            <small>Analytics Tool</small>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-times-circle text-danger me-1" title="Not Opened"></i>
                                        <i class="fas fa-times-circle text-danger me-1" title="Not Clicked"></i>
                                        <i class="fas fa-times-circle text-danger" title="Not Converted"></i>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewEmail('email7')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <!-- More email rows... -->
                                <tr>
                                    <td colspan="7" class="text-center py-3">
                                        <button class="btn btn-outline-primary btn-sm" onclick="loadMoreEmails()">
                                            <i class="fas fa-plus me-2"></i>Load More Emails (1,240 remaining)
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="me-auto">
                        <small class="text-muted">Showing 7 of 1,247 emails</small>
                    </div>
                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="exportEmails()">
                        <i class="fas fa-download me-2"></i>Export All
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Open Rate Modal -->
    <div class="modal fade" id="openRateModal" tabindex="-1" aria-labelledby="openRateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="openRateModalLabel">
                        <i class="fas fa-chart-line me-2"></i>Email Open Rate Analytics (68.3%)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Open Rate Stats -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-success">852</h3>
                                    <small>Emails Opened</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-danger">395</h3>
                                    <small>Not Opened</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-primary">1,247</h3>
                                    <small>Total Sent</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Open Rate by Email Type -->
                    <h6>Open Rate by Email Type</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Email Type</th>
                                    <th>Sent</th>
                                    <th>Opened</th>
                                    <th>Open Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge bg-primary">Upsell</span></td>
                                    <td>312</td>
                                    <td>245</td>
                                    <td><strong>78.5%</strong></td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-info">Cross-Sell</span></td>
                                    <td>198</td>
                                    <td>134</td>
                                    <td><strong>67.7%</strong></td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-warning">Reminder</span></td>
                                    <td>287</td>
                                    <td>201</td>
                                    <td><strong>70.0%</strong></td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-success">New Customer</span></td>
                                    <td>156</td>
                                    <td>98</td>
                                    <td><strong>62.8%</strong></td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-danger">Win-Back</span></td>
                                    <td>294</td>
                                    <td>174</td>
                                    <td><strong>59.2%</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Click Rate Modal -->
    <div class="modal fade" id="clickRateModal" tabindex="-1" aria-labelledby="clickRateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="clickRateModalLabel">
                        <i class="fas fa-mouse-pointer me-2"></i>Email Click Rate Analytics (24.7%)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Click Rate Stats -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-info">308</h3>
                                    <small>Emails Clicked</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-warning">544</h3>
                                    <small>Opened but Not Clicked</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-primary">36.1%</h3>
                                    <small>Click-to-Open Rate</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Most Clicked Products -->
                    <h6>Most Clicked Products</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Emails Sent</th>
                                    <th>Clicks</th>
                                    <th>Click Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>Premium WordPress Theme</small>
                                        </div>
                                    </td>
                                    <td>312</td>
                                    <td>89</td>
                                    <td><strong>28.5%</strong></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>E-commerce Template</small>
                                        </div>
                                    </td>
                                    <td>287</td>
                                    <td>76</td>
                                    <td><strong>26.5%</strong></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>SEO Plugin Bundle</small>
                                        </div>
                                    </td>
                                    <td>198</td>
                                    <td>52</td>
                                    <td><strong>26.3%</strong></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1481487196290-c152efe083f5?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>Beginner's Guide Bundle</small>
                                        </div>
                                    </td>
                                    <td>156</td>
                                    <td>38</td>
                                    <td><strong>24.4%</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Conversion Rate Modal -->
    <div class="modal fade" id="conversionRateModal" tabindex="-1" aria-labelledby="conversionRateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="conversionRateModalLabel">
                        <i class="fas fa-shopping-cart me-2"></i>Email Conversion Rate Analytics (12.4%)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Conversion Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-success">155</h3>
                                    <small>Conversions</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-primary">$18,745</h3>
                                    <small>Revenue Generated</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-warning">$121</h3>
                                    <small>Avg Order Value</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3 class="text-info">50.3%</h3>
                                    <small>Click-to-Conversion</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Top Converting Products -->
                    <h6>Top Converting Products</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Clicks</th>
                                    <th>Conversions</th>
                                    <th>Conversion Rate</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>Premium WordPress Theme</small>
                                        </div>
                                    </td>
                                    <td>89</td>
                                    <td>47</td>
                                    <td><strong>52.8%</strong></td>
                                    <td><strong>$3,759</strong></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>E-commerce Template</small>
                                        </div>
                                    </td>
                                    <td>76</td>
                                    <td>34</td>
                                    <td><strong>44.7%</strong></td>
                                    <td><strong>$4,420</strong></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1432888622747-4eb9a8efeb07?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>SEO Plugin Bundle</small>
                                        </div>
                                    </td>
                                    <td>52</td>
                                    <td>26</td>
                                    <td><strong>50.0%</strong></td>
                                    <td><strong>$1,300</strong></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1481487196290-c152efe083f5?w=30&h=30&fit=crop" class="rounded me-2" style="width: 25px; height: 25px;">
                                            <small>Beginner's Guide Bundle</small>
                                        </div>
                                    </td>
                                    <td>38</td>
                                    <td>19</td>
                                    <td><strong>50.0%</strong></td>
                                    <td><strong>$380</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Conversion Funnel -->
                    <h6 class="mt-4">Email Conversion Funnel</h6>
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div class="text-center">
                                    <h5>1,247</h5>
                                    <small>Emails Sent</small>
                                </div>
                                <i class="fas fa-arrow-right text-muted"></i>
                                <div class="text-center">
                                    <h5>852</h5>
                                    <small>Opened (68.3%)</small>
                                </div>
                                <i class="fas fa-arrow-right text-muted"></i>
                                <div class="text-center">
                                    <h5>308</h5>
                                    <small>Clicked (24.7%)</small>
                                </div>
                                <i class="fas fa-arrow-right text-muted"></i>
                                <div class="text-center">
                                    <h5>155</h5>
                                    <small>Converted (12.4%)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Email Preview Modal -->
    <div class="modal fade" id="bulkEmailPreviewModal" tabindex="-1" aria-labelledby="bulkEmailPreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="bulkEmailPreviewModalLabel">
                        <i class="fas fa-eye me-2"></i>AI-Personalized Email Preview
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Sample Preview:</strong> This is how the AI will personalize emails for different user types.
                    </div>
                    
                    <!-- Email Preview Tabs -->
                    <ul class="nav nav-tabs" id="emailPreviewTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="new-user-tab" data-bs-toggle="tab" data-bs-target="#new-user" type="button">
                                New User
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="active-user-tab" data-bs-toggle="tab" data-bs-target="#active-user" type="button">
                                Active User
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="premium-user-tab" data-bs-toggle="tab" data-bs-target="#premium-user" type="button">
                                Premium User
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-3" id="emailPreviewTabsContent">
                        <!-- New User Email -->
                        <div class="tab-pane fade show active" id="new-user" role="tabpanel">
                            <div class="border rounded p-3 bg-light">
                                <h6><strong>Subject:</strong> Welcome to SetpUP! Unlock Your Digital Potential 🚀</h6>
                                <hr>
                                <p><strong>Hi John,</strong></p>
                                <p>Welcome to SetpUP! We noticed you recently joined our platform. Based on your browsing activity, we think you'd love our <strong>Beginner's Guide Bundle</strong> - perfect for getting started with digital products.</p>
                                
                                <div class="row my-3">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <img src="https://images.unsplash.com/photo-1481487196290-c152efe083f5?w=60&h=60&fit=crop" class="rounded mb-2" style="width: 50px; height: 50px;">
                                                <h6>Beginner's Guide Bundle</h6>
                                                <p class="text-success"><strong>$19.99</strong> <small class="text-muted">(50% off)</small></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <p><strong>Why this is perfect for you:</strong></p>
                                <ul>
                                    <li>You visited our "Getting Started" section 3 times</li>
                                    <li>Similar new users love this bundle</li>
                                    <li>Includes step-by-step tutorials</li>
                                </ul>
                                
                                <p>Ready to start your journey? <a href="#" class="btn btn-primary btn-sm">Get Started Now</a></p>
                            </div>
                        </div>
                        
                        <!-- Active User Email -->
                        <div class="tab-pane fade" id="active-user" role="tabpanel">
                            <div class="border rounded p-3 bg-light">
                                <h6><strong>Subject:</strong> Sarah, Upgrade Your Toolkit - Premium WordPress Theme Inside! 🎨</h6>
                                <hr>
                                <p><strong>Hi Sarah,</strong></p>
                                <p>We've been watching your activity and noticed you've been exploring our WordPress themes. Based on your recent purchases and time spent on premium features, we think you're ready for our <strong>Premium WordPress Theme Collection</strong>.</p>
                                
                                <div class="row my-3">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=60&h=60&fit=crop" class="rounded mb-2" style="width: 50px; height: 50px;">
                                                <h6>Premium WordPress Theme</h6>
                                                <p class="text-success"><strong>$79.99</strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <p><strong>AI detected these patterns:</strong></p>
                                <ul>
                                    <li>You viewed basic themes 8 times in the last week</li>
                                    <li>Spent 15+ minutes on premium feature pages</li>
                                    <li>Users with similar behavior upgraded within 7 days</li>
                                </ul>
                                
                                <p>Take your website to the next level! <a href="#" class="btn btn-primary btn-sm">Upgrade Now</a></p>
                            </div>
                        </div>
                        
                        <!-- Premium User Email -->
                        <div class="tab-pane fade" id="premium-user" role="tabpanel">
                            <div class="border rounded p-3 bg-light">
                                <h6><strong>Subject:</strong> Mike, Exclusive Advanced Analytics Tool - Just for Premium Members 📊</h6>
                                <hr>
                                <p><strong>Hi Mike,</strong></p>
                                <p>As one of our valued premium members, you get first access to our new <strong>Advanced Analytics Tool</strong>. Based on your purchase history and engagement with data-driven products, this is a perfect match for your needs.</p>
                                
                                <div class="row my-3">
                                    <div class="col-md-6">
                                        <div class="card border-warning">
                                            <div class="card-body text-center">
                                                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=60&h=60&fit=crop" class="rounded mb-2" style="width: 50px; height: 50px;">
                                                <h6>Advanced Analytics Tool</h6>
                                                <p class="text-success"><strong>$99.99</strong> <small class="text-muted">Premium Exclusive</small></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <p><strong>Why this matches your profile:</strong></p>
                                <ul>
                                    <li>You've purchased 5+ analytics-related products</li>
                                    <li>High engagement with dashboard features</li>
                                    <li>Premium member since 2023</li>
                                </ul>
                                
                                <p>Exclusive early access ends soon! <a href="#" class="btn btn-warning btn-sm">Get Exclusive Access</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="sendBulkEmails()" data-bs-dismiss="modal">
                        <i class="fas fa-paper-plane me-2"></i>Send These Emails Now
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JavaScript (fallback) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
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
            
            console.log('✅ SetpUP Admin Test Dashboard Loaded');
        });

        // Open Emails Modal Function
        function openEmailsModal() {
            console.log('Opening emails modal...');
            
            // Try MDBootstrap first
            try {
                const modal = new mdb.Modal(document.getElementById('allEmailsModal'));
                modal.show();
                console.log('Modal opened with MDBootstrap');
            } catch (error) {
                console.log('MDBootstrap failed, trying Bootstrap 5:', error);
                
                // Fallback to Bootstrap 5
                try {
                    const modal = new bootstrap.Modal(document.getElementById('allEmailsModal'));
                    modal.show();
                    console.log('Modal opened with Bootstrap 5');
                } catch (error2) {
                    console.log('Bootstrap 5 failed, using manual method:', error2);
                    
                    // Manual fallback
                    const modalElement = document.getElementById('allEmailsModal');
                    modalElement.style.display = 'block';
                    modalElement.classList.add('show');
                    modalElement.setAttribute('aria-modal', 'true');
                    modalElement.setAttribute('role', 'dialog');
                    
                    // Add backdrop
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.id = 'modal-backdrop';
                    document.body.appendChild(backdrop);
                    
                    // Add close functionality
                    const closeButtons = modalElement.querySelectorAll('[data-mdb-dismiss="modal"], .btn-secondary');
                    closeButtons.forEach(btn => {
                        btn.onclick = function() {
                            closeEmailsModal();
                        };
                    });
                    
                    console.log('Modal opened manually');
                }
            }
        }

        // Close Emails Modal Function
        function closeEmailsModal() {
            const modalElement = document.getElementById('allEmailsModal');
            modalElement.style.display = 'none';
            modalElement.classList.remove('show');
            modalElement.removeAttribute('aria-modal');
            modalElement.removeAttribute('role');
            
            // Remove backdrop
            const backdrop = document.getElementById('modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
            
            console.log('Modal closed manually');
        }

        // Open Rate Modal Function
        function openOpenRateModal() {
            console.log('Opening open rate modal...');
            try {
                const modal = new bootstrap.Modal(document.getElementById('openRateModal'));
                modal.show();
            } catch (error) {
                console.log('Bootstrap failed, using manual method:', error);
                const modalElement = document.getElementById('openRateModal');
                modalElement.style.display = 'block';
                modalElement.classList.add('show');
                
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.onclick = () => closeModal('openRateModal');
                document.body.appendChild(backdrop);
            }
        }

        // Click Rate Modal Function
        function openClickRateModal() {
            console.log('Opening click rate modal...');
            try {
                const modal = new bootstrap.Modal(document.getElementById('clickRateModal'));
                modal.show();
            } catch (error) {
                console.log('Bootstrap failed, using manual method:', error);
                const modalElement = document.getElementById('clickRateModal');
                modalElement.style.display = 'block';
                modalElement.classList.add('show');
                
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.onclick = () => closeModal('clickRateModal');
                document.body.appendChild(backdrop);
            }
        }

        // Conversion Rate Modal Function
        function openConversionRateModal() {
            console.log('Opening conversion rate modal...');
            try {
                const modal = new bootstrap.Modal(document.getElementById('conversionRateModal'));
                modal.show();
            } catch (error) {
                console.log('Bootstrap failed, using manual method:', error);
                const modalElement = document.getElementById('conversionRateModal');
                modalElement.style.display = 'block';
                modalElement.classList.add('show');
                
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.onclick = () => closeModal('conversionRateModal');
                document.body.appendChild(backdrop);
            }
        }

        // Generic close modal function
        function closeModal(modalId) {
            const modalElement = document.getElementById(modalId);
            modalElement.style.display = 'none';
            modalElement.classList.remove('show');
            
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
        }

        // Email Modal Functions
        function viewEmail(emailId) {
            alert('Viewing email: ' + emailId + '\n\nThis would open the full email content in a new modal or page.');
        }

        function loadMoreEmails() {
            alert('Loading more emails...\n\nThis would fetch additional emails from the server via AJAX.');
        }

        function exportEmails() {
            alert('Exporting all emails...\n\nThis would generate a CSV/Excel file with all email data.');
        }

        // Filter functionality (basic demo)
        document.getElementById('emailTypeFilter').addEventListener('change', function() {
            console.log('Filter by email type:', this.value);
        });

        document.getElementById('statusFilter').addEventListener('change', function() {
            console.log('Filter by status:', this.value);
        });

        document.getElementById('dateFilter').addEventListener('change', function() {
            console.log('Filter by date:', this.value);
        });

        document.getElementById('userSearch').addEventListener('input', function() {
            console.log('Search users:', this.value);
        });

        // Bulk Email Functions
        function previewBulkEmail() {
            console.log('Opening bulk email preview...');
            try {
                const modal = new bootstrap.Modal(document.getElementById('bulkEmailPreviewModal'));
                modal.show();
            } catch (error) {
                console.log('Bootstrap failed, using manual method:', error);
                const modalElement = document.getElementById('bulkEmailPreviewModal');
                modalElement.style.display = 'block';
                modalElement.classList.add('show');
                
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.onclick = () => closeModal('bulkEmailPreviewModal');
                document.body.appendChild(backdrop);
            }
        }

        function sendBulkEmails() {
            console.log('Starting bulk email send process...');
            
            // Update UI elements
            const statusBadge = document.getElementById('statusBadge');
            const statusText = document.getElementById('statusText');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const sendButton = document.getElementById('sendBulkEmailBtn');
            
            // Disable button and show pending status
            sendButton.disabled = true;
            sendButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            
            statusBadge.className = 'badge bg-warning me-2';
            statusBadge.textContent = 'Pending';
            statusText.textContent = 'Preparing personalized emails for 1,247 users...';
            
            // Show progress bar
            progressContainer.style.display = 'block';
            
            // Simulate email sending process
            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 15;
                if (progress > 100) progress = 100;
                
                progressBar.style.width = progress + '%';
                
                if (progress < 30) {
                    statusBadge.className = 'badge bg-info me-2';
                    statusBadge.textContent = 'Analyzing';
                    statusText.textContent = 'AI analyzing user behavior patterns...';
                    progressText.textContent = 'Analyzing user data and preferences...';
                } else if (progress < 60) {
                    statusBadge.className = 'badge bg-primary me-2';
                    statusBadge.textContent = 'Personalizing';
                    statusText.textContent = 'Generating personalized content for each user...';
                    progressText.textContent = 'Creating personalized email content...';
                } else if (progress < 90) {
                    statusBadge.className = 'badge bg-warning me-2';
                    statusBadge.textContent = 'Sending';
                    statusText.textContent = 'Sending emails to users...';
                    progressText.textContent = `Sending emails... ${Math.floor(progress * 12.47)} of 1,247 sent`;
                } else if (progress >= 100) {
                    clearInterval(interval);
                    
                    // Success state
                    statusBadge.className = 'badge bg-success me-2';
                    statusBadge.textContent = 'Completed';
                    statusText.textContent = '✅ Successfully sent 1,247 personalized emails!';
                    progressText.textContent = 'All emails sent successfully!';
                    
                    // Reset button
                    sendButton.disabled = false;
                    sendButton.innerHTML = '<i class="fas fa-check me-2"></i>Emails Sent!';
                    sendButton.className = 'btn btn-success btn-lg';
                    
                    // Show success toast
                    showSuccessToast();
                    
                    // Reset after 5 seconds
                    setTimeout(() => {
                        resetBulkEmailUI();
                    }, 5000);
                }
            }, 200);
        }

        function showSuccessToast() {
            // Create toast notification
            const toastHTML = `
                <div class="toast-container position-fixed top-0 end-0 p-3">
                    <div id="successToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header bg-success text-white">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong class="me-auto">Bulk Email Success</strong>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                        </div>
                        <div class="toast-body">
                            ✅ Successfully sent 1,247 personalized AI-driven emails to all users!
                            <br><small class="text-muted">Each email was tailored based on user behavior and preferences.</small>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', toastHTML);
            
            try {
                const toast = new bootstrap.Toast(document.getElementById('successToast'));
                toast.show();
                
                // Remove toast element after it's hidden
                setTimeout(() => {
                    const toastContainer = document.querySelector('.toast-container');
                    if (toastContainer) {
                        toastContainer.remove();
                    }
                }, 6000);
            } catch (error) {
                console.log('Toast failed, showing alert instead');
                alert('✅ Successfully sent 1,247 personalized AI-driven emails to all users!');
            }
        }

        function resetBulkEmailUI() {
            const statusBadge = document.getElementById('statusBadge');
            const statusText = document.getElementById('statusText');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const sendButton = document.getElementById('sendBulkEmailBtn');
            
            // Reset to initial state
            statusBadge.className = 'badge bg-secondary me-2';
            statusBadge.textContent = 'Ready';
            statusText.textContent = 'Ready to send personalized emails to 1,247 users';
            
            progressContainer.style.display = 'none';
            progressBar.style.width = '0%';
            
            sendButton.disabled = false;
            sendButton.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Emails Now';
            sendButton.className = 'btn btn-primary btn-lg';
        }
    </script>
</body>
</html>
