<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

include_once '../../config/config.php';
include_once '../../config/database.php';
include_once '../../models/rom.php';

$database = new Database();
$db = $database->getConnection();
$room = new Room($db);

$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($id) {
    $rooms = $room->getRoomById($id);
} else {
    $rooms = $room->getAllRooms();
}
var_dump($rooms);
die();
if($rooms) {
    http_response_code(200);
    echo json_encode(array("rooms" => $rooms));
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No rooms found"));
}
?>