<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Setup - Smart Upsell SaaS</title>
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Roboto', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .setup-container {
            padding: 2rem 0;
        }
        .log-entry {
            padding: 0.5rem;
            margin: 0.25rem 0;
            border-radius: 0.25rem;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        .log-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .log-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .log-info { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .log-warning { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card shadow-lg">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0">
                                <i class="fas fa-database me-2"></i>Smart Upsell SaaS - Quick Setup
                            </h3>
                        </div>
                        <div class="card-body">
                            
                            <?php
                            function logMessage($message, $type = 'info') {
                                $icon = [
                                    'success' => 'fas fa-check-circle',
                                    'error' => 'fas fa-times-circle',
                                    'warning' => 'fas fa-exclamation-triangle',
                                    'info' => 'fas fa-info-circle'
                                ];
                                
                                echo "<div class='log-entry log-{$type}'>";
                                echo "<i class='{$icon[$type]} me-2'></i>{$message}";
                                echo "</div>";
                                flush();
                                ob_flush();
                            }
                            
                            try {
                                logMessage("Starting Smart Upsell SaaS setup...", 'info');
                                
                                // Database connection
                                logMessage("Connecting to MySQL...", 'info');
                                $pdo = new PDO("mysql:host=localhost", "root", "");
                                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                logMessage("✓ Connected to MySQL successfully", 'success');
                                
                                // Create database
                                logMessage("Creating database 'smart_upsell_saas'...", 'info');
                                $pdo->exec("CREATE DATABASE IF NOT EXISTS smart_upsell_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                                logMessage("✓ Database created successfully", 'success');
                                
                                // Connect to the new database
                                $pdo = new PDO("mysql:host=localhost;dbname=smart_upsell_saas", "root", "");
                                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                logMessage("✓ Connected to smart_upsell_saas database", 'success');
                                
                                // Read and execute schema
                                $schemaFile = __DIR__ . '/database/schema.sql';
                                if (file_exists($schemaFile)) {
                                    logMessage("Reading database schema...", 'info');
                                    $schema = file_get_contents($schemaFile);
                                    
                                    // Split by semicolon and execute each statement
                                    $statements = explode(';', $schema);
                                    $tableCount = 0;
                                    
                                    foreach ($statements as $statement) {
                                        $statement = trim($statement);
                                        if (!empty($statement)) {
                                            try {
                                                $pdo->exec($statement);
                                                if (stripos($statement, 'CREATE TABLE') !== false) {
                                                    $tableCount++;
                                                    preg_match('/CREATE TABLE\s+(\w+)/i', $statement, $matches);
                                                    $tableName = $matches[1] ?? 'unknown';
                                                    logMessage("✓ Created table: {$tableName}", 'success');
                                                }
                                            } catch (PDOException $e) {
                                                if (strpos($e->getMessage(), 'already exists') === false) {
                                                    logMessage("⚠ SQL Warning: " . $e->getMessage(), 'warning');
                                                }
                                            }
                                        }
                                    }
                                    
                                    logMessage("✓ Database schema executed successfully ({$tableCount} tables)", 'success');
                                } else {
                                    logMessage("❌ Schema file not found: {$schemaFile}", 'error');
                                }
                                
                                // Insert sample data
                                logMessage("Inserting sample data...", 'info');
                                
                                // Sample categories
                                $categories = [
                                    ['Web Templates', 'web-templates', 'Professional website templates and themes'],
                                    ['Mobile Apps', 'mobile-apps', 'iOS and Android mobile applications'],
                                    ['Online Courses', 'online-courses', 'Educational content and tutorials'],
                                    ['Plugins & Extensions', 'plugins-extensions', 'WordPress plugins and browser extensions'],
                                    ['Software Tools', 'software-tools', 'Desktop and web-based software applications']
                                ];
                                
                                $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)");
                                foreach ($categories as $category) {
                                    $stmt->execute($category);
                                }
                                logMessage("✓ Sample categories inserted", 'success');
                                
                                // Sample products
                                $products = [
                                    ['Premium Dashboard Template', 'premium-dashboard-template', 'Modern admin dashboard with dark/light mode', 'Complete admin dashboard solution with 50+ pages', 49.99, 1, '["https://mdbootstrap.com/img/new/standard/city/041.webp"]', '["dashboard", "admin", "template"]', 1, 150],
                                    ['E-commerce Mobile App', 'ecommerce-mobile-app', 'Full-featured shopping app for iOS/Android', 'Complete e-commerce solution with payment integration', 99.99, 2, '["https://mdbootstrap.com/img/new/standard/city/042.webp"]', '["ecommerce", "mobile", "app"]', 1, 89],
                                    ['Web Development Course', 'web-development-course', 'Complete full-stack development course', '40+ hours of video content covering HTML, CSS, JavaScript, PHP', 79.99, 3, '["https://mdbootstrap.com/img/new/standard/city/043.webp"]', '["course", "web", "development"]', 1, 234],
                                    ['SEO Optimization Plugin', 'seo-optimization-plugin', 'WordPress SEO plugin with AI features', 'Boost your website ranking with intelligent SEO optimization', 29.99, 4, '["https://mdbootstrap.com/img/new/standard/city/044.webp"]', '["seo", "wordpress", "plugin"]', 1, 456],
                                    ['Project Management Tool', 'project-management-tool', 'Team collaboration and project tracking', 'Complete project management solution for teams', 199.99, 5, '["https://mdbootstrap.com/img/new/standard/city/045.webp"]', '["project", "management", "tool"]', 1, 67]
                                ];
                                
                                $stmt = $pdo->prepare("INSERT IGNORE INTO products (title, slug, description, short_description, price, category_id, screenshots, tags, featured, downloads_count) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                                foreach ($products as $product) {
                                    $stmt->execute($product);
                                }
                                logMessage("✓ Sample products inserted", 'success');
                                
                                // Create admin user
                                logMessage("Creating admin user...", 'info');
                                $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
                                $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                                $stmt->execute(['Admin User', 'admin@smartupsell.com', $adminPassword, 'admin']);
                                logMessage("✓ Admin user created (admin@smartupsell.com / admin123)", 'success');
                                
                                logMessage("🎉 Setup completed successfully!", 'success');
                                
                                echo "<div class='alert alert-success mt-4'>";
                                echo "<h5><i class='fas fa-check-circle me-2'></i>Setup Complete!</h5>";
                                echo "<p class='mb-2'><strong>Your Smart Upsell SaaS is ready to use:</strong></p>";
                                echo "<ul class='mb-3'>";
                                echo "<li>Database created with sample data</li>";
                                echo "<li>5 product categories added</li>";
                                echo "<li>5 sample products added</li>";
                                echo "<li>Admin user created</li>";
                                echo "</ul>";
                                echo "<div class='d-grid gap-2 d-md-flex'>";
                                echo "<a href='index.php' class='btn btn-primary btn-lg'><i class='fas fa-home me-2'></i>Visit Homepage</a>";
                                echo "<a href='login.php' class='btn btn-success btn-lg'><i class='fas fa-sign-in-alt me-2'></i>Login as Admin</a>";
                                echo "<a href='mdbootstrap-demo.php' class='btn btn-info btn-lg'><i class='fas fa-palette me-2'></i>UI Demo</a>";
                                echo "</div>";
                                echo "</div>";
                                
                            } catch (Exception $e) {
                                logMessage("❌ Error: " . $e->getMessage(), 'error');
                                echo "<div class='alert alert-danger mt-4'>";
                                echo "<h5><i class='fas fa-exclamation-triangle me-2'></i>Setup Failed</h5>";
                                echo "<p>Please check the error messages above and ensure:</p>";
                                echo "<ul>";
                                echo "<li>XAMPP MySQL service is running</li>";
                                echo "<li>Database permissions are correct</li>";
                                echo "<li>All required files exist</li>";
                                echo "</ul>";
                                echo "<a href='debug.php' class='btn btn-warning'><i class='fas fa-bug me-2'></i>Run Debug</a>";
                                echo "</div>";
                            }
                            ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
</body>
</html>
