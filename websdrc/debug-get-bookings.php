<?php
echo "<h1>Debug Get Bookings API</h1>";

// Test 1: Check database connection
echo "<h2>1. Database Connection Test:</h2>";
try {
    include_once 'backend/config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    echo "<p>✅ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
    exit;
}

// Test 2: Check if bookings table exists
echo "<h2>2. Check Bookings Table:</h2>";
try {
    $query = "SHOW TABLES LIKE 'bookings'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        echo "<p>✅ Bookings table exists</p>";
    } else {
        echo "<p>❌ Bookings table does not exist</p>";
        exit;
    }
} catch (Exception $e) {
    echo "<p>❌ Error checking table: " . $e->getMessage() . "</p>";
    exit;
}

// Test 3: Check bookings table structure
echo "<h2>3. Bookings Table Structure:</h2>";
try {
    $query = "DESCRIBE bookings";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>✅ Bookings table columns:</p>";
    echo "<ul>";
    foreach ($columns as $column) {
        echo "<li><strong>{$column['Field']}</strong> - {$column['Type']} - {$column['Null']} - {$column['Key']}</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "<p>❌ Error getting table structure: " . $e->getMessage() . "</p>";
}

// Test 4: Check if there are any bookings
echo "<h2>4. Check Bookings Data:</h2>";
try {
    $query = "SELECT COUNT(*) as count FROM bookings";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<p>✅ Found {$result['count']} bookings in database</p>";
    
    if ($result['count'] > 0) {
        // Show sample booking
        $query = "SELECT * FROM bookings LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>Sample booking:</p>";
        echo "<ul>";
        foreach ($booking as $key => $value) {
            echo "<li><strong>$key:</strong> $value</li>";
        }
        echo "</ul>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error checking bookings data: " . $e->getMessage() . "</p>";
}

// Test 5: Test the actual query from the API
echo "<h2>5. Test API Query:</h2>";
try {
    $query = "SELECT 
                b.id,
                b.user_id,
                b.room_id,
                b.check_in_date,
                b.check_out_date,
                b.guest_count,
                b.total_amount,
                b.status,
                b.created_at,
                u.full_name as guest_name,
                u.email as guest_email,
                u.phone as guest_phone,
                r.name as room_name,
                r.type as room_type,
                r.price_per_night
              FROM bookings b
              LEFT JOIN users u ON b.user_id = u.id
              LEFT JOIN rooms r ON b.room_id = r.id
              ORDER BY b.created_at DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>✅ Query executed successfully</p>";
    echo "<p>Found " . count($bookings) . " bookings with joins</p>";
    
    if (count($bookings) > 0) {
        echo "<p>Sample booking with joins:</p>";
        echo "<ul>";
        foreach ($bookings[0] as $key => $value) {
            echo "<li><strong>$key:</strong> " . ($value ?? 'NULL') . "</li>";
        }
        echo "</ul>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error executing API query: " . $e->getMessage() . "</p>";
}

// Test 6: Test direct API call
echo "<h2>6. Direct API Call Test:</h2>";
try {
    $url = 'http://localhost/sdrc/backend/api/bookings/get-bookings.php';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false) {
        echo "<p>✅ API call successful (HTTP $httpCode)</p>";
        echo "<p>Response length: " . strlen($response) . " characters</p>";
        echo "<p>First 500 characters of response:</p>";
        echo "<pre>" . htmlspecialchars(substr($response, 0, 500)) . "</pre>";
        
        $data = json_decode($response, true);
        if ($data === null) {
            echo "<p>❌ JSON decode failed: " . json_last_error_msg() . "</p>";
        } else {
            echo "<p>✅ JSON decode successful</p>";
            if (isset($data['bookings'])) {
                echo "<p>✅ Found " . count($data['bookings']) . " bookings in response</p>";
            } else {
                echo "<p>❌ No 'bookings' key in response</p>";
                echo "<p>Response keys: " . implode(', ', array_keys($data)) . "</p>";
            }
        }
    } else {
        echo "<p>❌ API call failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error in API call test: " . $e->getMessage() . "</p>";
}

echo "<h2>7. Next Steps:</h2>";
echo "<p><a href='test-booking-apis.php'>Back to Booking APIs Test</a></p>";
?>
