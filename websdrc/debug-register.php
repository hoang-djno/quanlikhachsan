<?php
echo "<h1>Debug Register API</h1>";

// Test 1: Check if files exist
echo "<h2>1. File Check:</h2>";
$files = [
    'backend/config/database.php',
    'backend/config/config.php',
    'backend/models/user.php',
    'backend/api/auth/register.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists</p>";
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 2: Check database connection
echo "<h2>2. Database Connection:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ Database connected</p>";
} catch (Exception $e) {
    echo "<p>❌ Database failed: " . $e->getMessage() . "</p>";
    exit;
}

// Test 3: Check if users table exists
echo "<h2>3. Users Table Check:</h2>";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Users table exists</p>";
        
        // Check table structure
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<p>Table structure:</p>";
        foreach ($columns as $col) {
            echo "<p>- " . $col['Field'] . " (" . $col['Type'] . ")</p>";
        }
    } else {
        echo "<p>❌ Users table missing</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Table check failed: " . $e->getMessage() . "</p>";
}

// Test 4: Test register API directly
echo "<h2>4. Register API Test:</h2>";

// Simulate the exact data that frontend sends
$testData = [
    'username' => 'testuser6',
    'email' => 'test6@example.com',
    'password' => 'password123',
    'full_name' => 'Test User 6',
    'phone' => '0123456789',
    'address' => 'Test Address',
    'role' => 'customer'
];

echo "<p>Test data: " . json_encode($testData) . "</p>";

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';

// Capture any output and errors
ob_start();

try {
    // Include register API
    include 'backend/api/auth/register.php';
    
    $output = ob_get_clean();
    echo "<p>✅ Register API executed</p>";
    echo "<p>Output: " . htmlspecialchars($output) . "</p>";
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<p>❌ Register API failed: " . $e->getMessage() . "</p>";
    echo "<p>Error trace: " . $e->getTraceAsString() . "</p>";
}

// Test 5: Check if user was created
echo "<h2>5. Check Created User:</h2>";
try {
    $stmt = $pdo->query("SELECT username, email, role FROM users WHERE username = 'testuser6'");
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<p>✅ User created successfully: " . $user['username'] . " (" . $user['email'] . ")</p>";
    } else {
        echo "<p>❌ User not found in database</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ User check failed: " . $e->getMessage() . "</p>";
}

// Test 6: Check PHP error log
echo "<h2>6. PHP Error Log:</h2>";
$errorLog = ini_get('error_log');
if ($errorLog && file_exists($errorLog)) {
    echo "<p>Error log: $errorLog</p>";
    $logContent = file_get_contents($errorLog);
    if (strlen($logContent) > 0) {
        echo "<p>Recent errors:</p>";
        echo "<pre>" . htmlspecialchars(substr($logContent, -1000)) . "</pre>";
    } else {
        echo "<p>No recent errors</p>";
    }
} else {
    echo "<p>No error log found</p>";
}

echo "<h2>7. Next Steps:</h2>";
echo "<p><a href='frontend/login.html'>Test Login Page</a></p>";
echo "<p><a href='test-both-apis.php'>Test Both APIs</a></p>";
?>
