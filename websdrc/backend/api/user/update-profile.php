<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

include_once '../../config/database.php';
include_once '../../models/user.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { 
    http_response_code(400); 
    echo json_encode(['message'=>'Invalid JSON']); 
    exit; 
}

$required = ['id', 'full_name', 'email'];
foreach ($required as $f) { 
    if (empty($data[$f])) { 
        http_response_code(400); 
        echo json_encode(['message'=>"Missing field: $f"]); 
        exit; 
    } 
}

try {
    $user->id = (int)$data['id'];
    $user->full_name = $data['full_name'];
    $user->email = $data['email'];
    $user->phone = $data['phone'] ?? null;
    $user->address = $data['address'] ?? null;

    if ($user->updateProfile()) {
        // Get updated user data
        $updatedUser = $user->getUserById($user->id);
        if ($updatedUser) {
            unset($updatedUser['password']); // Don't return password
            http_response_code(200);
            echo json_encode([
                'message'=>'Profile updated successfully',
                'user'=>$updatedUser
            ]);
        } else {
            http_response_code(200);
            echo json_encode(['message'=>'Profile updated successfully']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['message'=>'Failed to update profile']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['message'=>'Database error: ' . $e->getMessage()]);
}
?>
