<?php
require_once 'config/config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('/login.php?redirect=' . urlencode('/checkout.php'));
}

$user = getCurrentUser();
$pageTitle = 'Checkout - Smart Upsell SaaS';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">
                    <i class="fas fa-rocket"></i>
                    Smart Upsell
                </a>
                <div class="checkout-steps" style="display: flex; align-items: center; gap: var(--spacing-lg);">
                    <div class="step active">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Cart</span>
                    </div>
                    <div class="step-arrow">→</div>
                    <div class="step active">
                        <i class="fas fa-credit-card"></i>
                        <span>Payment</span>
                    </div>
                    <div class="step-arrow">→</div>
                    <div class="step">
                        <i class="fas fa-check"></i>
                        <span>Complete</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main style="padding: var(--spacing-xl) 0;">
        <div class="container">
            <div class="row">
                <div class="col-8">
                    <div class="checkout-form card">
                        <div class="card-header">
                            <h2>Payment Information</h2>
                        </div>
                        <div class="card-body">
                            <form id="checkout-form">
                                <div class="form-group">
                                    <label class="form-label">Card Information</label>
                                    <div id="card-element" class="form-control" style="padding: var(--spacing-md);"></div>
                                    <div id="card-errors" role="alert" style="color: var(--error-color); margin-top: var(--spacing-sm);"></div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="billing-name" class="form-label">Full Name</label>
                                            <input type="text" id="billing-name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="billing-email" class="form-label">Email</label>
                                            <input type="email" id="billing-email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" id="submit-payment" class="btn btn-primary btn-lg btn-full">
                                    <i class="fas fa-lock"></i>
                                    Complete Purchase
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-4">
                    <div class="order-summary card">
                        <div class="card-header">
                            <h3>Order Summary</h3>
                        </div>
                        <div class="card-body">
                            <div class="cart-items-summary"></div>
                            <hr>
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span class="cart-subtotal">$0.00</span>
                            </div>
                            <div class="summary-row">
                                <span>Tax:</span>
                                <span class="cart-tax">$0.00</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span class="cart-total">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="/assets/js/main.js"></script>
    <script>
        class CheckoutManager extends SmartUpsellApp {
            constructor() {
                super();
                this.stripe = Stripe('<?php echo STRIPE_PUBLISHABLE_KEY; ?>');
                this.elements = this.stripe.elements();
                this.cardElement = null;
                this.initializeCheckout();
            }
            
            initializeCheckout() {
                this.setupStripe();
                this.displayOrderSummary();
                this.setupFormSubmission();
            }
            
            setupStripe() {
                this.cardElement = this.elements.create('card', {
                    style: {
                        base: {
                            fontSize: '16px',
                            color: '#424770',
                            '::placeholder': {
                                color: '#aab7c4',
                            },
                        },
                    },
                });
                
                this.cardElement.mount('#card-element');
                
                this.cardElement.on('change', (event) => {
                    const displayError = document.getElementById('card-errors');
                    if (event.error) {
                        displayError.textContent = event.error.message;
                    } else {
                        displayError.textContent = '';
                    }
                });
            }
            
            displayOrderSummary() {
                const summaryContainer = document.querySelector('.cart-items-summary');
                const subtotal = this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const tax = subtotal * 0.10;
                const total = subtotal + tax;
                
                const html = this.cart.map(item => `
                    <div class="summary-item" style="display: flex; justify-content: space-between; margin-bottom: var(--spacing-sm);">
                        <span>${item.title} × ${item.quantity}</span>
                        <span>${this.formatPrice(item.price * item.quantity)}</span>
                    </div>
                `).join('');
                
                summaryContainer.innerHTML = html;
                document.querySelector('.cart-subtotal').textContent = this.formatPrice(subtotal);
                document.querySelector('.cart-tax').textContent = this.formatPrice(tax);
                document.querySelector('.cart-total').textContent = this.formatPrice(total);
            }
            
            setupFormSubmission() {
                const form = document.getElementById('checkout-form');
                form.addEventListener('submit', (event) => {
                    event.preventDefault();
                    this.handlePayment();
                });
            }
            
            async handlePayment() {
                const submitButton = document.getElementById('submit-payment');
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="loading"></span> Processing...';
                
                const {token, error} = await this.stripe.createToken(this.cardElement);
                
                if (error) {
                    document.getElementById('card-errors').textContent = error.message;
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="fas fa-lock"></i> Complete Purchase';
                } else {
                    this.submitPayment(token);
                }
            }
            
            async submitPayment(token) {
                const orderData = {
                    token: token.id,
                    items: this.cart,
                    billing: {
                        name: document.getElementById('billing-name').value,
                        email: document.getElementById('billing-email').value
                    }
                };
                
                try {
                    const response = await fetch('/api/process-payment.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(orderData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Clear cart
                        this.cart = [];
                        this.saveCart();
                        
                        // Redirect to success page
                        window.location.href = '/order-success.php?order=' + result.order_id;
                    } else {
                        throw new Error(result.message || 'Payment failed');
                    }
                } catch (error) {
                    document.getElementById('card-errors').textContent = error.message;
                    const submitButton = document.getElementById('submit-payment');
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="fas fa-lock"></i> Complete Purchase';
                }
            }
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            window.checkoutManager = new CheckoutManager();
        });
    </script>
</body>
</html>
