<?php
echo "<h1>Profile & Customer APIs Test</h1>";

// Test 1: Check if API files exist
echo "<h2>1. API Files Check:</h2>";
$apiFiles = [
    'backend/api/user/get-user-info.php',
    'backend/api/user/get-customers.php',
    'backend/api/user/get-customer-details.php',
    'backend/api/bookings/get-bookings-simple.php',
    'assets/js/profile.js'
];

foreach ($apiFiles as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists</p>";
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 2: Test Get User Info API
echo "<h2>2. Get User Info API Test:</h2>";
try {
    $url = 'http://localhost/sdrc/backend/api/user/get-user-info.php?id=1';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false) {
        echo "<p>✅ Get User Info API successful (HTTP $httpCode)</p>";
        $data = json_decode($response, true);
        if ($data && isset($data['user'])) {
            echo "<p>✅ User data retrieved successfully</p>";
            echo "<h3>Sample User Data:</h3>";
            echo "<ul>";
            foreach ($data['user'] as $key => $value) {
                echo "<li><strong>$key:</strong> " . ($value ?? 'NULL') . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>❌ Invalid JSON response</p>";
            echo "<p>Response: " . htmlspecialchars(substr($response, 0, 500)) . "</p>";
        }
    } else {
        echo "<p>❌ Get User Info API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Test Get Customers API
echo "<h2>3. Get Customers API Test:</h2>";
try {
    $url = 'http://localhost/sdrc/backend/api/user/get-customers.php';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false) {
        echo "<p>✅ Get Customers API successful (HTTP $httpCode)</p>";
        $data = json_decode($response, true);
        if ($data && isset($data['customers'])) {
            echo "<p>✅ Found " . count($data['customers']) . " customers</p>";
            if (count($data['customers']) > 0) {
                echo "<h3>Sample Customer:</h3>";
                echo "<ul>";
                foreach ($data['customers'][0] as $key => $value) {
                    echo "<li><strong>$key:</strong> " . ($value ?? 'NULL') . "</li>";
                }
                echo "</ul>";
            }
        } else {
            echo "<p>❌ Invalid JSON response</p>";
        }
    } else {
        echo "<p>❌ Get Customers API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 4: Test Get Customer Details API
echo "<h2>4. Get Customer Details API Test:</h2>";
try {
    $url = 'http://localhost/sdrc/backend/api/user/get-customer-details.php?id=1';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false) {
        echo "<p>✅ Get Customer Details API successful (HTTP $httpCode)</p>";
        $data = json_decode($response, true);
        if ($data && isset($data['customer']) && isset($data['statistics'])) {
            echo "<p>✅ Customer details and statistics retrieved successfully</p>";
            echo "<h3>Customer Statistics:</h3>";
            echo "<ul>";
            foreach ($data['statistics'] as $key => $value) {
                echo "<li><strong>$key:</strong> " . ($value ?? 'NULL') . "</li>";
            }
            echo "</ul>";
            echo "<h3>Booking History:</h3>";
            echo "<p>Found " . count($data['bookings']) . " bookings</p>";
        } else {
            echo "<p>❌ Invalid JSON response</p>";
            echo "<p>Response: " . htmlspecialchars(substr($response, 0, 500)) . "</p>";
        }
    } else {
        echo "<p>❌ Get Customer Details API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 5: Test Simple Get Bookings API
echo "<h2>5. Simple Get Bookings API Test:</h2>";
try {
    $url = 'http://localhost/sdrc/backend/api/bookings/get-bookings-simple.php';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false) {
        echo "<p>✅ Simple Get Bookings API successful (HTTP $httpCode)</p>";
        $data = json_decode($response, true);
        if ($data && isset($data['bookings'])) {
            echo "<p>✅ Found " . count($data['bookings']) . " bookings</p>";
        } else {
            echo "<p>❌ Invalid JSON response</p>";
        }
    } else {
        echo "<p>❌ Simple Get Bookings API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>6. Next Steps:</h2>";
echo "<p><a href='frontend/profile-user.html'>Test Profile Page</a></p>";
echo "<p><a href='frontend/admin/admin.html'>Test Admin Dashboard</a></p>";
echo "<p><a href='frontend/index.html'>Test Homepage</a></p>";
echo "<p><a href='frontend/login.html'>Test Login</a></p>";
?>
