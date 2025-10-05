# Smart Upsell SaaS - Digital Product Marketplace

A comprehensive digital product selling platform with AI-powered upsell recommendations, built with PHP, MySQL, and responsive design.

## 🚀 Features

### Core Features
- **Responsive Design**: Mobile-first approach with adaptive layouts for desktop and mobile
- **AI-Powered Recommendations**: Smart upsell agent that analyzes user behavior and suggests relevant products
- **User Authentication**: Secure login/signup system with password hashing
- **Product Management**: Complete CRUD operations for digital products
- **Shopping Cart**: Persistent cart with local storage
- **Payment Processing**: Stripe integration for secure payments
- **Order Management**: Complete order lifecycle management
- **Admin Dashboard**: Comprehensive admin panel for managing products, orders, and users

### Smart Upsell Agent
- **User Activity Tracking**: Monitors page views, clicks, cart additions, and purchases
- **Collaborative Filtering**: Recommends products based on similar user behavior
- **Content-Based Filtering**: Suggests products from similar categories
- **Real-time Recommendations**: Dynamic product suggestions throughout the user journey
- **Email Campaigns**: Automated upsell emails based on user behavior

### Design Features
- **Dark/Light Mode**: Toggle between themes with persistent preference
- **Mobile Navigation**: Bottom navigation bar for mobile devices
- **Professional Desktop UI**: Clean, modern interface for desktop users
- **Touch-Friendly**: Optimized for mobile interactions
- **Smooth Animations**: CSS transitions and animations for better UX

## 📁 Project Structure

