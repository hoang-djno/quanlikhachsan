<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frontend API Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Frontend API Test</h1>
        
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Test Room API</h2>
            <button id="testApi" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Test Get Rooms API
            </button>
            <div id="result" class="mt-4 p-4 bg-gray-50 rounded"></div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Test Add Room API</h2>
            <button id="testAddRoom" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Test Add Room API
            </button>
            <div id="addResult" class="mt-4 p-4 bg-gray-50 rounded"></div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Debug Information</h2>
            <div id="debug" class="text-sm text-gray-600"></div>
        </div>
    </div>

    <script>
        // Debug information
        document.getElementById('debug').innerHTML = `
            <p><strong>Current URL:</strong> ${window.location.href}</p>
            <p><strong>Pathname:</strong> ${window.location.pathname}</p>
            <p><strong>Origin:</strong> ${window.location.origin}</p>
            <p><strong>Base URL:</strong> ${window.location.origin}/sdrc</p>
        `;

        // Test Get Rooms API
        document.getElementById('testApi').addEventListener('click', async function() {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = '<p class="text-blue-600">Testing API...</p>';
            
            try {
                // Test different URL patterns
                const urls = [
                    'backend/api/room/get-room.php',
                    '../backend/api/room/get-room.php',
                    '../../backend/api/room/get-room.php',
                    '/sdrc/backend/api/room/get-room.php'
                ];
                
                let success = false;
                let response = null;
                let data = null;
                
                for (const url of urls) {
                    try {
                        console.log('Trying URL:', url);
                        response = await fetch(url);
                        if (response.ok) {
                            data = await response.json();
                            success = true;
                            resultDiv.innerHTML = `
                                <p class="text-green-600">✅ Success with URL: ${url}</p>
                                <p><strong>Status:</strong> ${response.status}</p>
                                <p><strong>Rooms found:</strong> ${data.rooms ? data.rooms.length : 0}</p>
                                <pre class="mt-2 p-2 bg-gray-100 rounded text-xs">${JSON.stringify(data, null, 2)}</pre>
                            `;
                            break;
                        } else {
                            console.log(`Failed with ${url}: ${response.status}`);
                        }
                    } catch (error) {
                        console.log(`Error with ${url}:`, error);
                    }
                }
                
                if (!success) {
                    resultDiv.innerHTML = `
                        <p class="text-red-600">❌ All URLs failed</p>
                        <p>Tried URLs:</p>
                        <ul class="list-disc list-inside">
                            ${urls.map(url => `<li>${url}</li>`).join('')}
                        </ul>
                    `;
                }
                
            } catch (error) {
                resultDiv.innerHTML = `<p class="text-red-600">❌ Error: ${error.message}</p>`;
            }
        });

        // Test Add Room API
        document.getElementById('testAddRoom').addEventListener('click', async function() {
            const resultDiv = document.getElementById('addResult');
            resultDiv.innerHTML = '<p class="text-blue-600">Testing Add Room API...</p>';
            
            try {
                const testRoomData = {
                    room_number: 'Test Room ' + new Date().toISOString(),
                    room_type: 'test',
                    capacity: 2,
                    price: 150.00,
                    description: 'Test room for debugging',
                    amenities: ['wifi', 'ac', 'tv'],
                    status: 'available',
                    image: 'https://images.unsplash.com/photo-1566669437685-d1c82f5d0e3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
                };
                
                const response = await fetch('backend/api/room/add-room.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(testRoomData)
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    resultDiv.innerHTML = `
                        <p class="text-green-600">✅ Room added successfully!</p>
                        <p><strong>Room ID:</strong> ${data.room_id}</p>
                        <p><strong>Message:</strong> ${data.message}</p>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <p class="text-red-600">❌ Failed to add room</p>
                        <p><strong>Status:</strong> ${response.status}</p>
                        <p><strong>Message:</strong> ${data.message}</p>
                    `;
                }
                
            } catch (error) {
                resultDiv.innerHTML = `<p class="text-red-600">❌ Error: ${error.message}</p>`;
            }
        });
    </script>
</body>
</html>
