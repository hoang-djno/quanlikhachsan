<?php
echo "<h1>Test Add Room and Display</h1>";

// Test 1: Add a room via API
echo "<h2>1. Adding Test Room via API:</h2>";
try {
    $testRoomData = [
        'room_number' => 'Test Room ' . date('Y-m-d H:i:s'),
        'room_type' => 'deluxe',
        'capacity' => 2,
        'price' => 199.00,
        'description' => 'Test room for debugging - added via API',
        'amenities' => ['wifi', 'ac', 'tv', 'balcony'],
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
                $addedRoomId = $data['room_id'];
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

// Test 2: Verify room appears in database
echo "<h2>2. Verifying Room in Database:</h2>";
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
            
            // Check if our test room is there
            $testRoomFound = false;
            foreach ($data['rooms'] as $room) {
                if (strpos($room['room_number'], 'Test Room') !== false) {
                    $testRoomFound = true;
                    echo "<p>✅ Test room found: " . $room['room_number'] . " (ID: " . $room['id'] . ")</p>";
                    break;
                }
            }
            
            if (!$testRoomFound) {
                echo "<p>⚠️ Test room not found in database</p>";
            }
            
            // Show latest rooms
            if (count($data['rooms']) > 0) {
                echo "<h3>Latest 3 Rooms:</h3>";
                echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr><th>ID</th><th>Room Number</th><th>Type</th><th>Price</th><th>Status</th></tr>";
                $latestRooms = array_slice($data['rooms'], 0, 3);
                foreach ($latestRooms as $room) {
                    echo "<tr>";
                    echo "<td>" . ($room['id'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['room_number'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['room_type'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['price'] ?? 'N/A') . "</td>";
                    echo "<td>" . ($room['status'] ?? 'N/A') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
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

// Test 3: Check if room appears on frontend
echo "<h2>3. Frontend Integration Test:</h2>";
echo "<p><a href='frontend/index.html' target='_blank'>Open Index Page (should show rooms)</a></p>";
echo "<p><a href='frontend/room-list.html' target='_blank'>Open Room List Page</a></p>";
echo "<p><a href='frontend/admin/quanliphong.html' target='_blank'>Open Admin Room Management</a></p>";

echo "<h2>4. Debugging Information:</h2>";
echo "<ul>";
echo "<li><strong>Form Field Names:</strong> The form now uses correct field names (room_number, room_type, price, capacity, status, description)</li>";
echo "<li><strong>Amenities:</strong> Checkboxes are properly handled as arrays</li>";
echo "<li><strong>API Endpoints:</strong> add-room.php and get-room.php should be working</li>";
echo "<li><strong>JavaScript:</strong> rooms.js handles form submission and room rendering</li>";
echo "<li><strong>Database:</strong> Rooms should be stored in the 'rooms' table</li>";
echo "</ul>";

echo "<h2>5. Next Steps:</h2>";
echo "<ol>";
echo "<li>Try adding a room through the admin interface</li>";
echo "<li>Check if the room appears in the room list</li>";
echo "<li>Check if the room appears on the index page</li>";
echo "<li>Check browser console for any JavaScript errors</li>";
echo "</ol>";
?>
