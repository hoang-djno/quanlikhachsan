<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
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
    
    // Get user ID from URL parameter
    $userId = $_GET['id'] ?? null;
    
    if (!$userId) {
        http_response_code(400);
        echo json_encode(["message" => "User ID is required"]);
        exit;
    }
    
    // Check if user exists
    $existingUser = $user->getUserById($userId);
    if (!$existingUser) {
        http_response_code(404);
        echo json_encode(["message" => "User not found"]);
        exit;
    }
    
    // Prevent deleting admin users
    if ($existingUser['role'] === 'admin') {
        http_response_code(403);
        echo json_encode(["message" => "Cannot delete admin users"]);
        exit;
    }
    
    // Check if user has any bookings
    $hasBookings = $user->checkUserBookings($userId);
    if ($hasBookings) {
        http_response_code(400);
        echo json_encode(["message" => "Cannot delete user with existing bookings"]);
        exit;
    }
    
    // Delete user
    $result = $user->deleteUser($userId);
    
    if ($result) {
        http_response_code(200);
        echo json_encode([
            "message" => "User deleted successfully",
            "user_id" => $userId
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to delete user"]);
    }
    
} catch (Exception $e) {
    error_log("Delete User API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>
