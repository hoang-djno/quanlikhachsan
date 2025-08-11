<?php
// Database setup script
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Create connection without database
    $conn = new mysqli($host, $username, $password);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<h1>Setting up database...</h1>";
    
    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS quanlikhachsan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Database 'quanlikhachsan' created successfully or already exists</p>";
    } else {
        echo "<p>❌ Error creating database: " . $conn->error . "</p>";
        exit;
    }
    
    // Select the database
    $conn->select_db('quanlikhachsan');
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        role ENUM('admin', 'customer') DEFAULT 'customer',
        avatar VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Table 'users' created successfully</p>";
    } else {
        echo "<p>❌ Error creating users table: " . $conn->error . "</p>";
    }
    
    // Create rooms table
    $sql = "CREATE TABLE IF NOT EXISTS rooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_number VARCHAR(50) UNIQUE NOT NULL,
        room_type VARCHAR(50) NOT NULL,
        capacity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        description TEXT,
        amenities JSON,
        status ENUM('available', 'occupied', 'maintenance', 'reserved') DEFAULT 'available',
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Table 'rooms' created successfully</p>";
    } else {
        echo "<p>❌ Error creating rooms table: " . $conn->error . "</p>";
    }
    
    // Create bookings table
    $sql = "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_id INT NOT NULL,
        room_id INT NOT NULL,
        check_in_date DATE NOT NULL,
        check_out_date DATE NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
        payment_method VARCHAR(50),
        payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
        special_requests TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Table 'bookings' created successfully</p>";
    } else {
        echo "<p>❌ Error creating bookings table: " . $conn->error . "</p>";
    }
    
    // Create admin user
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT IGNORE INTO users (username, email, password, full_name, phone, role) 
            VALUES ('admin', 'admin@hotel.com', '$adminPassword', 'Administrator', '0123456789', 'admin')";
    
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo "<p>✅ Admin user created successfully</p>";
        } else {
            echo "<p>ℹ️ Admin user already exists</p>";
        }
    } else {
        echo "<p>❌ Error creating admin user: " . $conn->error . "</p>";
    }
    
    // Create sample customer user
    $customerPassword = password_hash('password123', PASSWORD_DEFAULT);
    $sql = "INSERT IGNORE INTO users (username, email, password, full_name, phone, address, role) 
            VALUES ('testuser', 'test@example.com', '$customerPassword', 'Test User', '0123456789', '123 Test Street, Test City', 'customer')";
    
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo "<p>✅ Sample customer user created successfully</p>";
        } else {
            echo "<p>ℹ️ Sample customer user already exists</p>";
        }
    } else {
        echo "<p>❌ Error creating sample customer: " . $conn->error . "</p>";
    }
    
    // Create sample rooms
    $sampleRooms = [
        [
            'room_number' => 'Deluxe Ocean View 101',
            'room_type' => 'deluxe',
            'capacity' => 2,
            'price' => 199.00,
            'description' => 'Spacious deluxe room with stunning ocean views, private balcony, and premium amenities.',
            'amenities' => json_encode(['wifi', 'ac', 'tv', 'minibar', 'balcony', 'safe']),
            'status' => 'available',
            'image' => 'https://images.unsplash.com/photo-1566669437685-d1c82f5d0e3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'room_number' => 'Executive Suite 201',
            'room_type' => 'suite',
            'capacity' => 4,
            'price' => 299.00,
            'description' => 'Luxurious executive suite with separate living area, dining space, and city views.',
            'amenities' => json_encode(['wifi', 'ac', 'tv', 'minibar', 'jacuzzi', 'safe']),
            'status' => 'available',
            'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
        ],
        [
            'room_number' => 'Presidential Suite 301',
            'room_type' => 'presidential',
            'capacity' => 6,
            'price' => 499.00,
            'description' => 'Ultimate luxury presidential suite with butler service, panoramic views, and exclusive amenities.',
            'amenities' => json_encode(['wifi', 'ac', 'tv', 'minibar', 'jacuzzi', 'balcony', 'safe']),
            'status' => 'available',
            'image' => 'https://images.unsplash.com/photo-1582719471387-6894695c6de4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
        ]
    ];
    
    foreach ($sampleRooms as $room) {
        $sql = "INSERT IGNORE INTO rooms (room_number, room_type, capacity, price, description, amenities, status, image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssidssss", 
            $room['room_number'], 
            $room['room_type'], 
            $room['capacity'], 
            $room['price'], 
            $room['description'], 
            $room['amenities'], 
            $room['status'], 
            $room['image']
        );
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "<p>✅ Room '{$room['room_number']}' created successfully</p>";
            } else {
                echo "<p>ℹ️ Room '{$room['room_number']}' already exists</p>";
            }
        } else {
            echo "<p>❌ Error creating room '{$room['room_number']}': " . $stmt->error . "</p>";
        }
        $stmt->close();
    }
    
    echo "<h2>🎉 Database setup completed successfully!</h2>";
    echo "<h3>Test Credentials:</h3>";
    echo "<p><strong>Admin:</strong> username: admin, password: admin123</p>";
    echo "<p><strong>Customer:</strong> username: testuser, password: password123</p>";
    
    echo "<h3>Next Steps:</h3>";
    echo "<p>1. <a href='frontend/login.html'>Go to Login Page</a></p>";
    echo "<p>2. <a href='frontend/index.html'>Go to Homepage</a></p>";
    echo "<p>3. <a href='frontend/admin/admin.html'>Go to Admin Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
