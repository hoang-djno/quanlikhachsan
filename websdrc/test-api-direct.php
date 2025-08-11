<?php
echo "<h1>Direct API Test</h1>";

// Test 1: Check if the API file exists and is accessible
echo "<h2>1. API File Check:</h2>";
$apiFile = 'backend/api/room/get-room.php';
if (file_exists($apiFile)) {
    echo "<p>✅ API file exists: $apiFile</p>";
} else {
    echo "<p>❌ API file missing: $apiFile</p>";
}

// Test 2: Test the API directly
echo "<h2>2. Direct API Test:</h2>";
try {
    // Include the API file directly
    ob_start();
    include $apiFile;
    $output = ob_get_clean();
    
    echo "<p>✅ API executed successfully</p>";
    echo "<h3>API Response:</h3>";
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
    
    // Try to decode JSON
    $data = json_decode($output, true);
    if ($data) {
        echo "<p>✅ Valid JSON response</p>";
        if (isset($data['rooms'])) {
            echo "<p>✅ Found " . count($data['rooms']) . " rooms</p>";
        } else {
            echo "<p>⚠️ No 'rooms' key in response</p>";
        }
    } else {
        echo "<p>❌ Invalid JSON response</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error executing API: " . $e->getMessage() . "</p>";
}

// Test 3: Check database connection
echo "<h2>3. Database Connection Test:</h2>";
try {
    include_once 'backend/config/database.php';
    include_once 'backend/models/rom.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $room = new Room($db);
    
    $rooms = $room->getAllRooms();
    echo "<p>✅ Database connection successful</p>";
    echo "<p>✅ Found " . count($rooms) . " rooms in database</p>";
    
    if (count($rooms) > 0) {
        echo "<h3>Sample Room:</h3>";
        echo "<pre>" . print_r($rooms[0], true) . "</pre>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database Error: " . $e->getMessage() . "</p>";
}

// Test 4: Check URL paths
echo "<h2>4. URL Path Test:</h2>";
echo "<p><a href='backend/api/room/get-room.php' target='_blank'>Test API via relative path</a></p>";
echo "<p><a href='/sdrc/backend/api/room/get-room.php' target='_blank'>Test API via absolute path</a></p>";

echo "<h2>5. Debugging Information:</h2>";
echo "<ul>";
echo "<li><strong>Current Directory:</strong> " . __DIR__ . "</li>";
echo "<li><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</li>";
echo "<li><strong>Script Name:</strong> " . $_SERVER['SCRIPT_NAME'] . "</li>";
echo "<li><strong>Request URI:</strong> " . $_SERVER['REQUEST_URI'] . "</li>";
echo "</ul>";
?>

