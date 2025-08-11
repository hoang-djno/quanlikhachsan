<?php
echo "<h1>Booking APIs Test - Fixed Version</h1>";

// Test 1: Check if API files exist
echo "<h2>1. API Files Check:</h2>";
$apiFiles = [
    'backend/api/user/get-customers.php',
    'backend/api/user/get-user-info.php',
    'backend/api/bookings/get-bookings.php',
    'backend/api/bookings/get-bookings-simple.php'
];

foreach ($apiFiles as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists</p>";
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 2: Test Simple Get Bookings API
echo "<h2>2. Simple Get Bookings API Test:</h2>";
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
            if (count($data['bookings']) > 0) {
                echo "<h3>Sample Simple Booking:</h3>";
                echo "<ul>";
                foreach ($data['bookings'][0] as $key => $value) {
                    echo "<li><strong>$key:</strong> " . ($value ?? 'NULL') . "</li>";
                }
                echo "</ul>";
            }
        } else {
            echo "<p>❌ Invalid JSON response</p>";
            echo "<p>Response: " . htmlspecialchars(substr($response, 0, 500)) . "</p>";
        }
    } else {
        echo "<p>❌ Simple Get Bookings API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Test Complex Get Bookings API
echo "<h2>3. Complex Get Bookings API Test:</h2>";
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
        echo "<p>✅ Complex Get Bookings API successful (HTTP $httpCode)</p>";
        $data = json_decode($response, true);
        if ($data && isset($data['bookings'])) {
            echo "<p>✅ Found " . count($data['bookings']) . " bookings</p>";
            if (count($data['bookings']) > 0) {
                echo "<h3>Sample Complex Booking:</h3>";
                echo "<ul>";
                foreach ($data['bookings'][0] as $key => $value) {
                    echo "<li><strong>$key:</strong> " . ($value ?? 'NULL') . "</li>";
                }
                echo "</ul>";
            }
        } else {
            echo "<p>❌ Invalid JSON response</p>";
            echo "<p>Response: " . htmlspecialchars(substr($response, 0, 500)) . "</p>";
        }
    } else {
        echo "<p>❌ Complex Get Bookings API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 4: Test Get Customers API
echo "<h2>4. Get Customers API Test:</h2>";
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
        } else {
            echo "<p>❌ Invalid JSON response</p>";
        }
    } else {
        echo "<p>❌ Get Customers API failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Next Steps:</h2>";
echo "<p><a href='frontend/index.html'>Test Homepage with Booking</a></p>";
echo "<p><a href='frontend/admin/admin.html'>Test Admin Dashboard</a></p>";
echo "<p><a href='frontend/login.html'>Test Login</a></p>";
echo "<p><a href='debug-get-bookings.php'>Debug Get Bookings</a></p>";
?>
