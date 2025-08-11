<?php
include_once 'backend/config/database.php';
include_once 'backend/models/user.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Sample user data
$sampleUser = [
    'username' => 'testuser',
    'email' => 'test@example.com',
    'password' => 'password123',
    'full_name' => 'Test User',
    'phone' => '0123456789',
    'address' => '123 Test Street, Test City',
    'role' => 'customer'
];

echo "<h1>Creating Sample User...</h1>";

try {
    // Check if user already exists
    $existingUser = $user->login($sampleUser['username'], $sampleUser['password']);
    if ($existingUser) {
        echo "<p>✅ User already exists: {$sampleUser['full_name']}</p>";
        echo "<p>User ID: {$existingUser['id']}</p>";
    } else {
        // Create new user
        $user->username = $sampleUser['username'];
        $user->email = $sampleUser['email'];
        $user->password = $sampleUser['password'];
        $user->full_name = $sampleUser['full_name'];
        $user->phone = $sampleUser['phone'];
        $user->address = $sampleUser['address'];
        $user->role = $sampleUser['role'];

        if ($user->create()) {
            echo "<p>✅ Created user: {$sampleUser['full_name']}</p>";
        } else {
            echo "<p>❌ Failed to create user</p>";
        }
    }
} catch (Exception $e) {
    echo "<p>❌ Error creating user: " . $e->getMessage() . "</p>";
}

echo "<h2>Test Credentials:</h2>";
echo "<p><strong>Username:</strong> {$sampleUser['username']}</p>";
echo "<p><strong>Password:</strong> {$sampleUser['password']}</p>";
echo "<p><strong>Email:</strong> {$sampleUser['email']}</p>";

echo "<h2>Next Steps:</h2>";
echo "<p>1. <a href='frontend/login.html'>Go to Login Page</a></p>";
echo "<p>2. Login with the credentials above</p>";
echo "<p>3. <a href='frontend/index.html'>Go to Homepage</a> and click the avatar to see profile panel</p>";
?>
