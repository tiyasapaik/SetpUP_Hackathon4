<?php
require_once 'config/config.php';

$pageTitle = 'Shopping Cart - SetpUP';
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
                        <a href="cart.php" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-shopping-cart me-1"></i>
                            <span class="badge bg-primary text-white cart-count">0</span>
                        </a>
                    </li>
                    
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

    <!-- Page Header -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-shopping-cart me-3 text-primary"></i>Shopping Cart
                </h1>
                <p class="lead text-muted">Review your items before checkout</p>
            </div>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-list me-2"></i>Cart Items
                            </h4>
                        </div>
                        <div class="card-body">
                            <!-- Demo Cart Items -->
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Demo Mode:</strong> This is a demo cart page. 
                                <a href="quick-setup.php" class="alert-link">Setup database</a> for full functionality.
                            </div>
                            
                            <!-- Sample Cart Item -->
                            <div class="cart-item border-bottom pb-3 mb-3">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="https://mdbootstrap.com/img/new/standard/city/041.webp" 
                                             class="img-fluid rounded" 
                                             alt="Product Image"
                                             style="height: 80px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">Premium Dashboard Template</h6>
                                        <small class="text-muted">Digital Template</small>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary" type="button">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="text" class="form-control text-center" value="1" readonly>
                                            <button class="btn btn-outline-secondary" type="button">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <strong class="text-primary">$149.99</strong>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Sample Cart Item 2 -->
                            <div class="cart-item border-bottom pb-3 mb-3">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="https://mdbootstrap.com/img/new/standard/city/049.webp" 
                                             class="img-fluid rounded" 
                                             alt="Product Image"
                                             style="height: 80px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">E-commerce Mobile App</h6>
                                        <small class="text-muted">Mobile Application</small>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary" type="button">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="text" class="form-control text-center" value="1" readonly>
                                            <button class="btn btn-outline-secondary" type="button">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <strong class="text-primary">$299.99</strong>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Continue Shopping -->
                            <div class="text-center mt-4">
                                <a href="products.php" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>Order Summary
                            </h4>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal:</span>
                                <strong>$449.98</strong>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>Tax (10%):</span>
                                <strong>$45.00</strong>
                            </div>
                            
                            <div class="mb-4">
                                <label for="coupon-code" class="form-label">Coupon Code</label>
                                <div class="input-group">
                                    <input type="text" id="coupon-code" class="form-control" placeholder="Enter code">
                                    <button type="button" class="btn btn-outline-primary">Apply</button>
                                </div>
                                <small class="text-muted">Try: SAVE10 for 10% off</small>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <h5>Total:</h5>
                                <h5 class="text-primary">$494.98</h5>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-lg">
                                    <i class="fas fa-lock me-2"></i>Proceed to Checkout
                                </button>
                                <button class="btn btn-outline-secondary">
                                    <i class="fas fa-heart me-2"></i>Save for Later
                                </button>
                            </div>
                            
                            <!-- Security Badge -->
                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-shield-alt text-success me-1"></i>
                                    Secure SSL Encryption
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recommended Products -->
                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-lightbulb me-2"></i>You might also like
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <img src="https://mdbootstrap.com/img/new/standard/city/043.webp" 
                                         class="img-fluid rounded mb-2" 
                                         alt="Recommended Product">
                                    <small class="d-block">Portfolio Template</small>
                                    <strong class="text-primary">$89.99</strong>
                                </div>
                                <div class="col-6 mb-3">
                                    <img src="https://mdbootstrap.com/img/new/standard/city/044.webp" 
                                         class="img-fluid rounded mb-2" 
                                         alt="Recommended Product">
                                    <small class="d-block">Landing Page Kit</small>
                                    <strong class="text-primary">$69.99</strong>
                                </div>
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
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h5><i class="fas fa-rocket me-2"></i>SetpUP</h5>
                    <p class="mb-0">Your Digital Products Marketplace</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6>Quick Links</h6>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="index.php" class="text-white-50">Home</a>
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
            // Cart functionality
            const quantityButtons = document.querySelectorAll('.input-group button');
            const removeButtons = document.querySelectorAll('.btn-outline-danger');
            const couponButton = document.querySelector('.btn-outline-primary');
            
            // Quantity change handlers
            quantityButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentNode.querySelector('input');
                    let quantity = parseInt(input.value);
                    
                    if (this.querySelector('.fa-plus')) {
                        quantity++;
                    } else if (this.querySelector('.fa-minus') && quantity > 1) {
                        quantity--;
                    }
                    
                    input.value = quantity;
                    updateCartTotal();
                });
            });
            
            // Remove item handlers
            removeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const cartItem = this.closest('.cart-item');
                    cartItem.style.opacity = '0.5';
                    
                    setTimeout(() => {
                        cartItem.remove();
                        updateCartTotal();
                        showToast('Item removed from cart', 'info');
                    }, 300);
                });
            });
            
            // Coupon code handler
            if (couponButton) {
                couponButton.addEventListener('click', function() {
                    const couponInput = document.getElementById('coupon-code');
                    const couponCode = couponInput.value.trim().toUpperCase();
                    
                    if (couponCode === 'SAVE10') {
                        showToast('Coupon applied! 10% discount added.', 'success');
                        // Update total with discount
                    } else if (couponCode) {
                        showToast('Invalid coupon code. Try SAVE10', 'error');
                    } else {
                        showToast('Please enter a coupon code', 'warning');
                    }
                });
            }
            
            // Checkout button
            const checkoutBtn = document.querySelector('.btn-primary.btn-lg');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', function() {
                    showToast('Redirecting to secure checkout...', 'info');
                    // In real app, redirect to checkout page
                });
            }
            
            // Update cart total function
            function updateCartTotal() {
                // This would calculate actual totals in a real app
                console.log('Cart total updated');
            }
            
            // Toast notification function
            function showToast(message, type = 'info') {
                const toast = document.createElement('div');
                toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
                toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                toast.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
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
            
            console.log('✅ SetpUP Cart Page Loaded Successfully');
        });
    </script>
</body>
</html>
