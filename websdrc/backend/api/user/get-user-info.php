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
    include_once __DIR__ . '/../../models/user.php';
    
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    // Get user ID from query parameter or from session/token
    $userId = $_GET['id'] ?? null;
    
    if (!$userId) {
        http_response_code(400);
        echo json_encode(["message" => "User ID is required"]);
        exit;
    }
    
    $userInfo = $user->getUserById($userId);
    
    if ($userInfo) {
        // Remove sensitive information
        unset($userInfo['password']);
        
        http_response_code(200);
        echo json_encode([
            "message" => "User information retrieved successfully",
            "user" => $userInfo
        ]);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "User not found"]);
    }
    
} catch (Exception $e) {
    error_log("Get User Info API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>
