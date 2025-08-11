<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $email;
    public $password;
    public $full_name;
    public $phone;
    public $address;
    public $role;
    public $avatar;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        try {
            // Check if username already exists
            $checkQuery = "SELECT id FROM " . $this->table_name . " WHERE username = :username OR email = :email LIMIT 1";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(":username", $this->username);
            $checkStmt->bindParam(":email", $this->email);
            $checkStmt->execute();
            
            if ($checkStmt->fetch()) {
                error_log("User already exists: username=" . $this->username . ", email=" . $this->email);
                return false;
            }
            
            $query = "INSERT INTO " . $this->table_name . " 
                      (username, email, password, full_name, phone, address, role) 
                      VALUES (:username, :email, :password, :full_name, :phone, :address, :role)";
            
            $stmt = $this->conn->prepare($query);
            
            if (!$stmt) {
                error_log("Failed to prepare statement: " . print_r($this->conn->errorInfo(), true));
                return false;
            }
            
            $hashed = password_hash($this->password, PASSWORD_DEFAULT);
            
            $stmt->bindParam(":username", $this->username);
            $stmt->bindParam(":email", $this->email);
            $stmt->bindParam(":password", $hashed);
            $stmt->bindParam(":full_name", $this->full_name);
            $stmt->bindParam(":phone", $this->phone);
            $stmt->bindParam(":address", $this->address);
            $stmt->bindParam(":role", $this->role);
            
            $result = $stmt->execute();
            
            if (!$result) {
                error_log("Failed to execute statement: " . print_r($stmt->errorInfo(), true));
            }
            
            return $result;
        } catch (Exception $e) {
            error_log("User create error: " . $e->getMessage());
            throw $e;
        }
    }

    public function login($usernameOrEmail, $password) {
        $query = "SELECT id, username, email, password, full_name, phone, address, role, avatar, created_at
                  FROM " . $this->table_name . " 
                  WHERE username = :ue OR email = :ue LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":ue", $usernameOrEmail);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($password, $row['password'])) {
            unset($row['password']);
            return $row;
        }
        return false;
    }

    public function updateProfile() {
        $query = "UPDATE " . $this->table_name . " 
                  SET full_name = :full_name, email = :email, phone = :phone, address = :address 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    public function getUserById($id) {
        $query = "SELECT id, username, email, full_name, phone, address, role, avatar, created_at
                  FROM " . $this->table_name . " 
                  WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function checkDuplicateUser($username, $email, $excludeId = null) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE (username = :username OR email = :email)";
        
        if ($excludeId) {
            $query .= " AND id != :exclude_id";
        }
        
        $query .= " LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":email", $email);
        
        if ($excludeId) {
            $stmt->bindParam(":exclude_id", $excludeId);
        }
        
        $stmt->execute();
        return $stmt->fetch() ? true : false;
    }

    public function updateUser($userData) {
        $query = "UPDATE " . $this->table_name . " 
                  SET username = :username, email = :email, full_name = :full_name, 
                      phone = :phone, address = :address, role = :role 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":username", $userData['username']);
        $stmt->bindParam(":email", $userData['email']);
        $stmt->bindParam(":full_name", $userData['full_name']);
        $stmt->bindParam(":phone", $userData['phone']);
        $stmt->bindParam(":address", $userData['address']);
        $stmt->bindParam(":role", $userData['role']);
        $stmt->bindParam(":id", $userData['id']);
        
        return $stmt->execute();
    }

    public function deleteUser($userId) {
        // First check if user has any bookings
        if ($this->checkUserBookings($userId)) {
            return false;
        }
        
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $userId);
        
        return $stmt->execute();
    }

    public function checkUserBookings($userId) {
        $query = "SELECT COUNT(*) as booking_count FROM bookings WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $userId);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['booking_count'] > 0;
    }
}
?>