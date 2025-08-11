<?php
echo "<h1>Simple Register Test</h1>";

// Step 1: Test database connection
echo "<h2>Step 1: Database Connection</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ Database connected</p>";
} catch (Exception $e) {
    echo "<p>❌ Database failed: " . $e->getMessage() . "</p>";
    exit;
}

// Step 2: Test User model
echo "<h2>Step 2: User Model Test</h2>";
try {
    include_once 'backend/config/database.php';
    include_once 'backend/models/user.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    echo "<p>✅ User model created</p>";
    
    // Test user creation
    $user->username = 'testuser7';
    $user->email = 'test7@example.com';
    $user->password = 'password123';
    $user->full_name = 'Test User 7';
    $user->phone = '0123456789';
    $user->address = 'Test Address';
    $user->role = 'customer';
    
    $result = $user->create();
    if ($result) {
        echo "<p>✅ User created successfully</p>";
    } else {
        echo "<p>❌ User creation failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ User model test failed: " . $e->getMessage() . "</p>";
    echo "<p>Error trace: " . $e->getTraceAsString() . "</p>";
}

// Step 3: Test register API
echo "<h2>Step 3: Register API Test</h2>";

// Simulate POST request
$_SERVER['REQUEST_METHOD'] = 'POST';

// Set the input data
$inputData = [
    'username' => 'testuser8',
    'email' => 'test8@example.com',
    'password' => 'password123',
    'full_name' => 'Test User 8',
    'phone' => '0123456789',
    'address' => 'Test Address',
    'role' => 'customer'
];

// Simulate php://input
$input = json_encode($inputData);

echo "<p>Testing with data: " . json_encode($inputData) . "</p>";

// Capture output
ob_start();

try {
    include 'backend/api/auth/register.php';
    $output = ob_get_clean();
    
    echo "<p>✅ Register API executed</p>";
    echo "<p>Output: " . htmlspecialchars($output) . "</p>";
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<p>❌ Register API failed: " . $e->getMessage() . "</p>";
    echo "<p>Error trace: " . $e->getTraceAsString() . "</p>";
}

// Step 4: Check results
echo "<h2>Step 4: Check Results</h2>";
try {
    $stmt = $pdo->query("SELECT username, email, role FROM users WHERE username IN ('testuser7', 'testuser8') ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>Recent test users:</p>";
    foreach ($users as $user) {
        echo "<p>- " . $user['username'] . " (" . $user['email'] . ") - " . $user['role'] . "</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Check results failed: " . $e->getMessage() . "</p>";
}

echo "<h2>Next Steps:</h2>";
echo "<p><a href='frontend/login.html'>Test Login Page</a></p>";
?>
