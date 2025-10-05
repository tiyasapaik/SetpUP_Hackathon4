<?php
require_once 'config/config.php';

$pageTitle = 'Interactive Components Demo - Smart Upsell SaaS';
$pageDescription = 'Showcase of advanced CSS animations and JavaScript components';
$bodyClass = 'interactive-demo-page';

// Include the head template
include 'includes/head.php';
?>

<div class="container mt-5">
    <h1 class="display-4 mb-4 gradient-animate text-center">🎨 Interactive Components Demo</h1>
    
    <!-- Notification Demo -->
    <section class="mb-5">
        <h2 class="mb-3">📢 Notification System</h2>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-success" onclick="smartUpsellApp.showNotification('Success! Operation completed.', 'success')">
                Success Notification
            </button>
            <button class="btn btn-danger" onclick="smartUpsellApp.showNotification('Error! Something went wrong.', 'error')">
                Error Notification
            </button>
            <button class="btn btn-warning" onclick="smartUpsellApp.showNotification('Warning! Please check your input.', 'warning')">
                Warning Notification
            </button>
            <button class="btn btn-info" onclick="smartUpsellApp.showNotification('Info: Here is some information.', 'info')">
                Info Notification
            </button>
        </div>
    </section>

    <!-- Loading Demo -->
    <section class="mb-5">
        <h2 class="mb-3">⏳ Loading Manager</h2>
        <button class="btn btn-primary" onclick="showLoadingDemo()">
            Show Loading Screen
        </button>
        <div class="mt-3">
            <div id="progress-demo" class="mb-2"></div>
            <button class="btn btn-secondary" onclick="startProgressDemo()">
                Start Progress Demo
            </button>
        </div>
    </section>

    <!-- Modal Demo -->
    <section class="mb-5">
        <h2 class="mb-3">🪟 Modal System</h2>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-primary" onclick="showSimpleModal()">
                Simple Modal
            </button>
            <button class="btn btn-success" onclick="showProductModal()">
                Product Details Modal
            </button>
            <button class="btn btn-warning" onclick="showConfirmModal()">
                Confirmation Modal
            </button>
        </div>
    </section>

    <!-- Animation Demo -->
    <section class="mb-5">
        <h2 class="mb-3">✨ CSS Animations</h2>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card hover-lift">
                    <div class="card-body text-center">
                        <h5>Hover Lift</h5>
                        <p>Hover over this card</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card hover-glow">
                    <div class="card-body text-center">
                        <h5>Hover Glow</h5>
                        <p>Hover for glow effect</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card hover-scale">
                    <div class="card-body text-center">
                        <h5>Hover Scale</h5>
                        <p>Hover to scale up</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card pulse">
                    <div class="card-body text-center">
                        <h5>Pulse Animation</h5>
                        <p>Continuous pulse</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <h4>Animation Triggers</h4>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-primary" onclick="triggerAnimation('bounce')">
                    Bounce Animation
                </button>
                <button class="btn btn-success" onclick="triggerAnimation('shake')">
                    Shake Animation
                </button>
                <button class="btn btn-warning" onclick="triggerAnimation('pulse')">
                    Pulse Animation
                </button>
                <button class="btn btn-info" onclick="triggerAnimation('float')">
                    Float Animation
                </button>
            </div>
            <div id="animation-target" class="card mt-3 mx-auto" style="max-width: 300px;">
                <div class="card-body text-center">
                    <h5>Animation Target</h5>
                    <p>Click buttons above to animate this card</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tooltip Demo -->
    <section class="mb-5">
        <h2 class="mb-3">💬 Tooltip System</h2>
        <p>Hover over the elements below to see tooltips:</p>
        <div class="d-flex gap-3 flex-wrap">
            <button class="btn btn-primary" data-tooltip="This is a primary button tooltip">
                Hover for Tooltip
            </button>
            <span class="badge bg-success" data-tooltip="Success badge with helpful information">
                Success Badge
            </span>
            <i class="fas fa-info-circle text-info fs-4" data-tooltip="Information icon with detailed explanation"></i>
            <img src="https://via.placeholder.com/50" alt="Demo" class="rounded" data-tooltip="This is a placeholder image">
        </div>
    </section>

    <!-- Card Flip Demo -->
    <section class="mb-5">
        <h2 class="mb-3">🔄 Card Flip Effect</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="flip-card" style="height: 200px;">
                    <div class="flip-card-inner">
                        <div class="flip-card-front bg-primary text-white d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="fas fa-rocket fs-1"></i>
                                <h5 class="mt-2">Front Side</h5>
                            </div>
                        </div>
                        <div class="flip-card-back bg-success text-white d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="fas fa-check-circle fs-1"></i>
                                <h5 class="mt-2">Back Side</h5>
                                <p>Hidden content revealed!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="flip-card" style="height: 200px;">
                    <div class="flip-card-inner">
                        <div class="flip-card-front bg-warning text-dark d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="fas fa-star fs-1"></i>
                                <h5 class="mt-2">Product</h5>
                            </div>
                        </div>
                        <div class="flip-card-back bg-info text-white d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <h5>$29.99</h5>
                                <p>Premium Features</p>
                                <button class="btn btn-light btn-sm">Buy Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="flip-card" style="height: 200px;">
                    <div class="flip-card-inner">
                        <div class="flip-card-front bg-secondary text-white d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="fas fa-user fs-1"></i>
                                <h5 class="mt-2">Profile</h5>
                            </div>
                        </div>
                        <div class="flip-card-back bg-dark text-white d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <h6>John Doe</h6>
                                <p class="small">Premium Member</p>
                                <span class="badge bg-gold">⭐ VIP</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gradient Animation Demo -->
    <section class="mb-5">
        <h2 class="mb-3">🌈 Gradient Animations</h2>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card gradient-animate text-white" style="height: 150px;">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <h5>Animated Gradient</h5>
                            <p>Smooth color transitions</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <button class="btn btn-lg w-100 gradient-animate text-white border-0" style="height: 150px;">
                    <div>
                        <i class="fas fa-download fs-1 d-block mb-2"></i>
                        <span>Download Now</span>
                    </div>
                </button>
            </div>
        </div>
    </section>

    <!-- Typing Animation Demo -->
    <section class="mb-5">
        <h2 class="mb-3">⌨️ Typing Animation</h2>
        <div class="bg-dark text-success p-4 rounded" style="font-family: 'Courier New', monospace;">
            <div class="typing" id="typing-demo">Welcome to Smart Upsell SaaS Platform!</div>
        </div>
        <button class="btn btn-success mt-2" onclick="restartTyping()">
            Restart Typing Animation
        </button>
    </section>

    <!-- Particle Background Demo -->
    <section class="mb-5">
        <h2 class="mb-3">✨ Particle Effects</h2>
        <div class="position-relative bg-dark text-white p-5 rounded overflow-hidden" id="particle-container" style="height: 200px;">
            <div class="position-relative z-index-1 text-center">
                <h4>Particle Background</h4>
                <p>Floating particles create an immersive experience</p>
                <button class="btn btn-light" onclick="toggleParticles()">Toggle Particles</button>
            </div>
        </div>
    </section>

    <!-- Glitch Effect Demo -->
    <section class="mb-5">
        <h2 class="mb-3">⚡ Glitch Effect</h2>
        <div class="text-center p-4 bg-dark rounded">
            <h1 class="glitch text-white" data-text="SMART UPSELL">SMART UPSELL</h1>
            <p class="text-light">Cyberpunk-style glitch text effect</p>
        </div>
    </section>

    <!-- Interactive Buttons -->
    <section class="mb-5">
        <h2 class="mb-3">🔘 Interactive Buttons</h2>
        <div class="d-flex gap-3 flex-wrap">
            <button class="btn btn-primary btn-ripple">Ripple Effect</button>
            <button class="btn btn-success hover-scale">Scale on Hover</button>
            <button class="btn btn-warning hover-glow">Glow Effect</button>
            <button class="btn btn-danger hover-lift">Lift on Hover</button>
        </div>
    </section>
