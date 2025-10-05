<?php
// Test signup page without database dependency
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Signup Page Test</h1>";

// Test if config file exists
if (file_exists('config/config.php')) {
    echo "<p style='color: green;'>✓ Config file exists</p>";
    
    try {
        require_once 'config/config.php';
        echo "<p style='color: green;'>✓ Config loaded successfully</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Config error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Config file missing</p>";
}

// Test database connection
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "<p style='color: green;'>✓ MySQL connection successful</p>";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE 'smart_upsell_saas'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Database exists</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Database missing - <a href='quick-setup.php'>Run Setup</a></p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>Simple Signup Form (No Database Required)</h2>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Test - SetpUP</title>
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Simple Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-rocket me-2"></i>SetpUP
            </a>
            <div class="navbar-nav ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm">Back to Home</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h3><i class="fas fa-user-plus me-2"></i>Test Signup Form</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <?php
                            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                echo "<div class='alert alert-success'>";
                                echo "<i class='fas fa-check-circle me-2'></i>";
                                echo "Form submitted successfully! (This is just a test)";
                                echo "</div>";
                                echo "<pre>";
                                print_r($_POST);
                                echo "</pre>";
                            }
                            ?>
                            
                            <!-- Name -->
                            <div class="form-outline mb-4">
                                <input type="text" id="name" name="name" class="form-control" required />
                                <label class="form-label" for="name">Full Name</label>
                            </div>
                            
                            <!-- Email -->
                            <div class="form-outline mb-4">
                                <input type="email" id="email" name="email" class="form-control" required />
                                <label class="form-label" for="email">Email Address</label>
                            </div>
                            
                            <!-- Password -->
                            <div class="form-outline mb-4">
                                <input type="password" id="password" name="password" class="form-control" required />
                                <label class="form-label" for="password">Password</label>
                            </div>
                            
                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Test Signup
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-muted">This is a test form - no data is saved</small>
                    </div>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="quick-setup.php" class="btn btn-success me-2">
                        <i class="fas fa-database me-2"></i>Setup Database
                    </a>
                    <a href="signup.php" class="btn btn-info">
                        <i class="fas fa-arrow-right me-2"></i>Try Real Signup
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MDBootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.umd.min.js"></script>
</body>
</html>
