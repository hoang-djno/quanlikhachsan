<?php
echo "<h1>Dashboard Stats API Test</h1>";

// Test 1: Check if API file exists
echo "<h2>1. API File Check:</h2>";
$apiFile = 'backend/api/dashboard/get-stats.php';
if (file_exists($apiFile)) {
    echo "<p>✅ $apiFile exists</p>";
} else {
    echo "<p>❌ $apiFile missing</p>";
    exit;
}

// Test 2: Test API directly
echo "<h2>2. API Response Test:</h2>";

// Simulate GET request
$_SERVER['REQUEST_METHOD'] = 'GET';

// Capture output
ob_start();

try {
    // Include the API
    include $apiFile;
    $output = ob_get_clean();
    
    echo "<p>✅ API executed successfully</p>";
    echo "<p>Response:</p>";
    echo "<pre>" . htmlspecialchars($output) . "</pre>";
    
    // Try to decode JSON
    $data = json_decode($output, true);
    if ($data && isset($data['stats'])) {
        echo "<p>✅ JSON response is valid</p>";
        echo "<h3>Statistics:</h3>";
        echo "<ul>";
        foreach ($data['stats'] as $key => $value) {
            echo "<li><strong>$key:</strong> $value</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>❌ Invalid JSON response</p>";
    }
    
} catch (Exception $e) {
    ob_end_clean();
    echo "<p>❌ API failed: " . $e->getMessage() . "</p>";
    echo "<p>Error trace: " . $e->getTraceAsString() . "</p>";
}

// Test 3: Test via cURL
echo "<h2>3. cURL Test:</h2>";

$url = 'http://localhost/sdrc/backend/api/dashboard/get-stats.php';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response !== false) {
    echo "<p>✅ cURL request successful (HTTP $httpCode)</p>";
    echo "<p>Response:</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    $data = json_decode($response, true);
    if ($data && isset($data['stats'])) {
        echo "<p>✅ Valid JSON response via cURL</p>";
    } else {
        echo "<p>❌ Invalid JSON response via cURL</p>";
    }
} else {
    echo "<p>❌ cURL request failed</p>";
}

echo "<h2>4. Next Steps:</h2>";
echo "<p><a href='frontend/admin/admin.html'>Test Admin Dashboard</a></p>";
echo "<p><a href='backend/api/dashboard/get-stats.php'>Direct API Access</a></p>";
?>
