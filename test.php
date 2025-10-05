<?php
// Simple PHP test file
echo "<h1>PHP Test - Smart Upsell SaaS</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Time: " . date('Y-m-d H:i:s') . "</p>";

// Test database connection
echo "<h2>Database Connection Test</h2>";
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "<p style='color: green;'>✓ MySQL connection successful!</p>";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE 'smart_upsell_saas'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Database 'smart_upsell_saas' exists!</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Database 'smart_upsell_saas' does not exist. Run setup.php first.</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test file permissions
echo "<h2>File System Test</h2>";
if (is_readable(__DIR__ . '/config/config.php')) {
    echo "<p style='color: green;'>✓ Config files readable</p>";
} else {
    echo "<p style='color: red;'>❌ Config files not readable</p>";
}

if (is_writable(__DIR__ . '/uploads/')) {
    echo "<p style='color: green;'>✓ Uploads directory writable</p>";
} else {
    echo "<p style='color: orange;'>⚠ Uploads directory not writable (will be created automatically)</p>";
}

echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li><a href='setup.php'>Run Database Setup</a></li>";
echo "<li><a href='index.php'>Access Homepage</a></li>";
echo "<li><a href='login.php'>Login Page</a></li>";
echo "</ol>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f0f0f0;
}
h1, h2 { color: #333; }
p { margin: 8px 0; }
a { color: #007cba; }
ol { background: white; padding: 20px; border-radius: 5px; }
</style>
