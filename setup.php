<?php
// Database Setup Script for Smart Upsell SaaS
// Run this once to set up the database

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Smart Upsell SaaS - Database Setup</h1>";

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'smart_upsell_saas';

try {
    // Connect to MySQL without selecting a database
    echo "<p>Connecting to MySQL...</p>";
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ Connected to MySQL successfully!</p>";
    
    // Create database if it doesn't exist
    echo "<p>Creating database '$database'...</p>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✓ Database '$database' created successfully!</p>";
    
    // Select the database
    $pdo->exec("USE `$database`");
    
    // Read and execute the schema file
    echo "<p>Reading schema file...</p>";
    $schemaFile = __DIR__ . '/database/schema.sql';
    
    if (!file_exists($schemaFile)) {
        throw new Exception("Schema file not found: $schemaFile");
    }
    
    $schema = file_get_contents($schemaFile);
    echo "<p style='color: green;'>✓ Schema file loaded successfully!</p>";
    
    // Split the schema into individual statements
    $statements = array_filter(array_map('trim', explode(';', $schema)));
    
    echo "<p>Executing schema statements...</p>";
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            try {
                $pdo->exec($statement);
                echo "<p style='color: blue;'>• Executed: " . substr($statement, 0, 50) . "...</p>";
            } catch (PDOException $e) {
                echo "<p style='color: orange;'>⚠ Warning: " . $e->getMessage() . "</p>";
            }
        }
    }
    
    echo "<p style='color: green; font-weight: bold;'>✓ Database setup completed successfully!</p>";
    
    // Test the connection with the application config
    echo "<p>Testing application database connection...</p>";
    require_once 'config/database.php';
    $db = getDB();
    
    if ($db) {
        echo "<p style='color: green;'>✓ Application database connection successful!</p>";
        
        // Check if admin user exists
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE role = 'super_admin'");
        $stmt->execute();
        $adminCount = $stmt->fetchColumn();
        
        if ($adminCount > 0) {
            echo "<p style='color: green;'>✓ Admin user found in database!</p>";
        } else {
            echo "<p style='color: orange;'>⚠ No admin user found. Please check the schema file.</p>";
        }
        
        echo "<h2>Setup Complete!</h2>";
        echo "<p><strong>You can now access the application:</strong></p>";
        echo "<ul>";
        echo "<li><a href='index.php'>Homepage</a></li>";
        echo "<li><a href='login.php'>Login Page</a></li>";
        echo "<li><a href='admin/'>Admin Panel</a></li>";
        echo "</ul>";
        
        echo "<h3>Demo Credentials:</h3>";
        echo "<p><strong>Email:</strong> admin@smartupsell.com<br>";
        echo "<strong>Password:</strong> admin123</p>";
        
        echo "<p style='color: red;'><strong>Important:</strong> Delete this setup.php file after setup is complete for security!</p>";
        
    } else {
        throw new Exception("Failed to connect with application configuration");
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration and try again.</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}
h1, h2 {
    color: #333;
}
p {
    margin: 10px 0;
    padding: 5px;
    background: white;
    border-radius: 3px;
}
a {
    color: #007cba;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
ul {
    background: white;
    padding: 15px;
    border-radius: 5px;
}
</style>
