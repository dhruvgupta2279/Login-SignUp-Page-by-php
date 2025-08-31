<?php
// Setup script for Social Network Project
echo "<h1>Social Network Project Setup</h1>";

// Check PHP version
echo "<h2>1. PHP Version Check</h2>";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "✅ PHP Version: " . PHP_VERSION . " (Compatible)<br>";
} else {
    echo "❌ PHP Version: " . PHP_VERSION . " (Requires 7.4 or higher)<br>";
}

// Check required extensions
echo "<h2>2. Required Extensions</h2>";
$required_extensions = ['pdo', 'pdo_mysql', 'gd', 'fileinfo'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext extension is loaded<br>";
    } else {
        echo "❌ $ext extension is missing<br>";
    }
}

// Test database connection
echo "<h2>3. Database Connection Test</h2>";
try {
    $host = 'localhost';
    $dbname = 'social_network';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database connection successful<br>";
    
    // Check if tables exist
    $tables = ['users', 'posts', 'likes', 'dislikes'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' is missing<br>";
        }
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    echo "<p><strong>To fix this:</strong></p>";
    echo "<ol>";
    echo "<li>Start MySQL in XAMPP Control Panel</li>";
    echo "<li>Create database 'social_network' in phpMyAdmin</li>";
    echo "<li>Import the schema from database/schema.sql</li>";
    echo "</ol>";
}

// Check directory permissions
echo "<h2>4. Directory Permissions</h2>";
$directories = ['uploads', 'assets/images'];
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        if (is_writable($dir)) {
            echo "✅ Directory '$dir' is writable<br>";
        } else {
            echo "❌ Directory '$dir' is not writable<br>";
        }
    } else {
        echo "❌ Directory '$dir' does not exist<br>";
    }
}

// Check if default avatar exists
echo "<h2>5. Default Avatar</h2>";
if (file_exists('assets/images/default-avatar.png')) {
    echo "✅ Default avatar image exists<br>";
} else {
    echo "⚠️ Default avatar image is missing (you can add one later)<br>";
}

echo "<h2>6. Setup Complete!</h2>";
echo "<p>If all checks passed, your Social Network project is ready to use!</p>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Create a user account by visiting the signup page</li>";
echo "<li>Login and start using the social network</li>";
echo "<li>Upload profile pictures and create posts</li>";
echo "</ol>";
?>
