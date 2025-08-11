<?php
echo "<h1>Direct Login API Test</h1>";

// Test 1: Test the API file directly
echo "<h2>1. Testing API File Directly:</h2>";

// Simulate POST data
$_SERVER['REQUEST_METHOD'] = 'POST';
$postData = json_encode([
    'username' => 'testuser',
    'password' => 'password123'
]);

// Capture output
ob_start();

// Include the API file
try {
    include 'backend/api/auth/login.php';
    $output = ob_get_clean();
    
    echo "<p>✅ API file executed successfully</p>";
    echo "<p><strong>Output:</strong></p>";
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<p>❌ API file execution failed: " . $e->getMessage() . "</p>";
}

// Test 2: Test with different credentials
echo "<h2>2. Testing with Different Credentials:</h2>";

$testCases = [
    ['username' => 'testuser', 'password' => 'password123'],
    ['username' => 'admin', 'password' => 'admin123'],
    ['username' => 'nonexistent', 'password' => 'password123']
];

foreach ($testCases as $i => $credentials) {
    echo "<h3>Test Case " . ($i + 1) . ":</h3>";
    echo "<p>Username: " . $credentials['username'] . "</p>";
    
    // Reset
    ob_start();
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $postData = json_encode($credentials);
    
    try {
        include 'backend/api/auth/login.php';
        $output = ob_get_clean();
        
        echo "<p><strong>Response:</strong></p>";
        echo "<pre>" . htmlspecialchars($output) . "</pre>";
        
    } catch (Exception $e) {
        ob_end_clean();
        echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    }
}

// Test 3: Check database directly
echo "<h2>3. Database Check:</h2>";
try {
    include_once 'backend/config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->query("SELECT username, email, role FROM users LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>Available users in database:</p>";
    foreach ($users as $user) {
        echo "<p>- " . $user['username'] . " (" . $user['email'] . ") - " . $user['role'] . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database check failed: " . $e->getMessage() . "</p>";
}

echo "<h2>4. Next Steps:</h2>";
echo "<p><a href='frontend/login.html'>Test Login Page</a></p>";
echo "<p><a href='debug-api.php'>Run Full Debug</a></p>";
?>
