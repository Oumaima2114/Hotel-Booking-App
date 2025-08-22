<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $query = "SELECT DISTINCT amenity_name FROM amenities ORDER BY amenity_name";
        $result = $conn->query($query);
        
        $amenities = array();
        while ($row = $result->fetch_assoc()) {
            $amenities[] = $row['amenity_name'];
        }
        
        echo json_encode([
            'success' => true,
            'amenities' => $amenities
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

$conn->close();
?>
