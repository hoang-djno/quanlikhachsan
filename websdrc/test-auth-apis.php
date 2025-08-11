<?php
// Comprehensive test script for auth APIs
echo "<h1>Testing Authentication APIs</h1>";

// Test data
$testUser = [
    'username' => 'testuser3',
    'email' => 'test3@example.com',
    'password' => 'password123',
    'full_name' => 'Test User 3',
    'phone' => '0123456789',
    'address' => '789 Test Street, Test City',
    'role' => 'customer'
];

echo "<h2>Test User Data:</h2>";
echo "<pre>" . json_encode($testUser, JSON_PRETTY_PRINT) . "</pre>";

// Test database connection
echo "<h2>1. Testing Database Connection:</h2>";
try {
    include_once 'backend/config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    echo "<p>✅ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
    exit;
}

// Test User model
echo "<h2>2. Testing User Model:</h2>";
try {
    include_once 'backend/models/user.php';
    $user = new User($db);
    echo "<p>✅ User model loaded successfully</p>";
} catch (Exception $e) {
    echo "<p>❌ User model failed: " . $e->getMessage() . "</p>";
    exit;
}

// Test Register API
echo "<h2>3. Testing Register API:</h2>";
$registerUrl = 'http://localhost/sdrc/backend/api/auth/register.php';
$registerData = json_encode($testUser);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $registerUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $registerData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($registerData)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

curl_close($ch);

echo "<p><strong>Register HTTP Code:</strong> $httpCode</p>";
echo "<p><strong>Register Response:</strong></p>";
echo "<pre>$body</pre>";

if ($httpCode >= 200 && $httpCode < 300) {
    echo "<p>✅ Register API successful</p>";
} else {
    echo "<p>❌ Register API failed</p>";
}

// Test Login API
echo "<h2>4. Testing Login API:</h2>";
$loginUrl = 'http://localhost/sdrc/backend/api/auth/login.php';
$loginData = json_encode([
    'username' => $testUser['username'],
    'password' => $testUser['password']
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $loginUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $loginData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($loginData)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

curl_close($ch);

echo "<p><strong>Login HTTP Code:</strong> $httpCode</p>";
echo "<p><strong>Login Response:</strong></p>";
echo "<pre>$body</pre>";

if ($httpCode >= 200 && $httpCode < 300) {
    echo "<p>✅ Login API successful</p>";
} else {
    echo "<p>❌ Login API failed</p>";
}

// Test with existing user
echo "<h2>5. Testing Login with Existing User:</h2>";
$existingLoginData = json_encode([
    'username' => 'testuser',
    'password' => 'password123'
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $loginUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $existingLoginData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($existingLoginData)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

curl_close($ch);

echo "<p><strong>Existing User Login HTTP Code:</strong> $httpCode</p>";
echo "<p><strong>Existing User Login Response:</strong></p>";
echo "<pre>$body</pre>";

if ($httpCode >= 200 && $httpCode < 300) {
    echo "<p>✅ Existing user login successful</p>";
} else {
    echo "<p>❌ Existing user login failed</p>";
}

echo "<h2>6. Test Credentials for Frontend:</h2>";
echo "<p><strong>New User:</strong> username: {$testUser['username']}, password: {$testUser['password']}</p>";
echo "<p><strong>Existing User:</strong> username: testuser, password: password123</p>";

echo "<h2>7. Next Steps:</h2>";
echo "<p>1. <a href='frontend/login.html'>Test Login Page</a></p>";
echo "<p>2. <a href='frontend/index.html'>Test Homepage</a></p>";
?>
