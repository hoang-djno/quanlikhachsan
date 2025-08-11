<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

include_once '../../config/config.php';
include_once '../../config/database.php';
include_once '../../models/rom.php';

$database = new Database();
$db = $database->getConnection();
$room = new Room($db);

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { http_response_code(400); echo json_encode(['message'=>'Invalid JSON']); exit; }

if (!isset($data['id']) || !$data['id']) {
    http_response_code(400);
    echo json_encode(['message'=>'Room ID is required']);
    exit;
}

try {
    $success = $room->updateRoom($data['id'], $data);
    if ($success) {
        http_response_code(200);
        echo json_encode(['message'=>'Room updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['message'=>'Failed to update room']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['message'=>'Database error: ' . $e->getMessage()]);
}
?>

