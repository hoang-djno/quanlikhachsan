<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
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

    $data = json_decode(file_get_contents("php://input"), true);
    
    error_log("Register API - Received data: " . print_r($data, true));

    if (!$data) {
        http_response_code(400);
        echo json_encode(["message" => "Invalid request body"]);
        exit;
    }

    $required = ['username','email','password','full_name','phone'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(["message" => "Missing field: $field"]);
            exit;
        }
    }

    $user->username = $data['username'];
    $user->email = $data['email'];
    $user->password = $data['password'];
    $user->full_name = $data['full_name'];
    $user->phone = $data['phone'];
    $user->address = $data['address'] ?? '';
    $user->role = $data['role'] ?? 'customer';

    $ok = $user->create();
    if ($ok) {
        http_response_code(201);
        echo json_encode(["message" => "Registration successful"]);
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Registration failed - Username or email already exists"]);
    }
} catch (Exception $e) {
    error_log("Register API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Server error", "error" => $e->getMessage()]);
}
?>