```
SetpUP/
├── admin/                  # Admin panel
│   └── index.php          # Admin dashboard
├── api/                   # API endpoints
│   ├── process-payment.php # Payment processing
│   ├── recommendations.php # AI recommendations
│   ├── search.php         # Product search
│   └── track-activity.php # User activity tracking
├── assets/
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── main.js        # JavaScript functionality
│   └── images/            # Image assets
├── config/
│   ├── config.php         # Main configuration
│   └── database.php       # Database connection
├── database/
│   └── schema.sql         # Database schema
├── uploads/               # File uploads directory
├── cart.php              # Shopping cart page
├── checkout.php          # Checkout process
├── dashboard.php         # User dashboard
├── index.php             # Homepage
├── login.php             # Login page
├── logout.php            # Logout handler
├── products.php          # Product listing
├── profile.php           # User profile
└── signup.php            # Registration page
```

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Composer (optional, for dependencies)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd SetpUP
   ```

2. **Database Setup**
   - Create a MySQL database named `smart_upsell_saas`
   - Import the schema: `mysql -u username -p smart_upsell_saas < database/schema.sql`

3. **Configuration**
   - Update database credentials in `config/database.php`
   - Configure payment gateway keys in `config/config.php`
   - Set up SMTP settings for email notifications

4. **File Permissions**
   ```bash
   chmod 755 uploads/
   chmod 644 config/*.php
   ```

5. **Web Server Configuration**
   - Point document root to the project directory
   - Enable URL rewriting (optional)
   - Ensure PHP extensions: PDO, MySQL, JSON, OpenSSL

## 🔧 Configuration

### Database Configuration
```php
// config/database.php
private $host = 'localhost';
private $db_name = 'smart_upsell_saas';
private $username = 'your_username';
private $password = 'your_password';
```

### Payment Gateway
```php
// config/config.php
define('STRIPE_PUBLISHABLE_KEY', 'pk_test_your_stripe_key');
define('STRIPE_SECRET_KEY', 'sk_test_your_stripe_key');
```

### AI Recommendations
```php
// config/config.php
define('AI_ENABLED', true);
define('MIN_ACTIVITY_FOR_RECOMMENDATION', 3);
define('RECOMMENDATION_SCORE_THRESHOLD', 0.5);
```

## 📱 Responsive Design

### Mobile Features
- **Bottom Navigation**: Native app-like navigation
- **Touch-Friendly Buttons**: Minimum 44px touch targets
- **Swipe Gestures**: Smooth scrolling and interactions
- **Adaptive Cards**: Product cards optimized for mobile
- **Mobile-First CSS**: Optimized for small screens first

### Desktop Features
- **Professional Header**: Traditional website navigation
- **Grid Layouts**: Multi-column product grids
- **Hover Effects**: Interactive elements with hover states
- **Sidebar Navigation**: Admin panel with sidebar
- **Large Screen Optimization**: Utilizes available screen space

## 🤖 AI Upsell Agent

### How It Works

1. **Data Collection**
   - Tracks user interactions (views, clicks, purchases)
   - Stores activity in `user_activity` table
   - Captures session data and user preferences

2. **Recommendation Generation**
   - **Collaborative Filtering**: "Users who bought X also bought Y"
   - **Content-Based**: Products in similar categories
   - **Behavioral Analysis**: Based on time spent and interaction patterns

3. **Recommendation Delivery**
   - **In-App**: Real-time suggestions on homepage and product pages
   - **Email**: Automated campaigns based on user behavior
   - **Cart**: Related products during checkout

### API Endpoints

- `POST /api/track-activity.php` - Track user activity
- `GET /api/recommendations.php` - Get personalized recommendations
- `GET /api/search.php` - Search products with AI ranking

## 💳 Payment Integration

### Supported Gateways
- **Stripe**: Credit/debit cards, digital wallets
- **PayPal**: PayPal account and credit cards
- **Razorpay**: Popular in India and Southeast Asia

### Security Features
- **SSL Encryption**: All payment data encrypted
- **PCI Compliance**: Secure payment processing
- **Fraud Detection**: Built-in fraud prevention
- **Secure Tokens**: No sensitive data stored locally

## 👨‍💼 Admin Features

### Dashboard
- **Analytics**: Revenue, orders, user statistics
- **Charts**: Visual representation of sales data
- **Quick Actions**: Fast access to common tasks

### Product Management
- **CRUD Operations**: Create, read, update, delete products
- **File Uploads**: Digital product file management
- **Categories**: Organize products by category
- **Pricing**: Flexible pricing options

### Order Management
- **Order Tracking**: Complete order lifecycle
- **Payment Status**: Real-time payment updates
- **Customer Communication**: Order notifications
- **Refund Processing**: Handle returns and refunds

## 🎨 Theming

### CSS Variables
The design system uses CSS custom properties for easy theming:

```css
:root {
  --primary-color: #6366f1;
  --secondary-color: #8b5cf6;
  --success-color: #10b981;
  --error-color: #ef4444;
  --bg-primary: #ffffff;
  --text-primary: #1e293b;
}
```

### Dark Mode
Automatic theme switching with persistent user preference:
- Toggle button in header
- System preference detection
- Smooth transitions between themes

## 📊 Analytics & Reporting

### User Analytics
- **Activity Tracking**: Page views, time spent, interactions
- **Conversion Funnel**: From view to purchase
- **User Segmentation**: Behavior-based user groups

### Sales Analytics
- **Revenue Tracking**: Daily, weekly, monthly reports
- **Product Performance**: Best-selling products
- **Customer Lifetime Value**: Long-term customer value

### AI Performance
- **Recommendation Accuracy**: Click-through rates
- **Conversion Rates**: Recommendation to purchase
- **A/B Testing**: Test different recommendation strategies

## 🔒 Security

### Authentication
- **Password Hashing**: bcrypt with salt
- **Session Management**: Secure session handling
- **Remember Me**: Secure persistent login
- **CSRF Protection**: Cross-site request forgery prevention

### Data Protection
- **Input Sanitization**: All user input sanitized
- **SQL Injection Prevention**: Prepared statements
- **XSS Protection**: Output escaping
- **File Upload Security**: Secure file handling

## 🚀 Performance

### Optimization
- **Database Indexing**: Optimized queries
- **Image Optimization**: Compressed images
- **CSS/JS Minification**: Reduced file sizes
- **Caching**: Browser and server-side caching

### Monitoring
- **Error Logging**: Comprehensive error tracking
- **Performance Metrics**: Page load times
- **Database Optimization**: Query performance monitoring

## 📧 Email System

### Automated Campaigns
- **Welcome Emails**: New user onboarding
- **Cart Abandonment**: Recover lost sales
- **Post-Purchase**: Upsell recommendations
- **Order Confirmations**: Transaction receipts

### Email Templates
- **Responsive Design**: Mobile-optimized emails
- **Personalization**: Dynamic content based on user data
- **A/B Testing**: Test different email strategies

## 🌐 Browser Support

### Supported Browsers
- **Chrome**: 90+
- **Firefox**: 88+
- **Safari**: 14+
- **Edge**: 90+
- **Mobile Safari**: iOS 14+
- **Chrome Mobile**: Android 8+

## 📱 PWA Features (Optional)

### Progressive Web App
- **Service Worker**: Offline functionality
- **App Manifest**: Install as native app
- **Push Notifications**: Re-engagement campaigns
- **Offline Mode**: Basic functionality without internet

## 🔧 Development

### Local Development
```bash
# Start local server
php -S localhost:8000

# Watch for changes (if using build tools)
npm run watch
```

### Testing
- **Unit Tests**: Core functionality testing
- **Integration Tests**: API endpoint testing
- **User Acceptance Tests**: End-to-end scenarios

## 📈 Scalability

### Performance Considerations
- **Database Optimization**: Proper indexing and query optimization
- **Caching Strategy**: Redis/Memcached for session storage
- **CDN Integration**: Static asset delivery
- **Load Balancing**: Multiple server instances

### Monitoring
- **Application Monitoring**: Performance metrics
- **Error Tracking**: Real-time error reporting
- **User Analytics**: Behavior tracking and analysis

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:
- **Documentation**: Check this README and code comments
- **Issues**: Create GitHub issues for bugs
- **Email**: Contact support team
- **Community**: Join our developer community

## 🎯 Roadmap

### Upcoming Features
- **Multi-language Support**: Internationalization
- **Advanced Analytics**: Machine learning insights
- **Mobile App**: Native iOS/Android apps
- **API Marketplace**: Third-party integrations
- **Subscription Products**: Recurring billing
- **Affiliate System**: Partner program

---

Built with ❤️ using PHP, MySQL, and modern web technologies.
