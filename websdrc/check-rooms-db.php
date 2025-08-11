<?php
echo "<h1>Database Rooms Check</h1>";

try {
    include_once 'backend/config/database.php';
    include_once 'backend/models/rom.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $room = new Room($db);
    
    // Get all rooms
    $rooms = $room->getAllRooms();
    echo "<p>✅ Database connection successful</p>";
    echo "<p>Found " . count($rooms) . " rooms in database</p>";
    
    if (count($rooms) == 0) {
        echo "<h2>No rooms found. Adding sample rooms...</h2>";
        
        // Add sample rooms
        $sampleRooms = [
            [
                'room_number' => 'Deluxe Ocean View 101',
                'room_type' => 'deluxe',
                'capacity' => 2,
                'price' => 199.00,
                'description' => 'Spacious deluxe room with stunning ocean views, private balcony, and premium amenities.',
                'amenities' => ['wifi', 'ac', 'tv', 'minibar', 'balcony', 'safe'],
                'status' => 'available',
                'image' => 'https://images.unsplash.com/photo-1566669437685-d1c82f5d0e3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
            ],
            [
                'room_number' => 'Executive Suite 201',
                'room_type' => 'suite',
                'capacity' => 4,
                'price' => 299.00,
                'description' => 'Luxurious executive suite with separate living area, dining space, and city views.',
                'amenities' => ['wifi', 'ac', 'tv', 'minibar', 'jacuzzi', 'safe'],
                'status' => 'available',
                'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
            ],
            [
                'room_number' => 'Presidential Suite 301',
                'room_type' => 'presidential',
                'capacity' => 6,
                'price' => 499.00,
                'description' => 'Ultimate luxury presidential suite with butler service, panoramic views, and exclusive amenities.',
                'amenities' => ['wifi', 'ac', 'tv', 'minibar', 'jacuzzi', 'balcony', 'safe'],
                'status' => 'available',
                'image' => 'https://images.unsplash.com/photo-1582719471387-6894695c6de4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
            ]
        ];
        
        foreach ($sampleRooms as $roomData) {
            try {
                $roomId = $room->createRoom($roomData);
                echo "<p>✅ Added room: " . $roomData['room_number'] . " (ID: $roomId)</p>";
            } catch (Exception $e) {
                echo "<p>❌ Failed to add room " . $roomData['room_number'] . ": " . $e->getMessage() . "</p>";
            }
        }
        
        // Get rooms again
        $rooms = $room->getAllRooms();
        echo "<p>Now found " . count($rooms) . " rooms in database</p>";
    }
    
    if (count($rooms) > 0) {
        echo "<h2>Current Rooms:</h2>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Room Number</th><th>Type</th><th>Price</th><th>Status</th><th>Capacity</th></tr>";
        foreach ($rooms as $room) {
            echo "<tr>";
            echo "<td>" . ($room['id'] ?? 'N/A') . "</td>";
            echo "<td>" . ($room['room_number'] ?? 'N/A') . "</td>";
            echo "<td>" . ($room['room_type'] ?? 'N/A') . "</td>";
            echo "<td>" . ($room['price'] ?? 'N/A') . "</td>";
            echo "<td>" . ($room['status'] ?? 'N/A') . "</td>";
            echo "<td>" . ($room['capacity'] ?? 'N/A') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database Error: " . $e->getMessage() . "</p>";
    echo "<p>Error trace: " . $e->getTraceAsString() . "</p>";
}

echo "<h2>Next Steps:</h2>";
echo "<p><a href='frontend/index.html' target='_blank'>Test Index Page</a></p>";
echo "<p><a href='frontend/admin/quanliphong.html' target='_blank'>Test Admin Room Management</a></p>";
echo "<p><a href='test-api-direct.php' target='_blank'>Test API Directly</a></p>";
?>