</div>

<!-- Custom JavaScript for Demo -->
<script>
// ===== NOTIFICATION SYSTEM =====
class NotificationSystem {
    static show(message, type = 'success', duration = 3000) {
        // Remove existing notifications
        const existing = document.querySelectorAll('.notification');
        existing.forEach(n => n.remove());
        
        const notification = document.createElement('div');
        notification.className = `notification ${type} scale-in`;
        notification.innerHTML = `
            <i class="fas fa-${this.getIcon(type)}"></i>
            <span>${message}</span>
            <button class="notification-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove
        setTimeout(() => {
            if (notification.parentElement) {
                notification.classList.add('scale-out');
                setTimeout(() => notification.remove(), 300);
            }
        }, duration);
        
        return notification;
    }

    static getIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
}

// ===== LOADING MANAGER =====
class LoadingManager {
    static show(target = document.body, message = 'Loading...') {
        const loader = document.createElement('div');
        loader.className = 'loading-overlay fade-in';
        loader.innerHTML = `
            <div class="loading-content">
                <div class="spinner"></div>
                <p>${message}</p>
            </div>
        `;
        
        target.appendChild(loader);
        return loader;
    }

    static hide(loader) {
        if (loader && loader.parentElement) {
            loader.classList.add('fade-out');
            setTimeout(() => loader.remove(), 300);
        }
    }
}

// ===== MODAL CONTROLLER =====
class ModalController {
    static show(content, options = {}) {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay fade-in';
        modal.innerHTML = `
            <div class="modal-dialog scale-in">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${options.title || 'Modal'}</h5>
                        <button class="modal-close" onclick="ModalController.hide(this.closest('.modal-overlay'))">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        ${content}
                    </div>
                    ${options.footer ? `<div class="modal-footer">${options.footer}</div>` : ''}
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        
        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                this.hide(modal);
            }
        });

        return modal;
    }

    static hide(modal) {
        if (modal && modal.parentElement) {
            modal.classList.add('fade-out');
            setTimeout(() => modal.remove(), 300);
        }
    }
}

