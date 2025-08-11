<?php
// Test script for register API
echo "<h1>Testing Register API</h1>";

// Test data
$testData = [
    'username' => 'testuser2',
    'email' => 'test2@example.com',
    'password' => 'password123',
    'full_name' => 'Test User 2',
    'phone' => '0123456789',
    'address' => '456 Test Street, Test City',
    'role' => 'customer'
];

echo "<h2>Test Data:</h2>";
echo "<pre>" . json_encode($testData, JSON_PRETTY_PRINT) . "</pre>";

// Test database connection first
echo "<h2>Testing Database Connection:</h2>";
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
echo "<h2>Testing User Model:</h2>";
try {
    include_once 'backend/models/user.php';
    $user = new User($db);
    echo "<p>✅ User model loaded successfully</p>";
} catch (Exception $e) {
    echo "<p>❌ User model failed: " . $e->getMessage() . "</p>";
    exit;
}

// Test user creation
echo "<h2>Testing User Creation:</h2>";
try {
    $user->username = $testData['username'];
    $user->email = $testData['email'];
    $user->password = $testData['password'];
    $user->full_name = $testData['full_name'];
    $user->phone = $testData['phone'];
    $user->address = $testData['address'];
    $user->role = $testData['role'];

    $result = $user->create();
    if ($result) {
        echo "<p>✅ User created successfully</p>";
    } else {
        echo "<p>❌ User creation failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ User creation error: " . $e->getMessage() . "</p>";
}

// Test API endpoint
echo "<h2>Testing API Endpoint:</h2>";
$url = 'http://localhost/sdrc/backend/api/auth/register.php';
$data = json_encode($testData);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($data)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$headers = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);

curl_close($ch);

echo "<p><strong>HTTP Code:</strong> $httpCode</p>";
echo "<p><strong>Headers:</strong></p>";
echo "<pre>$headers</pre>";
echo "<p><strong>Response Body:</strong></p>";
echo "<pre>$body</pre>";

if ($httpCode >= 200 && $httpCode < 300) {
    echo "<p>✅ API test successful</p>";
} else {
    echo "<p>❌ API test failed</p>";
}
?>
