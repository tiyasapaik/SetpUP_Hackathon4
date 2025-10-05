<?php
require_once 'config/config.php';

$pageTitle = 'MDBootstrap Demo - Smart Upsell SaaS';
$pageDescription = 'Material Design Bootstrap components showcase';
$bodyClass = 'mdbootstrap-demo-page';

// Include the head template
include 'includes/head.php';
?>

<!-- MDBootstrap Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-rocket me-2"></i>Smart Upsell SaaS
        </a>
        <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Products</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-mdb-toggle="dropdown">
                        More
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">About</a></li>
                        <li><a class="dropdown-item" href="#">Contact</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Support</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <!-- Hero Section with Material Design -->
    <section class="text-center mb-5">
        <div class="p-5 bg-image" style="
            background-image: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 300px;
            border-radius: 15px;
        ">
            <div class="mask" style="background-color: rgba(0, 0, 0, 0.3); border-radius: 15px;">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-white">
                        <h1 class="mb-3">MDBootstrap Material Design</h1>
                        <h4 class="mb-3">Enhanced UI Components for Smart Upsell SaaS</h4>
                        <button class="btn btn-outline-light btn-lg" data-mdb-ripple-color="dark">
                            <i class="fas fa-download me-2"></i>Get Started
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Material Design Cards -->
    <section class="mb-5">
        <h2 class="mb-4">📱 Material Design Cards</h2>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card">
                    <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                        <img src="https://mdbootstrap.com/img/new/standard/nature/184.webp" class="img-fluid" alt="Product">
                        <a href="#!">
                            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                        </a>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Premium Template</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary h5 mb-0">$49.99</span>
                            <button class="btn btn-primary">
                                <i class="fas fa-cart-plus me-1"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-star me-2"></i>Featured Product
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">SaaS Dashboard</h5>
                        <p class="card-text">Complete admin dashboard with analytics, user management, and reporting features.</p>
                        <div class="progress mb-3" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                        </div>
                        <small class="text-muted">75% Complete</small>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-download me-1"></i>Download
                        </button>
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>Preview
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Dark Theme</h5>
                                <p class="card-text">Modern dark UI components with Material Design principles.</p>
                            </div>
                            <div class="text-end">
                                <i class="fas fa-moon fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-warning text-dark me-2">New</span>
                            <span class="badge bg-success">Popular</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Material Design Buttons -->
    <section class="mb-5">
        <h2 class="mb-4">🔘 Material Design Buttons</h2>
        <div class="row">
            <div class="col-md-6">
                <h5>Filled Buttons</h5>
                <button type="button" class="btn btn-primary me-2 mb-2">Primary</button>
                <button type="button" class="btn btn-secondary me-2 mb-2">Secondary</button>
                <button type="button" class="btn btn-success me-2 mb-2">Success</button>
                <button type="button" class="btn btn-danger me-2 mb-2">Danger</button>
                <button type="button" class="btn btn-warning me-2 mb-2">Warning</button>
                <button type="button" class="btn btn-info me-2 mb-2">Info</button>
                
                <h5 class="mt-4">Floating Action Buttons</h5>
                <button type="button" class="btn btn-primary btn-floating me-2">
                    <i class="fas fa-plus"></i>
                </button>
                <button type="button" class="btn btn-success btn-floating me-2">
                    <i class="fas fa-heart"></i>
                </button>
                <button type="button" class="btn btn-danger btn-floating me-2">
                    <i class="fas fa-times"></i>
                </button>
                <button type="button" class="btn btn-warning btn-floating me-2">
                    <i class="fas fa-star"></i>
                </button>
            </div>
            <div class="col-md-6">
                <h5>Outlined Buttons</h5>
                <button type="button" class="btn btn-outline-primary me-2 mb-2">Primary</button>
                <button type="button" class="btn btn-outline-secondary me-2 mb-2">Secondary</button>
                <button type="button" class="btn btn-outline-success me-2 mb-2">Success</button>
                <button type="button" class="btn btn-outline-danger me-2 mb-2">Danger</button>
                
                <h5 class="mt-4">Button Sizes</h5>
                <button type="button" class="btn btn-primary btn-sm me-2">Small</button>
                <button type="button" class="btn btn-primary me-2">Default</button>
                <button type="button" class="btn btn-primary btn-lg me-2">Large</button>
            </div>
        </div>
    </section>

    <!-- Material Design Forms -->
    <section class="mb-5">
        <h2 class="mb-4">📝 Material Design Forms</h2>
        <div class="row">
            <div class="col-md-6">
                <form>
                    <!-- Material Design Input -->
                    <div class="form-outline mb-4">
                        <input type="email" id="form1Example1" class="form-control" />
                        <label class="form-label" for="form1Example1">Email address</label>
                    </div>

                    <!-- Material Design Input with icon -->
                    <div class="form-outline mb-4">
                        <i class="fas fa-lock trailing"></i>
                        <input type="password" id="form1Example2" class="form-control" />
                        <label class="form-label" for="form1Example2">Password</label>
                    </div>

                    <!-- Material Design Select -->
                    <select class="select mb-4">
                        <option value="1">One</option>
                        <option value="2">Two</option>
                        <option value="3">Three</option>
                        <option value="4">Four</option>
                        <option value="5">Five</option>
                    </select>
                    <label class="form-label select-label">Choose option</label>

                    <!-- Material Design Checkbox -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" value="" id="form1Example3" />
                        <label class="form-check-label" for="form1Example3">
                            Remember me
                        </label>
                    </div>

                    <!-- Submit button -->
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign in
                    </button>
                </form>
            </div>
            <div class="col-md-6">
                <!-- Material Design Textarea -->
                <div class="form-outline mb-4">
                    <textarea class="form-control" id="textAreaExample" rows="4"></textarea>
                    <label class="form-label" for="textAreaExample">Message</label>
                </div>

                <!-- Material Design Switch -->
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" />
                    <label class="form-check-label" for="flexSwitchCheckDefault">Default switch</label>
                </div>

                <!-- Material Design Radio -->
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" />
                    <label class="form-check-label" for="flexRadioDefault1">
                        Default radio
                    </label>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked />
                    <label class="form-check-label" for="flexRadioDefault2">
                        Default checked radio
                    </label>
                </div>

                <!-- Material Design Range -->
                <label class="form-label" for="customRange1">Price Range</label>
                <div class="range mb-4">
                    <input type="range" class="form-range" id="customRange1" />
                </div>
            </div>
        </div>
    </section>

    <!-- Material Design Alerts -->
    <section class="mb-5">
        <h2 class="mb-4">⚠️ Material Design Alerts</h2>
        <div class="alert alert-primary" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            A simple primary alert with an icon—check it out!
        </div>
        <div class="alert alert-success" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            A simple success alert with an icon—check it out!
        </div>
        <div class="alert alert-warning" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            A simple warning alert with an icon—check it out!
        </div>
        <div class="alert alert-danger" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            A simple danger alert with an icon—check it out!
        </div>
    </section>

    <!-- Material Design Modal -->
    <section class="mb-5">
        <h2 class="mb-4">🪟 Material Design Modal</h2>
        <button type="button" class="btn btn-primary" data-mdb-toggle="modal" data-mdb-target="#exampleModal">
            <i class="fas fa-external-link-alt me-2"></i>Launch Modal
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">
                            <i class="fas fa-rocket me-2"></i>Material Design Modal
                        </h5>
                        <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>This is a Material Design modal with enhanced styling and animations.</p>
                        <div class="form-outline">
                            <input type="text" id="modalInput" class="form-control" />
                            <label class="form-label" for="modalInput">Enter something</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Material Design Tabs -->
    <section class="mb-5">
        <h2 class="mb-4">📑 Material Design Tabs</h2>
        <ul class="nav nav-tabs mb-3" id="ex1" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="ex1-tab-1" data-mdb-toggle="tab" href="#ex1-tabs-1" role="tab">
                    <i class="fas fa-home me-2"></i>Home
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="ex1-tab-2" data-mdb-toggle="tab" href="#ex1-tabs-2" role="tab">
                    <i class="fas fa-user me-2"></i>Profile
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="ex1-tab-3" data-mdb-toggle="tab" href="#ex1-tabs-3" role="tab">
                    <i class="fas fa-cog me-2"></i>Settings
                </a>
            </li>
        </ul>
        <div class="tab-content" id="ex1-content">
            <div class="tab-pane fade show active" id="ex1-tabs-1" role="tabpanel">
                <p>Home tab content with Material Design styling. This demonstrates the smooth transitions and clean design.</p>
            </div>
            <div class="tab-pane fade" id="ex1-tabs-2" role="tabpanel">
                <p>Profile tab content. Material Design tabs provide excellent user experience with smooth animations.</p>
            </div>
            <div class="tab-pane fade" id="ex1-tabs-3" role="tabpanel">
                <p>Settings tab content. The Material Design system ensures consistency across all components.</p>
            </div>
        </div>
    </section>

    <!-- Material Design Badges and Pills -->
    <section class="mb-5">
        <h2 class="mb-4">🏷️ Material Design Badges</h2>
        <h5>Example heading <span class="badge bg-primary">New</span></h5>
        <h5>Example heading <span class="badge bg-success">Featured</span></h5>
        <h5>Example heading <span class="badge bg-warning text-dark">Hot</span></h5>
        
        <div class="mt-4">
            <span class="badge rounded-pill bg-primary me-2">Primary</span>
            <span class="badge rounded-pill bg-secondary me-2">Secondary</span>
            <span class="badge rounded-pill bg-success me-2">Success</span>
            <span class="badge rounded-pill bg-danger me-2">Danger</span>
            <span class="badge rounded-pill bg-warning text-dark me-2">Warning</span>
            <span class="badge rounded-pill bg-info text-dark me-2">Info</span>
        </div>
    </section>

    <!-- Material Design Progress -->
    <section class="mb-5">
        <h2 class="mb-4">📊 Material Design Progress</h2>
        <div class="progress mb-3" style="height: 20px;">
            <div class="progress-bar bg-success" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
        </div>
        <div class="progress mb-3" style="height: 20px;">
            <div class="progress-bar bg-info" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">50%</div>
        </div>
        <div class="progress mb-3" style="height: 20px;">
            <div class="progress-bar bg-warning" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">75%</div>
        </div>
        <div class="progress mb-3" style="height: 20px;">
            <div class="progress-bar bg-danger" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">100%</div>
        </div>
    </section>
</div>

<!-- Material Design Footer -->
<footer class="bg-dark text-center text-white mt-5">
    <div class="container p-4">
        <section class="mb-4">
            <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button">
                <i class="fab fa-twitter"></i>
            </a>
            <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button">
                <i class="fab fa-google"></i>
            </a>
            <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button">
                <i class="fab fa-instagram"></i>
            </a>
        </section>
        
        <section class="">
            <p>
                Experience the power of Material Design with MDBootstrap in your Smart Upsell SaaS platform.
                Enhanced components, smooth animations, and modern UI elements.
            </p>
        </section>
    </div>
    
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
        © 2024 Smart Upsell SaaS - Powered by MDBootstrap
    </div>
</footer>

<?php include 'includes/footer-scripts.php'; ?>
