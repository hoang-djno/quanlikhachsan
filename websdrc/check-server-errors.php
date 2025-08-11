<?php
echo "<h1>Server Error Check & Fix</h1>";

// Test 1: Check PHP configuration
echo "<h2>1. PHP Configuration Check:</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Display Errors: " . (ini_get('display_errors') ? 'ON' : 'OFF') . "</p>";
echo "<p>Error Reporting: " . ini_get('error_reporting') . "</p>";
echo "<p>Log Errors: " . (ini_get('log_errors') ? 'ON' : 'OFF') . "</p>";
echo "<p>Error Log: " . ini_get('error_log') . "</p>";

// Test 2: Check if database exists
echo "<h2>2. Database Check:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SHOW DATABASES LIKE 'quanlikhachsan'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Database 'quanlikhachsan' exists</p>";
    } else {
        echo "<p>❌ Database 'quanlikhachsan' does not exist</p>";
        echo "<p><a href='setup-database.php'>Click here to create database</a></p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test 3: Check if tables exist
echo "<h2>3. Tables Check:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $tables = ['users', 'rooms', 'bookings'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p>✅ Table '$table' exists</p>";
        } else {
            echo "<p>❌ Table '$table' missing</p>";
        }
    }
} catch (Exception $e) {
    echo "<p>❌ Tables check failed: " . $e->getMessage() . "</p>";
}

// Test 4: Check if users exist
echo "<h2>4. Users Check:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "<p>Total users in database: $count</p>";
    
    if ($count == 0) {
        echo "<p>❌ No users found. Creating test user...</p>";
        
        // Create test user
        $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, phone, address, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute(['testuser', 'test@example.com', $hashedPassword, 'Test User', '0123456789', 'Test Address', 'customer']);
        
        echo "<p>✅ Test user created successfully</p>";
    } else {
        $stmt = $pdo->query("SELECT username, email, role FROM users LIMIT 3");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<p>Available users:</p>";
        foreach ($users as $user) {
            echo "<p>- " . $user['username'] . " (" . $user['email'] . ") - " . $user['role'] . "</p>";
        }
    }
} catch (Exception $e) {
    echo "<p>❌ Users check failed: " . $e->getMessage() . "</p>";
}

// Test 5: Test API files directly
echo "<h2>5. API Files Test:</h2>";

// Test login API
echo "<h3>Login API Test:</h3>";
try {
    // Simulate POST request
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $input = json_encode(['username' => 'testuser', 'password' => 'password123']);
    
    // Capture output
    ob_start();
    
    // Include login API
    include 'backend/api/auth/login.php';
    
    $output = ob_get_clean();
    echo "<p>✅ Login API executed</p>";
    echo "<p>Output: " . htmlspecialchars($output) . "</p>";
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<p>❌ Login API failed: " . $e->getMessage() . "</p>";
}

// Test register API
echo "<h3>Register API Test:</h3>";
try {
    // Simulate POST request
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $input = json_encode([
        'username' => 'newuser',
        'email' => 'new@example.com',
        'password' => 'password123',
        'full_name' => 'New User',
        'phone' => '0123456789',
        'address' => 'New Address',
        'role' => 'customer'
    ]);
    
    // Capture output
    ob_start();
    
    // Include register API
    include 'backend/api/auth/register.php';
    
    $output = ob_get_clean();
    echo "<p>✅ Register API executed</p>";
    echo "<p>Output: " . htmlspecialchars($output) . "</p>";
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<p>❌ Register API failed: " . $e->getMessage() . "</p>";
}

// Test 6: Check file permissions
echo "<h2>6. File Permissions Check:</h2>";
$files = [
    'backend/config/database.php',
    'backend/models/user.php',
    'backend/api/auth/login.php',
    'backend/api/auth/register.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $perms = fileperms($file);
        $perms = substr(sprintf('%o', $perms), -4);
        echo "<p>✅ $file (permissions: $perms)</p>";
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 7: Check Apache error log
echo "<h2>7. Apache Error Log Check:</h2>";
$apacheLogs = [
    'C:/xampp/apache/logs/error.log',
    'C:/xampp/apache/logs/access.log'
];

foreach ($apacheLogs as $log) {
    if (file_exists($log)) {
        echo "<p>Apache log: $log</p>";
        $logContent = file_get_contents($log);
        if (strlen($logContent) > 0) {
            echo "<p>Recent errors:</p>";
            echo "<pre>" . htmlspecialchars(substr($logContent, -500)) . "</pre>";
        } else {
            echo "<p>No recent errors</p>";
        }
    } else {
        echo "<p>Log file not found: $log</p>";
    }
}

echo "<h2>8. Quick Fixes:</h2>";
echo "<p><a href='setup-database.php'>1. Setup Database</a></p>";
echo "<p><a href='test-fetch.html'>2. Test Fetch API</a></p>";
echo "<p><a href='frontend/login.html'>3. Test Login Page</a></p>";
echo "<p><a href='debug-api.php'>4. Full Debug</a></p>";
?>