// ===== TOOLTIP SYSTEM =====
class TooltipSystem {
    static init() {
        document.addEventListener('mouseover', (e) => {
            if (e.target.hasAttribute('data-tooltip')) {
                this.show(e.target, e.target.getAttribute('data-tooltip'));
            }
        });

        document.addEventListener('mouseout', (e) => {
            if (e.target.hasAttribute('data-tooltip')) {
                this.hide();
            }
        });
    }

    static show(element, text) {
        // Remove existing tooltip
        this.hide();
        
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip fade-in';
        tooltip.textContent = text;
        
        document.body.appendChild(tooltip);
        
        const rect = element.getBoundingClientRect();
        tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
        tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
    }

    static hide() {
        const tooltip = document.querySelector('.tooltip');
        if (tooltip) {
            tooltip.classList.add('fade-out');
            setTimeout(() => tooltip.remove(), 300);
        }
    }
}

// ===== PROGRESS BAR =====
class ProgressBar {
    constructor(container, options = {}) {
        this.container = container;
        this.options = {
            animated: true,
            showPercentage: true,
            color: 'linear-gradient(90deg, #6366f1, #8b5cf6)',
            ...options
        };
        this.create();
    }

    create() {
        this.container.innerHTML = `
            <div class="progress-bar">
                <div class="progress-fill" style="width: 0%; background: ${this.options.color};">
                    ${this.options.showPercentage ? '<span class="progress-text">0%</span>' : ''}
                </div>
            </div>
        `;
        this.progressFill = this.container.querySelector('.progress-fill');
        this.progressText = this.container.querySelector('.progress-text');
    }

    setProgress(percentage) {
        percentage = Math.max(0, Math.min(100, percentage));
        
        if (this.options.animated) {
            this.progressFill.style.transition = 'width 0.3s ease';
        }
        
        this.progressFill.style.width = percentage + '%';
        
        if (this.progressText) {
            this.progressText.textContent = Math.round(percentage) + '%';
        }
    }
}

