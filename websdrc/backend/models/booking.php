<?php
class Booking {
    private $conn;
    private $table_name = 'bookings';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($customerId, $roomId, $checkIn, $checkOut, $totalAmount, $paymentMethod = null, $specialRequests = null) {
        $query = "INSERT INTO {$this->table_name} (customer_id, room_id, check_in_date, check_out_date, total_amount, status, payment_method, special_requests)
                  VALUES (:customer_id, :room_id, :check_in, :check_out, :amount, 'pending', :payment_method, :special_requests)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customerId, PDO::PARAM_INT);
        $stmt->bindParam(':room_id', $roomId, PDO::PARAM_INT);
        $stmt->bindParam(':check_in', $checkIn);
        $stmt->bindParam(':check_out', $checkOut);
        $stmt->bindParam(':amount', $totalAmount);
        $stmt->bindParam(':payment_method', $paymentMethod);
        $stmt->bindParam(':special_requests', $specialRequests);
        $stmt->execute();
        return (int)$this->conn->lastInsertId();
    }

    public function isRoomAvailable($roomId, $checkIn, $checkOut) {
        $query = "SELECT COUNT(*) FROM {$this->table_name} 
                  WHERE room_id = :room_id 
                  AND status IN ('pending','confirmed')
                  AND NOT (check_out_date <= :check_in OR check_in_date >= :check_out)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_id', $roomId, PDO::PARAM_INT);
        $stmt->bindParam(':check_in', $checkIn);
        $stmt->bindParam(':check_out', $checkOut);
        $stmt->execute();
        return $stmt->fetchColumn() == 0;
    }
}
?>


