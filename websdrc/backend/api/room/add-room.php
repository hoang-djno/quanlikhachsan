<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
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

$required = ['room_number','room_type','capacity','price'];
foreach ($required as $f) { 
    if (!isset($data[$f]) || $data[$f] === '') { 
        http_response_code(400); 
        echo json_encode(['message'=>"Missing field: $f"]); 
        exit; 
    } 
}

try {
    $id = $room->createRoom($data);
    if ($id) {
        http_response_code(201);
        echo json_encode(['message'=>'Room created successfully', 'room_id'=>$id]);
    } else {
        http_response_code(500);
        echo json_encode(['message'=>'Failed to create room']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['message'=>'Database error: ' . $e->getMessage()]);
}
?>

