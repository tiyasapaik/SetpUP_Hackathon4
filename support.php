<?php
require_once 'config/config.php';

$pageTitle = 'Support - SetpUP';
$pageDescription = 'Get help and support for your SetpUP experience';
$bodyClass = 'support-page';

// Include the head template
include 'includes/head.php';
?>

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
                    <a class="nav-link active" href="support.php">
                        <i class="fas fa-life-ring me-1"></i>Support
                    </a>
                </li>
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="index.php" class="btn btn-outline-light btn-sm me-2">
                        <i class="fas fa-arrow-left me-1"></i>Back to Home
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <!-- Hero Section -->
    <section class="text-center mb-5">
        <div class="p-5 bg-image" style="
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
        ">
            <div class="mask" style="background-color: rgba(0, 0, 0, 0.3); border-radius: 15px;">
                <div class="d-flex justify-content-center align-items-center h-100 text-white">
                    <div>
                        <h1 class="mb-3 display-4 fw-bold">
                            <i class="fas fa-life-ring me-3"></i>Support Center
                        </h1>
                        <h4 class="mb-3">We're here to help you succeed with SetpUP</h4>
                        <p class="lead">Find answers, get help, and connect with our support team</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Options -->
    <section class="mb-5">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-book fa-2x text-primary"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Documentation</h5>
                        <p class="card-text text-muted mb-4">
                            Comprehensive guides and tutorials to help you get the most out of SetpUP.
                        </p>
                        <a href="#documentation" class="btn btn-primary">
                            <i class="fas fa-book-open me-2"></i>View Docs
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-question-circle fa-2x text-success"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">FAQ</h5>
                        <p class="card-text text-muted mb-4">
                            Quick answers to the most commonly asked questions about SetpUP.
                        </p>
                        <a href="#faq" class="btn btn-success">
                            <i class="fas fa-search me-2"></i>Browse FAQ
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-envelope fa-2x text-info"></i>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Contact Support</h5>
                        <p class="card-text text-muted mb-4">
                            Get personalized help from our support team via email or live chat.
                        </p>
                        <a href="#contact" class="btn btn-info">
                            <i class="fas fa-paper-plane me-2"></i>Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="mb-5">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold mb-3">
                <i class="fas fa-question-circle text-primary me-2"></i>Frequently Asked Questions
            </h2>
            <p class="lead text-muted">Find quick answers to common questions about SetpUP</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq1">
                    <button class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse1">
                        <i class="fas fa-rocket me-2"></i>What is SetpUP?
                    </button>
                </h2>
                <div id="collapse1" class="accordion-collapse collapse show" data-mdb-parent="#faqAccordion">
                    <div class="accordion-body">
                        SetpUP is an AI-powered digital products marketplace that helps you discover, purchase, and manage premium digital content including templates, mobile apps, courses, plugins, and software tools. Our smart recommendation engine learns your preferences to suggest products you'll love.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq2">
                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse2">
                        <i class="fas fa-brain me-2"></i>How do AI recommendations work?
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                    <div class="accordion-body">
                        Our AI system tracks your browsing behavior, purchase history, and preferences to suggest relevant products. It uses collaborative filtering (what similar users bought) and content-based filtering (similar product categories) to provide personalized recommendations that improve over time.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq3">
                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse3">
                        <i class="fas fa-credit-card me-2"></i>What payment methods do you accept?
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                    <div class="accordion-body">
                        We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and various digital payment methods. All transactions are secured with enterprise-grade encryption and processed through trusted payment gateways.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq4">
                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse4">
                        <i class="fas fa-download me-2"></i>How do I download my purchases?
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                    <div class="accordion-body">
                        After completing your purchase, you'll receive an email with download links. You can also access all your purchases from your account dashboard. Downloads are available immediately and remain accessible in your account forever.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq5">
                    <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#collapse5">
                        <i class="fas fa-shield-alt me-2"></i>Is my data secure?
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" data-mdb-parent="#faqAccordion">
                    <div class="accordion-body">
                        Absolutely! We use enterprise-grade security measures including SSL encryption, secure payment processing, regular security audits, and compliance with data protection regulations. Your personal information and payment details are never stored in plain text.
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>

    <!-- Contact Form -->
    <section id="contact" class="mb-5">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold mb-3">
                <i class="fas fa-envelope text-primary me-2"></i>Contact Support
            </h2>
            <p class="lead text-muted">Need help? Send us a message and we'll get back to you within 24 hours</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h4 class="mb-0 fw-bold">
                            <i class="fas fa-headset me-2"></i>Get in Touch
                        </h4>
                        <p class="mb-0 mt-2 opacity-75">We're here to help you succeed</p>
                    </div>
                    <div class="card-body p-5">
                        <form id="supportForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-outline mb-4">
                                        <i class="fas fa-user trailing"></i>
                                        <input type="text" id="name" class="form-control" required />
                                        <label class="form-label" for="name">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-outline mb-4">
                                        <i class="fas fa-envelope trailing"></i>
                                        <input type="email" id="email" class="form-control" required />
                                        <label class="form-label" for="email">Email Address</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-outline mb-4">
                                <select class="form-select" id="category" required>
                                    <option value="">Choose a category...</option>
                                    <option value="general">General Question</option>
                                    <option value="technical">Technical Support</option>
                                    <option value="billing">Billing & Payments</option>
                                    <option value="account">Account Issues</option>
                                    <option value="feature">Feature Request</option>
                                </select>
                                <label class="form-label" for="category">Support Category</label>
                            </div>
                            
                            <div class="form-outline mb-4">
                                <i class="fas fa-tag trailing"></i>
                                <input type="text" id="subject" class="form-control" required />
                                <label class="form-label" for="subject">Subject</label>
                            </div>
                            
                            <div class="form-outline mb-4">
                                <textarea class="form-control" id="message" rows="6" required></textarea>
                                <label class="form-label" for="message">Your Message</label>
                                <div class="form-helper">Please provide as much detail as possible to help us assist you better.</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg py-3">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links -->
    <section class="mb-5">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title text-center mb-4">
                    <i class="fas fa-link me-2"></i>Quick Links
                </h5>
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="index.php" class="btn btn-outline-primary">
                            <i class="fas fa-home me-2"></i>Homepage
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="products.php" class="btn btn-outline-success">
                            <i class="fas fa-box me-2"></i>Browse Products
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="login.php" class="btn btn-outline-info">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="dashboard-demo.php" class="btn btn-outline-warning">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Demo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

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

<!-- Custom JavaScript -->
<script src="assets/js/utilities.js"></script>
<script src="assets/js/main.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to support cards
    const cards = document.querySelectorAll('.hover-shadow');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Initialize form
    const form = document.getElementById('supportForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            category: document.getElementById('category').value,
            subject: document.getElementById('subject').value,
            message: document.getElementById('message').value
        };
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
        submitBtn.disabled = true;
        
        // Simulate sending (in real app, this would send to server)
        setTimeout(() => {
            // Show success message
            showToast('Thank you for contacting us! We\'ll get back to you within 24 hours.', 'success');
            
            // Reset form and button
            form.reset();
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            console.log('Support form submitted:', formData);
        }, 1500);
    });
    
    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 350px;';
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
        }, 5000);
    }
    
    // Initialize tooltips and other components
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-mdb-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new mdb.Tooltip(tooltipTriggerEl);
    });
    
    console.log('✅ SetpUP Support Page Loaded');
});
</script>

<?php include 'includes/footer-scripts.php'; ?>
