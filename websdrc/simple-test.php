<?php
echo "<h1>Simple API Test</h1>";

// Test 1: Check if we can access the API files
echo "<h2>1. File Access Test:</h2>";
$files = [
    'backend/config/database.php',
    'backend/models/user.php',
    'backend/api/auth/login.php',
    'backend/api/auth/register.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists</p>";
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 2: Test database connection
echo "<h2>2. Database Connection Test:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ Database connection successful</p>";
    
    // Check tables
    $tables = ['users', 'rooms', 'bookings'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "<p>✅ Table '$table' exists with {$row['count']} records</p>";
        } catch (Exception $e) {
            echo "<p>❌ Table '$table' error: " . $e->getMessage() . "</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test 3: Test User model
echo "<h2>3. User Model Test:</h2>";
try {
    include_once 'backend/config/database.php';
    include_once 'backend/models/user.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    echo "<p>✅ User model loaded successfully</p>";
    
    // Test login method
    $result = $user->login('testuser', 'password123');
    if ($result) {
        echo "<p>✅ Login method works - found user: " . $result['username'] . "</p>";
    } else {
        echo "<p>❌ Login method failed - user not found</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ User model test failed: " . $e->getMessage() . "</p>";
}

// Test 4: Test API endpoints directly
echo "<h2>4. API Endpoint Test:</h2>";

// Test login API
$loginData = json_encode(['username' => 'testuser', 'password' => 'password123']);
$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => $loginData
    ]
]);

$loginUrl = 'http://localhost/sdrc/backend/api/auth/login.php';
$response = @file_get_contents($loginUrl, false, $context);

if ($response !== false) {
    echo "<p>✅ Login API accessible</p>";
    echo "<p>Response: " . htmlspecialchars($response) . "</p>";
} else {
    echo "<p>❌ Login API not accessible</p>";
    $error = error_get_last();
    if ($error) {
        echo "<p>Error: " . $error['message'] . "</p>";
    }
}

echo "<h2>5. Frontend Test:</h2>";
echo "<p><a href='frontend/login.html' target='_blank'>Open Login Page</a></p>";
echo "<p><a href='frontend/index.html' target='_blank'>Open Homepage</a></p>";

echo "<h2>6. Debug Info:</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Directory: " . getcwd() . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
?>
