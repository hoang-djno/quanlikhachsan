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
    
    // Get customer ID from query parameter
    $customerId = $_GET['id'] ?? null;
    
    if (!$customerId) {
        http_response_code(400);
        echo json_encode(["message" => "Customer ID is required"]);
        exit;
    }
    
    // Get customer information
    $query = "SELECT id, username, email, full_name, phone, address, role, created_at FROM users WHERE id = ? AND role = 'customer'";
    $stmt = $db->prepare($query);
    $stmt->execute([$customerId]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$customer) {
        http_response_code(404);
        echo json_encode(["message" => "Customer not found"]);
        exit;
    }
    
    // Get customer's booking history
    $bookingQuery = "SELECT 
                        b.id,
                        b.room_id,
                        b.check_in_date,
                        b.check_out_date,
                        b.guest_count,
                        b.total_amount,
                        b.status,
                        b.created_at,
                        r.name as room_name,
                        r.type as room_type,
                        r.price_per_night
                      FROM bookings b
                      LEFT JOIN rooms r ON b.room_id = r.id
                      WHERE b.user_id = ?
                      ORDER BY b.created_at DESC";
    
    $bookingStmt = $db->prepare($bookingQuery);
    $bookingStmt->execute([$customerId]);
    $bookings = $bookingStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate statistics
    $totalBookings = count($bookings);
    $totalSpent = array_sum(array_column($bookings, 'total_amount'));
    $totalDays = 0;
    $completedBookings = 0;
    $pendingBookings = 0;
    $cancelledBookings = 0;
    
    foreach ($bookings as &$booking) {
        $booking['created_at'] = date('Y-m-d H:i:s', strtotime($booking['created_at']));
        $booking['check_in_date'] = date('Y-m-d', strtotime($booking['check_in_date']));
        $booking['check_out_date'] = date('Y-m-d', strtotime($booking['check_out_date']));
        $booking['nights'] = (strtotime($booking['check_out_date']) - strtotime($booking['check_in_date'])) / (60 * 60 * 24);
        
        $totalDays += $booking['nights'];
        
        switch ($booking['status']) {
            case 'completed':
                $completedBookings++;
                break;
            case 'pending':
                $pendingBookings++;
                break;
            case 'cancelled':
                $cancelledBookings++;
                break;
        }
    }
    
    // Format customer data
    $customer['created_at'] = date('Y-m-d H:i:s', strtotime($customer['created_at']));
    $customer['avatar'] = 'https://randomuser.me/api/portraits/' . (rand(0, 1) ? 'men' : 'women') . '/' . rand(1, 99) . '.jpg';
    $customer['customer_id'] = 'CUS' . str_pad($customer['id'], 3, '0', STR_PAD_LEFT);
    
    // Prepare response
    $response = [
        "message" => "Customer details retrieved successfully",
        "customer" => $customer,
        "bookings" => $bookings,
        "statistics" => [
            "total_bookings" => $totalBookings,
            "total_spent" => $totalSpent,
            "total_days" => $totalDays,
            "completed_bookings" => $completedBookings,
            "pending_bookings" => $pendingBookings,
            "cancelled_bookings" => $cancelledBookings,
            "average_spent_per_booking" => $totalBookings > 0 ? $totalSpent / $totalBookings : 0
        ]
    ];
    
    http_response_code(200);
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Get Customer Details API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>
