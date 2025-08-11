<?php
echo "<h1>Test Both APIs</h1>";

// Test 1: Check database connection
echo "<h2>1. Database Connection:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ Database connected</p>";
} catch (Exception $e) {
    echo "<p>❌ Database failed: " . $e->getMessage() . "</p>";
    exit;
}

// Test 2: Test Register API
echo "<h2>2. Test Register API:</h2>";
$registerData = [
    'username' => 'testuser5',
    'email' => 'test5@example.com',
    'password' => 'password123',
    'full_name' => 'Test User 5',
    'phone' => '0123456789',
    'address' => 'Test Address',
    'role' => 'customer'
];

echo "<p>Registering user: " . $registerData['username'] . "</p>";

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$input = json_encode($registerData);

ob_start();
include 'backend/api/auth/register.php';
$output = ob_get_clean();

echo "<p>Register Response: " . htmlspecialchars($output) . "</p>";

// Test 3: Test Login API
echo "<h2>3. Test Login API:</h2>";
$loginData = [
    'username' => $registerData['username'],
    'password' => $registerData['password']
];

echo "<p>Logging in with: " . $loginData['username'] . "</p>";

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$input = json_encode($loginData);

ob_start();
include 'backend/api/auth/login.php';
$output = ob_get_clean();

echo "<p>Login Response: " . htmlspecialchars($output) . "</p>";

// Test 4: Test with existing user
echo "<h2>4. Test with Existing User:</h2>";
$existingLoginData = [
    'username' => 'testuser',
    'password' => 'password123'
];

echo "<p>Logging in with existing user: " . $existingLoginData['username'] . "</p>";

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$input = json_encode($existingLoginData);

ob_start();
include 'backend/api/auth/login.php';
$output = ob_get_clean();

echo "<p>Existing User Login Response: " . htmlspecialchars($output) . "</p>";

// Test 5: Check users in database
echo "<h2>5. Users in Database:</h2>";
try {
    $stmt = $pdo->query("SELECT username, email, role FROM users ORDER BY id DESC LIMIT 5");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>Recent users:</p>";
    foreach ($users as $user) {
        echo "<p>- " . $user['username'] . " (" . $user['email'] . ") - " . $user['role'] . "</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Failed to get users: " . $e->getMessage() . "</p>";
}

echo "<h2>6. Test Credentials:</h2>";
echo "<p><strong>New User:</strong> username: {$registerData['username']}, password: {$registerData['password']}</p>";
echo "<p><strong>Existing User:</strong> username: testuser, password: password123</p>";

echo "<h2>7. Next Steps:</h2>";
echo "<p><a href='frontend/login.html'>Test Login Page</a></p>";
echo "<p><a href='test-fetch.html'>Test Fetch API</a></p>";
?>
