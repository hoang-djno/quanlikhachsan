<?php
echo "<h1>Database Constraints Check</h1>";

// Connect to database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ Database connected</p>";
} catch (Exception $e) {
    echo "<p>❌ Database failed: " . $e->getMessage() . "</p>";
    exit;
}

// Check users table structure
echo "<h2>1. Users Table Structure:</h2>";
try {
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . $col['Default'] . "</td>";
        echo "<td>" . $col['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<p>❌ Failed to get table structure: " . $e->getMessage() . "</p>";
}

// Check existing users
echo "<h2>2. Existing Users:</h2>";
try {
    $stmt = $pdo->query("SELECT username, email, role FROM users ORDER BY id DESC LIMIT 10");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($users) > 0) {
        echo "<p>Recent users:</p>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Username</th><th>Email</th><th>Role</th></tr>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Failed to get users: " . $e->getMessage() . "</p>";
}

// Check for duplicate usernames
echo "<h2>3. Check for Duplicate Usernames:</h2>";
try {
    $stmt = $pdo->query("SELECT username, COUNT(*) as count FROM users GROUP BY username HAVING COUNT(*) > 1");
    $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($duplicates) > 0) {
        echo "<p>❌ Duplicate usernames found:</p>";
        foreach ($duplicates as $dup) {
            echo "<p>- " . $dup['username'] . " (count: " . $dup['count'] . ")</p>";
        }
    } else {
        echo "<p>✅ No duplicate usernames</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Failed to check duplicates: " . $e->getMessage() . "</p>";
}

// Check for duplicate emails
echo "<h2>4. Check for Duplicate Emails:</h2>";
try {
    $stmt = $pdo->query("SELECT email, COUNT(*) as count FROM users GROUP BY email HAVING COUNT(*) > 1");
    $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($duplicates) > 0) {
        echo "<p>❌ Duplicate emails found:</p>";
        foreach ($duplicates as $dup) {
            echo "<p>- " . $dup['email'] . " (count: " . $dup['count'] . ")</p>";
        }
    } else {
        echo "<p>✅ No duplicate emails</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Failed to check duplicates: " . $e->getMessage() . "</p>";
}

// Test user creation with unique data
echo "<h2>5. Test User Creation:</h2>";
try {
    include_once 'backend/config/database.php';
    include_once 'backend/models/user.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    // Generate unique username and email
    $timestamp = time();
    $user->username = 'testuser_' . $timestamp;
    $user->email = 'test_' . $timestamp . '@example.com';
    $user->password = 'password123';
    $user->full_name = 'Test User ' . $timestamp;
    $user->phone = '0123456789';
    $user->address = 'Test Address';
    $user->role = 'customer';
    
    echo "<p>Testing with unique data:</p>";
    echo "<p>Username: " . $user->username . "</p>";
    echo "<p>Email: " . $user->email . "</p>";
    
    $result = $user->create();
    if ($result) {
        echo "<p>✅ User created successfully</p>";
    } else {
        echo "<p>❌ User creation failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ User creation test failed: " . $e->getMessage() . "</p>";
    echo "<p>Error code: " . $e->getCode() . "</p>";
    
    // Check if it's a duplicate key error
    if ($e->getCode() == 23000) {
        echo "<p>This is a duplicate key error. Check if username or email already exists.</p>";
    }
}

// Show table constraints
echo "<h2>6. Table Constraints:</h2>";
try {
    $stmt = $pdo->query("SHOW CREATE TABLE users");
    $createTable = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<pre>" . htmlspecialchars($createTable['Create Table']) . "</pre>";
} catch (Exception $e) {
    echo "<p>❌ Failed to get table constraints: " . $e->getMessage() . "</p>";
}

echo "<h2>7. Next Steps:</h2>";
echo "<p><a href='frontend/login.html'>Test Login Page</a></p>";
echo "<p><a href='setup-database.php'>Recreate Database</a></p>";
?>
