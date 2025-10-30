<?php
/**
 * System Setup Checker
 * Run this file to check if everything is configured correctly
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>E-Learning System - Setup Check</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        h2 { color: #333; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🔍 E-Learning System Setup Checker</h1>";

// Check 1: PHP Version
echo "<div class='section'>";
echo "<h2>1. PHP Version</h2>";
$phpVersion = phpversion();
if (version_compare($phpVersion, '7.4.0', '>=')) {
    echo "<p class='success'>✓ PHP version $phpVersion (OK)</p>";
} else {
    echo "<p class='error'>✗ PHP version $phpVersion (Required: 7.4+)</p>";
}
echo "</div>";

// Check 2: Required Extensions
echo "<div class='section'>";
echo "<h2>2. Required PHP Extensions</h2>";
$extensions = ['pdo', 'pdo_mysql', 'gd', 'mbstring'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p class='success'>✓ $ext extension loaded</p>";
    } else {
        echo "<p class='error'>✗ $ext extension not loaded</p>";
    }
}
echo "</div>";

// Check 3: .env File
echo "<div class='section'>";
echo "<h2>3. Environment Configuration</h2>";
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    echo "<p class='success'>✓ .env file exists</p>";
    $dotenv = @parse_ini_file($envFile);
    if ($dotenv !== false) {
        echo "<p class='success'>✓ .env file is valid</p>";
        echo "<pre>";
        echo "DB_HOST: " . ($dotenv['DB_HOST'] ?? 'not set') . "\n";
        echo "DB_NAME: " . ($dotenv['DB_NAME'] ?? 'not set') . "\n";
        echo "DB_USER: " . ($dotenv['DB_USER'] ?? 'not set') . "\n";
        echo "</pre>";
    } else {
        echo "<p class='error'>✗ .env file has syntax errors</p>";
    }
} else {
    echo "<p class='error'>✗ .env file not found</p>";
}
echo "</div>";

// Check 4: Database Connection
echo "<div class='section'>";
echo "<h2>4. Database Connection</h2>";
try {
    require_once __DIR__ . '/../config/db.php';
    echo "<p class='success'>✓ Database connection successful</p>";
    
    // Check if database exists
    $stmt = $pdo->query("SELECT DATABASE()");
    $dbName = $stmt->fetchColumn();
    echo "<p class='success'>✓ Connected to database: $dbName</p>";
    
} catch (Exception $e) {
    echo "<p class='error'>✗ Database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p class='warning'>⚠ Make sure to:</p>";
    echo "<ul>";
    echo "<li>Create the database: <code>CREATE DATABASE e_learning;</code></li>";
    echo "<li>Import the schema: <code>mysql -u root -p e_learning < database.sql</code></li>";
    echo "<li>Check your database credentials in .env file</li>";
    echo "</ul>";
}
echo "</div>";

// Check 5: Database Tables
echo "<div class='section'>";
echo "<h2>5. Database Tables</h2>";
try {
    $tables = ['users', 'courses', 'lessons', 'enrollments', 'quizzes'];
    $stmt = $pdo->query("SHOW TABLES");
    $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($existingTables)) {
        echo "<p class='error'>✗ No tables found in database</p>";
        echo "<p class='warning'>⚠ Please import database.sql file</p>";
    } else {
        foreach ($tables as $table) {
            if (in_array($table, $existingTables)) {
                echo "<p class='success'>✓ Table '$table' exists</p>";
            } else {
                echo "<p class='error'>✗ Table '$table' not found</p>";
            }
        }
    }
    
    // Check users count
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    echo "<p class='success'>✓ Users table has $userCount user(s)</p>";
    
    if ($userCount == 0) {
        echo "<p class='warning'>⚠ No users found. You need to register or import sample users.</p>";
    }
    
} catch (Exception $e) {
    echo "<p class='error'>✗ Error checking tables: " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "</div>";

// Check 6: Upload Directory
echo "<div class='section'>";
echo "<h2>6. Upload Directory</h2>";
$uploadDir = __DIR__ . '/uploads/';
if (is_dir($uploadDir)) {
    echo "<p class='success'>✓ Upload directory exists</p>";
    if (is_writable($uploadDir)) {
        echo "<p class='success'>✓ Upload directory is writable</p>";
    } else {
        echo "<p class='error'>✗ Upload directory is not writable</p>";
        echo "<p class='warning'>⚠ Run: chmod 755 public/uploads/</p>";
    }
} else {
    echo "<p class='error'>✗ Upload directory not found</p>";
}
echo "</div>";

// Check 7: Session
echo "<div class='section'>";
echo "<h2>7. Session Configuration</h2>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p class='success'>✓ Session is active</p>";
    echo "<p>Session ID: " . session_id() . "</p>";
} else {
    echo "<p class='warning'>⚠ Session not started</p>";
}
echo "</div>";

echo "<div class='section'>";
echo "<h2>✅ Setup Complete?</h2>";
echo "<p>If all checks pass, you can proceed to:</p>";
echo "<ul>";
echo "<li><a href='index.php'>Home Page</a></li>";
echo "<li><a href='register.php'>Register New Account</a></li>";
echo "<li><a href='login.php'>Login</a></li>";
echo "</ul>";
echo "<p><strong>Default Accounts (if database.sql was imported):</strong></p>";
echo "<ul>";
echo "<li>Admin: admin@example.com / password</li>";
echo "<li>Instructor: instructor@example.com / password</li>";
echo "<li>Student: student@example.com / password</li>";
echo "</ul>";
echo "</div>";

echo "</body></html>";
?>