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
    
    // Get all customers (users with role = 'customer')
    $query = "SELECT id, username, email, full_name, phone, address, role, created_at FROM users WHERE role = 'customer' ORDER BY created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format dates and add additional info
    foreach ($customers as &$customer) {
        $customer['created_at'] = date('Y-m-d H:i:s', strtotime($customer['created_at']));
        $customer['avatar'] = 'https://randomuser.me/api/portraits/' . (rand(0, 1) ? 'men' : 'women') . '/' . rand(1, 99) . '.jpg';
        $customer['customer_id'] = 'CUS' . str_pad($customer['id'], 3, '0', STR_PAD_LEFT);
    }
    
    http_response_code(200);
    echo json_encode([
        "message" => "Customers retrieved successfully",
        "customers" => $customers,
        "total" => count($customers)
    ]);
    
} catch (Exception $e) {
    error_log("Get Customers API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>
