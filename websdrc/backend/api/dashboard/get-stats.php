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
    
    $stats = [];
    
    // 1. Tổng số phòng
    $query = "SELECT COUNT(*) as total_rooms FROM rooms";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_rooms'] = (int)$result['total_rooms'];
    
    // 2. Số phòng có sẵn (available)
    $query = "SELECT COUNT(*) as available_rooms FROM rooms WHERE status = 'available'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['available_rooms'] = (int)$result['available_rooms'];
    
    // 3. Số phòng đã đặt (booked/occupied)
    $query = "SELECT COUNT(*) as booked_rooms FROM rooms WHERE status = 'booked' OR status = 'occupied'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['booked_rooms'] = (int)$result['booked_rooms'];
    
    // 4. Số phòng đang bảo trì
    $query = "SELECT COUNT(*) as maintenance_rooms FROM rooms WHERE status = 'maintenance'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['maintenance_rooms'] = (int)$result['maintenance_rooms'];
    
    // 5. Tổng số khách hàng (users với role = 'customer')
    $query = "SELECT COUNT(*) as total_customers FROM users WHERE role = 'customer'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_customers'] = (int)$result['total_customers'];
    
    // 6. Tổng số đặt phòng
    $query = "SELECT COUNT(*) as total_bookings FROM bookings";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_bookings'] = (int)$result['total_bookings'];
    
    // 7. Đặt phòng hôm nay
    $query = "SELECT COUNT(*) as today_bookings FROM bookings WHERE DATE(created_at) = CURDATE()";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['today_bookings'] = (int)$result['today_bookings'];
    
    // 8. Đặt phòng trong tháng này
    $query = "SELECT COUNT(*) as month_bookings FROM bookings WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['month_bookings'] = (int)$result['month_bookings'];
    
    // 9. Tổng doanh thu (từ bookings)
    $query = "SELECT SUM(total_amount) as total_revenue FROM bookings WHERE status = 'confirmed'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_revenue'] = (float)($result['total_revenue'] ?? 0);
    
    // 10. Doanh thu tháng này
    $query = "SELECT SUM(total_amount) as month_revenue FROM bookings WHERE status = 'confirmed' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['month_revenue'] = (float)($result['month_revenue'] ?? 0);
    
    // 11. Tỷ lệ lấp đầy phòng
    $occupancy_rate = $stats['total_rooms'] > 0 ? round(($stats['booked_rooms'] / $stats['total_rooms']) * 100, 2) : 0;
    $stats['occupancy_rate'] = $occupancy_rate;
    
    // 12. Số admin
    $query = "SELECT COUNT(*) as total_admins FROM users WHERE role = 'admin'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $stats['total_admins'] = (int)$result['total_admins'];
    
    http_response_code(200);
    echo json_encode([
        "message" => "Statistics retrieved successfully",
        "stats" => $stats
    ]);
    
} catch (Exception $e) {
    error_log("Get Stats API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>
