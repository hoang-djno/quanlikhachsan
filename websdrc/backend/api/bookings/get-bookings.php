<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    include_once __DIR__ . '/../../config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    // Get all bookings with user and room information
    $query = "SELECT 
                b.id,
                b.user_id,
                b.room_id,
                b.check_in_date,
                b.check_out_date,
                b.guest_count,
                b.total_amount,
                b.status,
                b.created_at,
                u.full_name as guest_name,
                u.email as guest_email,
                u.phone as guest_phone,
                r.name as room_name,
                r.type as room_type,
                r.price_per_night
              FROM bookings b
              LEFT JOIN users u ON b.user_id = u.id
              LEFT JOIN rooms r ON b.room_id = r.id
              ORDER BY b.created_at DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format dates and add additional info
    foreach ($bookings as &$booking) {
        $booking['created_at'] = date('Y-m-d H:i:s', strtotime($booking['created_at']));
        $booking['check_in_date'] = date('Y-m-d', strtotime($booking['check_in_date']));
        $booking['check_out_date'] = date('Y-m-d', strtotime($booking['check_out_date']));
        $booking['nights'] = (strtotime($booking['check_out_date']) - strtotime($booking['check_in_date'])) / (60 * 60 * 24);
        $booking['guest_avatar'] = 'https://randomuser.me/api/portraits/' . (rand(0, 1) ? 'men' : 'women') . '/' . rand(1, 99) . '.jpg';
    }
    
    http_response_code(200);
    echo json_encode([
        "message" => "Bookings retrieved successfully",
        "bookings" => $bookings,
        "total" => count($bookings)
    ]);
    
} catch (Exception $e) {
    error_log("Get Bookings API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>
