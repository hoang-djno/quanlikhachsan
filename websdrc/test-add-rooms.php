<?php
include_once 'backend/config/database.php';
include_once 'backend/models/rom.php';

$database = new Database();
$db = $database->getConnection();
$room = new Room($db);

// Sample rooms data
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

echo "<h1>Adding Sample Rooms...</h1>";

foreach ($sampleRooms as $roomData) {
    try {
        $id = $room->createRoom($roomData);
        if ($id) {
            echo "<p>✅ Added room: {$roomData['room_number']} (ID: $id)</p>";
        } else {
            echo "<p>❌ Failed to add room: {$roomData['room_number']}</p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Error adding room {$roomData['room_number']}: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>Done! You can now <a href='frontend/index.html'>test the booking system</a></h2>";
?>

