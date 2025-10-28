<?php
// Test Database Connection for Iqra University Management System
echo "<h2>Database Connection Test</h2>";

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iqra_university";

echo "<h3>Testing MySQL Connection...</h3>";

try {
    // Test MySQLi connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        echo "<p style='color: red;'>❌ MySQLi Connection failed: " . $conn->connect_error . "</p>";
    } else {
        echo "<p style='color: green;'>✅ MySQLi Connection successful!</p>";
        
        // Test database existence
        $result = $conn->query("SELECT DATABASE() as current_db");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "<p style='color: green;'>✅ Current Database: " . $row['current_db'] . "</p>";
        }
        
        // Test table count
        $result = $conn->query("SHOW TABLES");
        if ($result) {
            $table_count = $result->num_rows;
            echo "<p style='color: green;'>✅ Total Tables: " . $table_count . "</p>";
        }
        
        // Test users table
        $result = $conn->query("SELECT COUNT(*) as user_count FROM users");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "<p style='color: green;'>✅ Total Users: " . $row['user_count'] . "</p>";
        }
        
        // Test admin user
        $result = $conn->query("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            echo "<p style='color: green;'>✅ Admin User Found: " . $admin['full_name'] . " (ID: " . $admin['student_id'] . ")</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ No admin user found</p>";
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ MySQLi Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Testing PDO Connection...</h3>";

try {
    // Test PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✅ PDO Connection successful!</p>";
    
    // Test sample query
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p style='color: green;'>✅ PDO Query Test: " . $result['total'] . " users found</p>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ PDO Error: " . $e->getMessage() . "</p>";
}

echo "<h3>PHP Configuration Check...</h3>";

// Check PHP version
echo "<p>PHP Version: " . phpversion() . "</p>";

// Check MySQL extension
if (extension_loaded('mysqli')) {
    echo "<p style='color: green;'>✅ MySQLi extension loaded</p>";
} else {
    echo "<p style='color: red;'>❌ MySQLi extension not loaded</p>";
}

if (extension_loaded('pdo_mysql')) {
    echo "<p style='color: green;'>✅ PDO MySQL extension loaded</p>";
} else {
    echo "<p style='color: red;'>❌ PDO MySQL extension not loaded</p>";
}

echo "<h3>Session Test...</h3>";
session_start();
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p style='color: green;'>✅ PHP Sessions working</p>";
} else {
    echo "<p style='color: red;'>❌ PHP Sessions not working</p>";
}

echo "<hr>";
echo "<p><strong>Test completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<p><a href='index.php'>← Back to Application</a></p>";
?>