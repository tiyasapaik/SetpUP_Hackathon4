<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug - Smart Upsell SaaS</title>
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-bug me-2"></i>Smart Upsell SaaS - Debug Information
                        </h3>
                    </div>
                    <div class="card-body">
                        
                        <?php
                        echo "<h4><i class='fas fa-server text-info me-2'></i>Server Information</h4>";
                        echo "<div class='alert alert-info'>";
                        echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
                        echo "<strong>Server:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "<br>";
                        echo "<strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
                        echo "<strong>Current Directory:</strong> " . __DIR__ . "<br>";
                        echo "</div>";
                        
                        echo "<h4><i class='fas fa-folder text-warning me-2'></i>File System Check</h4>";
                        
                        $files_to_check = [
                            'config/config.php',
                            'config/database.php',
                            'assets/css/style.css',
                            'assets/js/main.js',
                            'includes/head.php',
                            'includes/footer-scripts.php'
                        ];
                        
                        foreach ($files_to_check as $file) {
                            $path = __DIR__ . '/' . $file;
                            if (file_exists($path)) {
                                echo "<div class='alert alert-success'><i class='fas fa-check-circle me-2'></i><strong>$file:</strong> ✓ Exists</div>";
                            } else {
                                echo "<div class='alert alert-danger'><i class='fas fa-times-circle me-2'></i><strong>$file:</strong> ❌ Missing</div>";
                            }
                        }
                        
                        echo "<h4><i class='fas fa-database text-success me-2'></i>Database Connection</h4>";
                        
                        try {
                            require_once 'config/config.php';
                            echo "<div class='alert alert-success'><i class='fas fa-check-circle me-2'></i>Config loaded successfully</div>";
                            
                            $db = getDB();
                            if ($db) {
                                echo "<div class='alert alert-success'><i class='fas fa-check-circle me-2'></i>Database connection successful</div>";
                                
                                // Check if database exists
                                $stmt = $db->query("SELECT DATABASE() as db_name");
                                $result = $stmt->fetch();
                                echo "<div class='alert alert-info'><i class='fas fa-info-circle me-2'></i><strong>Connected to database:</strong> " . ($result['db_name'] ?? 'None') . "</div>";
                                
                                // Check tables
                                $tables = ['users', 'products', 'categories', 'orders'];
                                foreach ($tables as $table) {
                                    try {
                                        $stmt = $db->query("SELECT COUNT(*) as count FROM $table");
                                        $count = $stmt->fetch()['count'];
                                        echo "<div class='alert alert-success'><i class='fas fa-table me-2'></i><strong>Table '$table':</strong> ✓ Exists ($count records)</div>";
                                    } catch (Exception $e) {
                                        echo "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle me-2'></i><strong>Table '$table':</strong> ⚠ Missing or empty</div>";
                                    }
                                }
                                
                            } else {
                                echo "<div class='alert alert-danger'><i class='fas fa-times-circle me-2'></i>Database connection failed</div>";
                            }
                            
                        } catch (Exception $e) {
                            echo "<div class='alert alert-danger'><i class='fas fa-times-circle me-2'></i><strong>Error:</strong> " . $e->getMessage() . "</div>";
                        }
                        
                        echo "<h4><i class='fas fa-palette text-primary me-2'></i>CSS/JS Resources Check</h4>";
                        
                        $resources = [
                            'MDBootstrap CSS' => 'https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css',
                            'Font Awesome' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
                            'Custom CSS' => '/assets/css/style.css',
                            'Custom JS' => '/assets/js/main.js'
                        ];
                        
                        foreach ($resources as $name => $url) {
                            if (strpos($url, 'http') === 0) {
                                // External resource
                                echo "<div class='alert alert-info'><i class='fas fa-external-link-alt me-2'></i><strong>$name:</strong> External resource - $url</div>";
                            } else {
                                // Local resource
                                $path = $_SERVER['DOCUMENT_ROOT'] . '/SetpUP' . $url;
                                if (file_exists($path)) {
                                    echo "<div class='alert alert-success'><i class='fas fa-check-circle me-2'></i><strong>$name:</strong> ✓ Available at $url</div>";
                                } else {
                                    echo "<div class='alert alert-danger'><i class='fas fa-times-circle me-2'></i><strong>$name:</strong> ❌ Missing at $path</div>";
                                }
                            }
                        }
                        
                        echo "<h4><i class='fas fa-tools text-secondary me-2'></i>Next Steps</h4>";
                        echo "<div class='alert alert-primary'>";
                        echo "<ol>";
                        echo "<li><strong>If database is missing:</strong> <a href='setup.php' class='btn btn-primary btn-sm ms-2'>Run Database Setup</a></li>";
                        echo "<li><strong>If styles still not loading:</strong> Check browser developer tools (F12) for CSS errors</li>";
                        echo "<li><strong>Test homepage:</strong> <a href='index.php' class='btn btn-success btn-sm ms-2'>Visit Homepage</a></li>";
                        echo "<li><strong>Test MDBootstrap demo:</strong> <a href='mdbootstrap-demo.php' class='btn btn-info btn-sm ms-2'>View Demo</a></li>";
                        echo "</ol>";
                        echo "</div>";
                        ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MDBootstrap JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
</body>
</html>
