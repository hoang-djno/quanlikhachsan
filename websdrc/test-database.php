<?php
echo "<h1>Database Connection Test</h1>";

// Test 1: Basic mysqli connection
echo "<h2>1. Testing mysqli connection:</h2>";
try {
    $mysqli = new mysqli('localhost', 'root', '', 'quanlikhachsan');
    
    if ($mysqli->connect_error) {
        echo "<p>❌ mysqli connection failed: " . $mysqli->connect_error . "</p>";
    } else {
        echo "<p>✅ mysqli connection successful</p>";
        
        // Test query
        $result = $mysqli->query("SELECT COUNT(*) as count FROM users");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "<p>✅ Users table exists with {$row['count']} records</p>";
        } else {
            echo "<p>❌ Users table query failed: " . $mysqli->error . "</p>";
        }
        
        $mysqli->close();
    }
} catch (Exception $e) {
    echo "<p>❌ mysqli exception: " . $e->getMessage() . "</p>";
}

// Test 2: PDO connection
echo "<h2>2. Testing PDO connection:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=quanlikhachsan;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ PDO connection successful</p>";
    
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>✅ Users table exists with {$row['count']} records</p>";
    
} catch (Exception $e) {
    echo "<p>❌ PDO connection failed: " . $e->getMessage() . "</p>";
}

// Test 3: Database class
echo "<h2>3. Testing Database class:</h2>";
try {
    include_once 'backend/config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    echo "<p>✅ Database class connection successful</p>";
    
    // Test query
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>✅ Users table exists with {$row['count']} records</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Database class failed: " . $e->getMessage() . "</p>";
}

// Test 4: Check if database exists
echo "<h2>4. Checking database existence:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SHOW DATABASES LIKE 'quanlikhachsan'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Database 'quanlikhachsan' exists</p>";
    } else {
        echo "<p>❌ Database 'quanlikhachsan' does not exist</p>";
        echo "<p>Available databases:</p>";
        $stmt = $pdo->query("SHOW DATABASES");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<p>- " . $row['Database'] . "</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database check failed: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Next Steps:</h2>";
echo "<p><a href='setup-database.php'>Run Database Setup</a></p>";
echo "<p><a href='test-auth-apis.php'>Test Auth APIs</a></p>";
echo "<p><a href='frontend/login.html'>Test Login Page</a></p>";
?>
