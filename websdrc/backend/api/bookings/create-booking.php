<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

include_once '../../config/database.php';
include_once '../../models/booking.php';

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { 
    http_response_code(400); 
    echo json_encode(['message'=>'Invalid JSON']); 
    exit; 
}

$required = ['customer_id','room_id','check_in_date','check_out_date','total_amount'];
foreach ($required as $f) { 
    if (empty($data[$f])) { 
        http_response_code(400); 
        echo json_encode(['message'=>"Missing field: $f"]); 
        exit; 
    } 
}

try {
    // Ensure room availability
    if (!$booking->isRoomAvailable((int)$data['room_id'], $data['check_in_date'], $data['check_out_date'])) {
        http_response_code(409);
        echo json_encode(['message'=>'Room not available for selected dates']);
        exit;
    }

    $id = $booking->create(
        (int)$data['customer_id'], 
        (int)$data['room_id'], 
        $data['check_in_date'], 
        $data['check_out_date'], 
        (float)$data['total_amount'], 
        $data['payment_method'] ?? 'pending', 
        $data['special_requests'] ?? null
    );

    if ($id) {
        http_response_code(201);
        echo json_encode(['message'=>'Booking created successfully','booking_id'=>$id]);
    } else {
        http_response_code(500);
        echo json_encode(['message'=>'Failed to create booking']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['message'=>'Database error: ' . $e->getMessage()]);
}
?>

