<?php
header('Content-Type: text/plain');

function testEndpoint($url, $method = 'GET', $data = null) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, 1);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'status' => $httpCode,
        'response' => json_decode($response, true)
    ];
}

$baseUrl = 'http://localhost/hotel_booking_app/backend';

echo "Testing API endpoints...\n\n";

// Test Search API
echo "1. Testing Search API\n";
$result = testEndpoint("$baseUrl/search.php?q=hotel");
echo "Status: " . $result['status'] . "\n";
echo "Response: " . print_r($result['response'], true) . "\n\n";

// Test Cities API
echo "2. Testing Cities API\n";
$result = testEndpoint("$baseUrl/cities.php");
echo "Status: " . $result['status'] . "\n";
echo "Response: " . print_r($result['response'], true) . "\n\n";

// Test Amenities API
echo "3. Testing Amenities API\n";
$result = testEndpoint("$baseUrl/amenities.php");
echo "Status: " . $result['status'] . "\n";
echo "Response: " . print_r($result['response'], true) . "\n\n";

// Test Hotel Creation
echo "4. Testing Hotel Creation\n";
$hotelData = [
    'name' => 'Test Hotel',
    'description' => 'Test Description',
    'price' => 100.00,
    'city' => 'Test City',
    'location' => 'Test Location',
    'image_url' => 'https://example.com/test.jpg'
];
$result = testEndpoint("$baseUrl/hotels.php", 'POST', $hotelData);
echo "Status: " . $result['status'] . "\n";
echo "Response: " . print_r($result['response'], true) . "\n\n";

echo "API Test Complete!\n";
?>
