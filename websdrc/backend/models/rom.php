<?php
class Room {
    private $conn;
    private $table_name = "rooms";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllRooms() {
        $query = "SELECT id, room_number, room_type, capacity, price, description, amenities, status, image FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $rooms = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (!empty($row['amenities'])) {
                // stored as JSON
                $decoded = json_decode($row['amenities'], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $row['amenities'] = $decoded;
                }
            }
            $rooms[] = $row;
        }
        var_dump($rooms);
        die();
        return $rooms;
    }

    public function getRoomById($id) {
        $query = "SELECT id, room_number, room_type, capacity, price, description, amenities, status, image FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($room && !empty($room['amenities'])) {
            $decoded = json_decode($room['amenities'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $room['amenities'] = $decoded;
            }
        }
        // API above expects array under key 'rooms'
        return $room ? [$room] : [];
    }

    public function createRoom($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (room_number, room_type, capacity, price, description, amenities, status, image) 
                  VALUES (:room_number, :room_type, :capacity, :price, :description, :amenities, :status, :image)";
        
        $stmt = $this->conn->prepare($query);
        
        // Handle amenities as JSON
        $amenities = null;
        if (isset($data['amenities'])) {
            if (is_array($data['amenities'])) {
                $amenities = json_encode($data['amenities']);
            } else if (is_string($data['amenities'])) {
                // If it's a comma-separated string, convert to array then JSON
                $amenitiesArray = array_map('trim', explode(',', $data['amenities']));
                $amenities = json_encode($amenitiesArray);
            }
        }
        
        $stmt->bindParam(':room_number', $data['room_number']);
        $stmt->bindParam(':room_type', $data['room_type']);
        $stmt->bindParam(':capacity', $data['capacity'], PDO::PARAM_INT);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':amenities', $amenities);
        $stmt->bindParam(':status', $data['status'] ?? 'available');
        $stmt->bindParam(':image', $data['image']);
        
        $stmt->execute();
        return (int)$this->conn->lastInsertId();
    }

    public function updateRoom($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET 
                  room_number = :room_number, 
                  room_type = :room_type, 
                  capacity = :capacity, 
                  price = :price, 
                  description = :description, 
                  amenities = :amenities, 
                  status = :status, 
                  image = :image 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Handle amenities as JSON
        $amenities = null;
        if (isset($data['amenities'])) {
            if (is_array($data['amenities'])) {
                $amenities = json_encode($data['amenities']);
            } else if (is_string($data['amenities'])) {
                $amenitiesArray = array_map('trim', explode(',', $data['amenities']));
                $amenities = json_encode($amenitiesArray);
            }
        }
        
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':room_number', $data['room_number']);
        $stmt->bindParam(':room_type', $data['room_type']);
        $stmt->bindParam(':capacity', $data['capacity'], PDO::PARAM_INT);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':amenities', $amenities);
        $stmt->bindParam(':status', $data['status'] ?? 'available');
        $stmt->bindParam(':image', $data['image']);
        
        return $stmt->execute();
    }

    public function deleteRoom($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>