// Initialize smartUpsellApp with all systems
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltip system
    TooltipSystem.init();
    
    // Create smartUpsellApp object
    window.smartUpsellApp = {
        showNotification: (message, type) => NotificationSystem.show(message, type),
        showLoading: (message) => LoadingManager.show(document.body, message),
        hideLoading: (loader) => LoadingManager.hide(loader),
        showModal: (content, options) => ModalController.show(content, options),
        animate: (element, animation) => AnimationController.addAnimation(element, animation)
    };
    
    console.log('✅ All systems initialized successfully!');
});

// Loading Demo
function showLoadingDemo() {
    const loader = smartUpsellApp.showLoading('Processing your request...');
    setTimeout(() => {
        smartUpsellApp.hideLoading(loader);
        smartUpsellApp.showNotification('Loading completed!', 'success');
    }, 3000);
}

// Progress Demo
function startProgressDemo() {
    const container = document.getElementById('progress-demo');
    const progressBar = new ProgressBar(container, {
        animated: true,
        showPercentage: true,
        color: 'linear-gradient(90deg, #6366f1, #8b5cf6)'
    });
    
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress >= 100) {
            progress = 100;
            clearInterval(interval);
            smartUpsellApp.showNotification('Progress completed!', 'success');
        }
        progressBar.setProgress(progress);
    }, 200);
}

// Modal Demos
function showSimpleModal() {
    smartUpsellApp.showModal(
        '<p>This is a simple modal with basic content.</p><p>You can put any HTML content here!</p>',
        { title: 'Simple Modal' }
    );
}

function showProductModal() {
    const content = `
        <div class="text-center">
            <img src="https://via.placeholder.com/200x150" alt="Product" class="img-fluid rounded mb-3">
            <h5>Premium SaaS Template</h5>
            <p class="text-muted">A complete solution for your business needs</p>
            <div class="d-flex justify-content-between align-items-center">
                <span class="h4 text-primary">$49.99</span>
                <div>
                    <button class="btn btn-outline-secondary btn-sm me-2">Add to Cart</button>
                    <button class="btn btn-primary btn-sm">Buy Now</button>
                </div>
            </div>
        </div>
    `;
    
    smartUpsellApp.showModal(content, { 
        title: 'Product Details',
        footer: '<button class="btn btn-secondary" onclick="ModalController.hide(this.closest(\'.modal-overlay\'))">Close</button>'
    });
}

function showConfirmModal() {
    const content = `
        <div class="text-center">
            <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
            <h5>Are you sure?</h5>
            <p>This action cannot be undone. Do you want to continue?</p>
        </div>
    `;
    
    const footer = `
        <button class="btn btn-secondary" onclick="ModalController.hide(this.closest('.modal-overlay'))">Cancel</button>
        <button class="btn btn-danger" onclick="confirmAction()">Yes, Delete</button>
    `;
    
    smartUpsellApp.showModal(content, { 
        title: 'Confirm Action',
        footer: footer
    });
}

function confirmAction() {
    ModalController.hide(document.querySelector('.modal-overlay'));
    smartUpsellApp.showNotification('Action confirmed!', 'success');
}

// Animation Triggers
function triggerAnimation(animationType) {
    const target = document.getElementById('animation-target');
    smartUpsellApp.animate(target, animationType);
}

// Typing Animation
function restartTyping() {
    const element = document.getElementById('typing-demo');
    element.classList.remove('typing');
    setTimeout(() => {
        element.classList.add('typing');
    }, 100);
}

// Particle Toggle
let particlesActive = false;
function toggleParticles() {
    const container = document.getElementById('particle-container');
    const existingParticles = container.querySelector('.particles');
    
    if (existingParticles) {
        existingParticles.remove();
        particlesActive = false;
    } else {
        ParticleSystem.create(container, 30);
        particlesActive = true;
    }
}

