<?php
echo "<h1>User Management APIs Test</h1>";

// Test 1: Check if API files exist
echo "<h2>1. API Files Check:</h2>";
$apiFiles = [
    'backend/api/user/update-user.php',
    'backend/api/user/delete-user.php',
    'backend/api/user/get-customers.php',
    'backend/models/user.php'
];

foreach ($apiFiles as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file exists</p>";
    } else {
        echo "<p>❌ $file missing</p>";
    }
}

// Test 2: Test Get Customers API
echo "<h2>2. Get Customers API Test:</h2>";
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
                $testCustomerId = $data['customers'][0]['id'];
            } else {
                echo "<p>⚠️ No customers found</p>";
                $testCustomerId = null;
            }
        } else {
            echo "<p>❌ Invalid JSON response</p>";
            $testCustomerId = null;
        }
    } else {
        echo "<p>❌ Get Customers API failed</p>";
        $testCustomerId = null;
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    $testCustomerId = null;
}

// Test 3: Test Update User API (if we have a customer)
if ($testCustomerId) {
    echo "<h2>3. Update User API Test:</h2>";
    try {
        $updateData = [
            'id' => $testCustomerId,
            'username' => 'testuser_' . time(),
            'email' => 'test_' . time() . '@example.com',
            'full_name' => 'Test User Updated',
            'phone' => '0987654321',
            'address' => 'Test Address Updated',
            'role' => 'customer'
        ];
        
        $url = 'http://localhost/sdrc/backend/api/user/update-user.php';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($updateData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($updateData))
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response !== false) {
            echo "<p>✅ Update User API response (HTTP $httpCode)</p>";
            $data = json_decode($response, true);
            if ($data) {
                echo "<p>Response: " . json_encode($data, JSON_PRETTY_PRINT) . "</p>";
                if (isset($data['message'])) {
                    echo "<p>✅ " . $data['message'] . "</p>";
                }
            } else {
                echo "<p>❌ Invalid JSON response</p>";
            }
        } else {
            echo "<p>❌ Update User API failed</p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<h2>3. Update User API Test:</h2>";
    echo "<p>⚠️ Skipped - No customer available for testing</p>";
}

// Test 4: Test Delete User API (create a test user first)
echo "<h2>4. Delete User API Test:</h2>";
try {
    // First create a test user to delete
    $createData = [
        'username' => 'delete_test_' . time(),
        'email' => 'delete_test_' . time() . '@example.com',
        'password' => 'password123',
        'full_name' => 'Delete Test User',
        'phone' => '0123456789',
        'address' => 'Test Address for Deletion',
        'role' => 'customer'
    ];
    
    $url = 'http://localhost/sdrc/backend/api/auth/register.php';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($createData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($createData))
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response !== false && $httpCode === 201) {
        $data = json_decode($response, true);
        if (isset($data['user_id'])) {
            $deleteUserId = $data['user_id'];
            echo "<p>✅ Created test user with ID: $deleteUserId</p>";
            
            // Now test delete
            $url = "http://localhost/sdrc/backend/api/user/delete-user.php?id=$deleteUserId";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($response !== false) {
                echo "<p>✅ Delete User API response (HTTP $httpCode)</p>";
                $data = json_decode($response, true);
                if ($data) {
                    echo "<p>Response: " . json_encode($data, JSON_PRETTY_PRINT) . "</p>";
                    if (isset($data['message'])) {
                        echo "<p>✅ " . $data['message'] . "</p>";
                    }
                } else {
                    echo "<p>❌ Invalid JSON response</p>";
                }
            } else {
                echo "<p>❌ Delete User API failed</p>";
            }
        } else {
            echo "<p>❌ Failed to create test user for deletion</p>";
        }
    } else {
        echo "<p>❌ Failed to create test user for deletion</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Frontend Integration Test:</h2>";
echo "<p><a href='frontend/admin/admin.html' target='_blank'>Test Admin Dashboard</a></p>";
echo "<p><a href='frontend/admin/quanliphong.html' target='_blank'>Test Room Management</a></p>";

echo "<h2>6. Features Implemented:</h2>";
echo "<ul>";
echo "<li><strong>Update User API:</strong> PUT /backend/api/user/update-user.php</li>";
echo "<li><strong>Delete User API:</strong> DELETE /backend/api/user/delete-user.php</li>";
echo "<li><strong>Edit Customer Modal:</strong> Form to edit customer information</li>";
echo "<li><strong>Delete Customer:</strong> Confirmation dialog and API call</li>";
echo "<li><strong>Validation:</strong> Check for duplicate username/email</li>";
echo "<li><strong>Safety Checks:</strong> Prevent deleting admin users and users with bookings</li>";
echo "</ul>";

echo "<h2>7. Next Steps:</h2>";
echo "<ol>";
echo "<li>Test the admin dashboard customer management</li>";
echo "<li>Try editing a customer's information</li>";
echo "<li>Try deleting a customer (only if they have no bookings)</li>";
echo "<li>Check that admin users cannot be deleted</li>";
echo "</ol>";
?>
