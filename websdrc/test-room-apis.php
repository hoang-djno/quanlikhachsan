<?php
echo "<h1>Room APIs Test</h1>";

// Test 1: Check if API files exist
echo "<h2>1. API Files Check:</h2>";
$apiFiles = [
    'backend/api/room/get-room.php',
    'backend/api/room/add-room.php',
    'backend/models/rom.php'
];

foreach ($apiFiles as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists</p>";
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 2: Test Get Rooms API
echo "<h2>2. Get Rooms API Test:</h2>";
try {
    $url = 'http://localhost/sdrc/backend/api/room/get-room.php';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false) {
        echo "<p>✅ Get Rooms API successful (HTTP $httpCode)</p>";
        $data = json_decode($response, true);
        if ($data && isset($data['rooms'])) {
            echo "<p>✅ Found " . count($data['rooms']) . " rooms in database</p>";
            if (count($data['rooms']) > 0) {
                echo "<h3>Current Rooms:</h3>";
                echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr><th>ID</th><th>Room Number</th><th>Type</th><th>Price</th><th>Status</th><th>Created</th></tr>";
                foreach ($data['rooms'] as $room) {
                    echo "<tr>";
                    echo "<td>" . ($room['id'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['room_number'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['room_type'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['price'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['status'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['created_at'] ?? 'N/A') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>⚠️ No rooms found in database</p>";
            }
        } else {
            echo "<p>❌ Invalid JSON response</p>";
            echo "<p>Response: " . htmlspecialchars(substr($response, 0, 500)) . "</p>";
        }
    } else {
        echo "<p>❌ Get Rooms API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Test Add Room API
echo "<h2>3. Add Room API Test:</h2>";
try {
    $testRoomData = [
        'room_number' => 'Test Room ' . date('Y-m-d H:i:s'),
        'room_type' => 'test',
        'capacity' => 2,
        'price' => 150.00,
        'description' => 'Test room for debugging',
        'amenities' => ['wifi', 'ac', 'tv'],
        'status' => 'available',
        'image' => 'https://images.unsplash.com/photo-1566669437685-d1c82f5d0e3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ];
    
    $url = 'http://localhost/sdrc/backend/api/room/add-room.php';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testRoomData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($testRoomData))
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false) {
        echo "<p>✅ Add Room API response (HTTP $httpCode)</p>";
        $data = json_decode($response, true);
        if ($data) {
            echo "<p>Response: " . json_encode($data, JSON_PRETTY_PRINT) . "</p>";
            if (isset($data['room_id'])) {
                echo "<p>✅ Room added successfully with ID: " . $data['room_id'] . "</p>";
            }
        } else {
            echo "<p>❌ Invalid JSON response</p>";
            echo "<p>Response: " . htmlspecialchars(substr($response, 0, 500)) . "</p>";
        }
    } else {
        echo "<p>❌ Add Room API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 4: Check database directly
echo "<h2>4. Direct Database Check:</h2>";
try {
    include_once 'backend/config/database.php';
    include_once 'backend/models/rom.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $room = new Room($db);
    
    $rooms = $room->getAllRooms();
    echo "<p>✅ Direct database query successful</p>";
    echo "<p>Found " . count($rooms) . " rooms in database</p>";
    
    if (count($rooms) > 0) {
        echo "<h3>Latest Room:</h3>";
        $latestRoom = $rooms[0]; // First room (ordered by ID DESC)
        echo "<ul>";
        foreach ($latestRoom as $key => $value) {
            if (is_array($value)) {
                echo "<li><strong>$key:</strong> " . implode(', ', $value) . "</li>";
            } else {
                echo "<li><strong>$key:</strong> " . ($value ?? 'NULL') . "</li>";
            }
        }
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database Error: " . $e->getMessage() . "</p>";
}

// Test 5: Check if index.html loads rooms correctly
echo "<h2>5. Frontend Integration Test:</h2>";
echo "<p><a href='frontend/index.html' target='_blank'>Open Index Page</a></p>";
echo "<p><a href='frontend/admin/quanliphong.html' target='_blank'>Open Admin Room Management</a></p>";
echo "<p><a href='frontend/room-list.html' target='_blank'>Open Room List Page</a></p>";

echo "<h2>6. Debugging Steps:</h2>";
echo "<ol>";
echo "<li>Check if rooms are being added to database (Test 3)</li>";
echo "<li>Check if rooms are being retrieved from database (Test 2)</li>";
echo "<li>Check if frontend JavaScript is calling the correct API</li>";
echo "<li>Check browser console for JavaScript errors</li>";
echo "<li>Check if the room rendering function is working correctly</li>";
echo "</ol>";

echo "<h2>7. Common Issues:</h2>";
echo "<ul>";
echo "<li><strong>Form field names mismatch:</strong> Check if form field names in HTML match the expected names in JavaScript</li>";
echo "<li><strong>API endpoint issues:</strong> Verify the API endpoints are accessible</li>";
echo "<li><strong>Database connection:</strong> Ensure database is running and accessible</li>";
echo "<li><strong>JavaScript errors:</strong> Check browser console for errors</li>";
echo "<li><strong>CORS issues:</strong> Check if CORS headers are properly set</li>";
echo "</ul>";
?>
