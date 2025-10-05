<?php
require_once 'config/config.php';

$pageTitle = 'Library Examples - Smart Upsell SaaS';
$pageDescription = 'Examples of using CSS and JavaScript libraries in the Smart Upsell SaaS platform';
$bodyClass = 'library-examples-page';

// Include the head template
include 'includes/head.php';
?>

<!-- Example: Bootstrap Components -->
<div class="container mt-5">
    <h1 class="display-4 mb-4">CSS/JS Library Examples</h1>
    
    <!-- Bootstrap Alert -->
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <strong>Bootstrap 5 is working!</strong> This is a Bootstrap alert component.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    
    <!-- Bootstrap Cards -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Bootstrap Card</h5>
                    <p class="card-text">This is a Bootstrap card component with responsive grid.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Open Modal
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Font Awesome Icons</h5>
                    <p class="card-text">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-heart text-danger"></i>
                        <i class="fas fa-thumbs-up text-success"></i>
                        <i class="fas fa-shopping-cart text-primary"></i>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Custom + Bootstrap</h5>
                    <p class="card-text">Your custom CSS works alongside Bootstrap classes.</p>
                    <button class="btn btn-outline-secondary">Hybrid Button</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Form -->
    <div class="row mb-5">
        <div class="col-md-6">
            <h3>Bootstrap Form Components</h3>
            <form>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter email">
                </div>
                <div class="mb-3">
                    <label for="select" class="form-label">Category</label>
                    <select class="form-select" id="select">
                        <option>Choose category...</option>
                        <option>Software</option>
                        <option>Templates</option>
                        <option>Courses</option>
                    </select>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="newsletter">
                    <label class="form-check-label" for="newsletter">Subscribe to newsletter</label>
                </div>
                <button type="submit" class="btn btn-success">Submit</button>
            </form>
        </div>
        <div class="col-md-6">
            <h3>Progress & Badges</h3>
            <div class="mb-3">
                <label class="form-label">Upload Progress</label>
                <div class="progress">
                    <div class="progress-bar bg-success" style="width: 75%">75%</div>
                </div>
            </div>
            <div class="mb-3">
                <span class="badge bg-primary">Primary</span>
                <span class="badge bg-success">Success</span>
                <span class="badge bg-warning text-dark">Warning</span>
                <span class="badge bg-danger">Danger</span>
            </div>
            <div class="mb-3">
                <button class="btn btn-info" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample">
                    Toggle Collapse
                </button>
                <div class="collapse mt-2" id="collapseExample">
                    <div class="card card-body">
                        This is collapsible content using Bootstrap's collapse component.
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navigation Examples -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Navigation Components</h3>
            
            <!-- Bootstrap Tabs -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home">Home</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile">Profile</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact">Contact</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <div class="p-3">Home tab content with Bootstrap tabs component.</div>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel">
                    <div class="p-3">Profile tab content.</div>
                </div>
                <div class="tab-pane fade" id="contact" role="tabpanel">
                    <div class="p-3">Contact tab content.</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Custom CSS + Bootstrap Combination -->
    <div class="row mb-5">
        <div class="col-12">
            <h3>Custom CSS + Bootstrap Combination</h3>
            <div class="d-flex gap-3 flex-wrap">
                <button class="btn btn-primary">Pure Bootstrap</button>
                <button class="btn-custom">Custom Button</button>
                <button class="btn btn-outline-success btn-lg">Bootstrap Large</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bootstrap Modal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>This is a Bootstrap modal component. You can use it for:</p>
                <ul>
                    <li>Product details</li>
                    <li>User registration</li>
                    <li>Confirmation dialogs</li>
                    <li>Image galleries</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Additional CSS for custom components -->
<style>
.btn-custom {
    background: linear-gradient(45deg, #6366f1, #8b5cf6);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 0.5rem;
    transition: transform 0.2s;
}
.btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}
</style>

<?php
// Additional scripts for this page
$additionalScripts = '
<script>
document.addEventListener("DOMContentLoaded", function() {
    console.log("Bootstrap and custom JavaScript loaded!");
    
    // Example: Custom JavaScript with Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll("[data-bs-toggle=\"tooltip\"]"));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>';

// Include footer scripts
include 'includes/footer-scripts.php';
?>