// Initialize particles on load
document.addEventListener('DOMContentLoaded', () => {
    // Initialize tooltips
    TooltipSystem.init();
    
    // Initialize particles
    setTimeout(() => {
        toggleParticles();
    }, 1000);
    
    // Add ripple effect to buttons
    document.querySelectorAll('.btn-ripple').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple-effect');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});
</script>

<!-- Additional Styles -->
<style>
.z-index-1 { z-index: 1; }
.bg-gold { background-color: #ffd700; }

/* Custom progress text styling */
.progress-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 0.75rem;
    font-weight: bold;
    color: white;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Notification close button */
.notification-close {
    background: none;
    border: none;
    color: inherit;
    opacity: 0.7;
    margin-left: 1rem;
    cursor: pointer;
}

.notification-close:hover {
    opacity: 1;
}
/* Ripple effect for buttons */
.btn-ripple {
    position: relative;
    overflow: hidden;
}

.ripple-effect {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: ripple-animation 0.6s linear;
    pointer-events: none;
}

@keyframes ripple-animation {
    to {
        transform: scale(4);
        opacity: 0;
    }
}

/* Fix for missing Bootstrap classes */
.d-flex { display: flex !important; }
.align-items-center { align-items: center !important; }
.justify-content-center { justify-content: center !important; }
.justify-content-between { justify-content: space-between !important; }
.text-center { text-align: center !important; }
.mt-2 { margin-top: 0.5rem !important; }
.mt-3 { margin-top: 1rem !important; }
.mt-4 { margin-top: 1.5rem !important; }
.mb-2 { margin-bottom: 0.5rem !important; }
.mb-3 { margin-bottom: 1rem !important; }
.d-block { display: block !important; }
.fs-1 { font-size: 2.5rem !important; }
.fs-4 { font-size: 1.5rem !important; }

/* Notification System Styles */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    z-index: 10000;
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 300px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    animation: slideInRight 0.3s ease-out;
}

.notification.success { background: #10b981; }
.notification.error { background: #ef4444; }
.notification.warning { background: #f59e0b; }
.notification.info { background: #06b6d4; }

.notification i {
    font-size: 1.2rem;
}

.notification-close {
    background: none;
    border: none;
    color: inherit;
    opacity: 0.7;
    margin-left: auto;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: opacity 0.2s;
}

.notification-close:hover {
    opacity: 1;
    background: rgba(255, 255, 255, 0.1);
}

@keyframes slideInRight {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

/* Loading Manager Styles */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.loading-content {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.loading-content p {
    margin-top: 1rem;
    color: #374151;
    font-weight: 500;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #e5e7eb;
    border-top: 4px solid #6366f1;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Modal System Styles */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-dialog {
    background: white;
    border-radius: 12px;
    box-shadow: 0 20px 25px rgba(0, 0, 0, 0.2);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
}

.modal-title {
    margin: 0;
    color: #111827;
    font-size: 1.25rem;
    font-weight: 600;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    color: #6b7280;
    padding: 0.5rem;
    border-radius: 6px;
    transition: background-color 0.2s;
}

.modal-close:hover {
    background: #f3f4f6;
    color: #374151;
}

.modal-body {
    padding: 1.5rem;
    color: #374151;
}

.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
    background: #f9fafb;
}

/* Tooltip System Styles */
.tooltip {
    position: absolute;
    background: #111827;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.875rem;
    z-index: 10001;
    pointer-events: none;
    white-space: nowrap;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.tooltip::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -5px;
    border-width: 5px;
    border-style: solid;
    border-color: #111827 transparent transparent transparent;
}

/* Enhanced card flip effect */
.flip-card {
    background-color: transparent;
    perspective: 1000px;
    cursor: pointer;
}

.flip-card-inner {
    position: relative;
    width: 100%;
    height: 100%;
    text-align: center;
    transition: transform 0.8s;
    transform-style: preserve-3d;
}

.flip-card:hover .flip-card-inner {
    transform: rotateY(180deg);
}

.flip-card-front, .flip-card-back {
    position: absolute;
    width: 100%;
    height: 100%;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
}

.flip-card-back {
    transform: rotateY(180deg);
}

/* Particle system styles */
.particles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    overflow: hidden;
}

.particle {
    position: absolute;
    width: 3px;
    height: 3px;
    background: rgba(99, 102, 241, 0.6);
    border-radius: 50%;
    animation: float-particle 15s infinite linear;
}

@keyframes float-particle {
    0% {
        transform: translateY(100vh) translateX(0) rotate(0deg);
        opacity: 0;
    }
    10% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        transform: translateY(-100px) translateX(100px) rotate(360deg);
        opacity: 0;
    }
}

/* Enhanced glitch effect */
.glitch {
    position: relative;
    color: var(--text-inverse);
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.glitch::before,
.glitch::after {
    content: attr(data-text);
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.glitch::before {
    animation: glitch-anim-1 0.3s infinite linear alternate-reverse;
    color: #ff0040;
    z-index: -1;
}

.glitch::after {
    animation: glitch-anim-2 0.3s infinite linear alternate-reverse;
    color: #00ffff;
    z-index: -2;
}

/* Enhanced typing animation */
.typing {
    overflow: hidden;
    border-right: 3px solid #00ff00;
    white-space: nowrap;
    margin: 0 auto;
    letter-spacing: 0.1em;
    animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
    font-family: 'Courier New', monospace;
    font-size: 1.2rem;
}

@keyframes typing {
    from { width: 0; }
    to { width: 100%; }
}

@keyframes blink-caret {
    from, to { border-color: transparent; }
    50% { border-color: #00ff00; }
}

/* Progress Bar Styles */
.progress-bar {
    width: 100%;
    height: 20px;
    background: #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    position: relative;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #6366f1, #8b5cf6);
    border-radius: 10px;
    transition: width 0.3s ease;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.progress-text {
    color: white;
    font-size: 0.75rem;
    font-weight: bold;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Animation classes */
.fade-in {
    animation: fadeIn 0.3s ease-in;
}

.fade-out {
    animation: fadeOut 0.3s ease-out;
}

.scale-in {
    animation: scaleIn 0.3s ease-out;
}

.scale-out {
    animation: scaleOut 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

@keyframes scaleIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

@keyframes scaleOut {
    from { transform: scale(1); opacity: 1; }
    to { transform: scale(0.8); opacity: 0; }
}
</style>

<?php include 'includes/footer-scripts.php'; ?>

<!-- Additional JavaScript for enhanced functionality -->
<script>
// Enhanced ParticleSystem with better performance
class ParticleSystem {
    static create(container, count = 30) {
        const particles = document.createElement('div');
        particles.className = 'particles';
        
        for (let i = 0; i < count; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 15 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            
            // Random size variation
            const size = Math.random() * 3 + 1;
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            
            particles.appendChild(particle);
        }
        
        container.appendChild(particles);
        return particles;
    }
}

// Enhanced animation controller
class AnimationController {
    static addAnimation(element, animationClass, duration = 1000) {
        // Remove any existing animation classes
        element.classList.remove('bounce', 'shake', 'pulse', 'float', 'fade-in', 'scale-in');
        
        // Add the new animation class
        element.classList.add(animationClass);
        
        // Remove the class after animation completes
        setTimeout(() => {
            element.classList.remove(animationClass);
        }, duration);
    }
    
    static fadeIn(element, duration = 300) {
        element.style.opacity = '0';
        element.style.display = 'block';
        
        let opacity = 0;
        const increment = 1 / (duration / 16); // 60fps
        
        const timer = setInterval(() => {
            opacity += increment;
            if (opacity >= 1) {
                opacity = 1;
                clearInterval(timer);
            }
            element.style.opacity = opacity;
        }, 16);
    }
}

// Make sure all classes are available globally
if (typeof window.AnimationController === 'undefined') {
    window.AnimationController = AnimationController;
}
if (typeof window.ParticleSystem === 'undefined') {
    window.ParticleSystem = ParticleSystem;
}
</script>
