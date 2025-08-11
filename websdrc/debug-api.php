<?php
echo "<h1>API Debug Test</h1>";

// Test 1: Check if API files exist and are accessible
echo "<h2>1. API File Check:</h2>";
$apiFiles = [
    'backend/api/auth/login.php',
    'backend/api/auth/register.php'
];

foreach ($apiFiles as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists</p>";
        
        // Check file permissions
        $perms = fileperms($file);
        $perms = substr(sprintf('%o', $perms), -4);
        echo "<p>   Permissions: $perms</p>";
        
        // Check file size
        $size = filesize($file);
        echo "<p>   Size: $size bytes</p>";
        
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 2: Check if we can include the files
echo "<h2>2. File Include Test:</h2>";
try {
    include_once 'backend/config/database.php';
    echo "<p>✅ database.php included successfully</p>";
} catch (Exception $e) {
    echo "<p>❌ database.php include failed: " . $e->getMessage() . "</p>";
}

try {
    include_once 'backend/models/user.php';
    echo "<p>✅ user.php included successfully</p>";
} catch (Exception $e) {
    echo "<p>❌ user.php include failed: " . $e->getMessage() . "</p>";
}

// Test 3: Test database connection
echo "<h2>3. Database Connection Test:</h2>";
try {
    $database = new Database();
    $db = $database->getConnection();
    echo "<p>✅ Database connection successful</p>";
    
    // Test a simple query
    $stmt = $db->query("SELECT 1 as test");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>✅ Database query test successful: " . $result['test'] . "</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test 4: Test User model directly
echo "<h2>4. User Model Test:</h2>";
try {
    $user = new User($db);
    echo "<p>✅ User model created successfully</p>";
    
    // Test login method
    $result = $user->login('testuser', 'password123');
    if ($result) {
        echo "<p>✅ Login method works - User found: " . $result['username'] . "</p>";
    } else {
        echo "<p>❌ Login method failed - User not found</p>";
        
        // Check if user exists
        $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE username = 'testuser'");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "<p>   Users with username 'testuser': $count</p>";
        
        // Show all users
        $stmt = $db->query("SELECT username, email FROM users LIMIT 5");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<p>   Available users:</p>";
        foreach ($users as $u) {
            echo "<p>     - " . $u['username'] . " (" . $u['email'] . ")</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ User model test failed: " . $e->getMessage() . "</p>";
}

// Test 5: Test API endpoints with curl
echo "<h2>5. API Endpoint Test with cURL:</h2>";

// Test login API
$loginData = json_encode(['username' => 'testuser', 'password' => 'password123']);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/sdrc/backend/api/auth/login.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $loginData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($loginData)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "<p>❌ cURL error: $error</p>";
} else {
    echo "<p>✅ cURL request successful</p>";
    echo "<p>HTTP Code: $httpCode</p>";
    
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    
    echo "<p><strong>Response Headers:</strong></p>";
    echo "<pre>" . htmlspecialchars($headers) . "</pre>";
    
    echo "<p><strong>Response Body:</strong></p>";
    echo "<pre>" . htmlspecialchars($body) . "</pre>";
}

// Test 6: Test API with file_get_contents
echo "<h2>6. API Test with file_get_contents:</h2>";
$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => 'Content-Type: application/json',
        'content' => $loginData,
        'timeout' => 10
    ]
]);

$response = @file_get_contents('http://localhost/sdrc/backend/api/auth/login.php', false, $context);

if ($response === false) {
    echo "<p>❌ file_get_contents failed</p>";
    $error = error_get_last();
    if ($error) {
        echo "<p>Error: " . $error['message'] . "</p>";
    }
} else {
    echo "<p>✅ file_get_contents successful</p>";
    echo "<p>Response: " . htmlspecialchars($response) . "</p>";
}

// Test 7: Check PHP error log
echo "<h2>7. PHP Error Log Check:</h2>";
$errorLog = ini_get('error_log');
if ($errorLog && file_exists($errorLog)) {
    echo "<p>Error log file: $errorLog</p>";
    $logContent = file_get_contents($errorLog);
    if (strlen($logContent) > 0) {
        echo "<p>Recent errors:</p>";
        echo "<pre>" . htmlspecialchars(substr($logContent, -1000)) . "</pre>";
    } else {
        echo "<p>No recent errors in log</p>";
    }
} else {
    echo "<p>No error log file found</p>";
}

echo "<h2>8. Next Steps:</h2>";
echo "<p><a href='test-fetch.html'>Test Fetch API</a></p>";
echo "<p><a href='frontend/login.html'>Test Login Page</a></p>";
echo "<p><a href='setup-database.php'>Setup Database</a></p>";
?>
