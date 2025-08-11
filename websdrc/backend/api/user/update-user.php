<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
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
    
    // Get input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        http_response_code(400);
        echo json_encode(["message" => "Invalid JSON data"]);
        exit;
    }
    
    // Validate required fields
    $required = ['id', 'username', 'email', 'full_name'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(["message" => "Missing required field: $field"]);
            exit;
        }
    }
    
    // Check if user exists
    $existingUser = $user->getUserById($data['id']);
    if (!$existingUser) {
        http_response_code(404);
        echo json_encode(["message" => "User not found"]);
        exit;
    }
    
    // Check for duplicate username/email (excluding current user)
    $duplicateCheck = $user->checkDuplicateUser($data['username'], $data['email'], $data['id']);
    if ($duplicateCheck) {
        http_response_code(400);
        echo json_encode(["message" => "Username or email already exists"]);
        exit;
    }
    
    // Prepare user data for update
    $userData = [
        'id' => $data['id'],
        'username' => $data['username'],
        'email' => $data['email'],
        'full_name' => $data['full_name'],
        'phone' => $data['phone'] ?? null,
        'address' => $data['address'] ?? null,
        'role' => $data['role'] ?? 'customer'
    ];
    
    // Update user
    $result = $user->updateUser($userData);
    
    if ($result) {
        http_response_code(200);
        echo json_encode([
            "message" => "User updated successfully",
            "user_id" => $data['id']
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to update user"]);
    }
    
} catch (Exception $e) {
    error_log("Update User API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>
