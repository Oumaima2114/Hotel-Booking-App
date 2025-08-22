<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = isset($_GET['q']) ? $_GET['q'] : '';
    $minPrice = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
    $maxPrice = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;
    $rating = isset($_GET['rating']) ? (float)$_GET['rating'] : null;
    $city = isset($_GET['city']) ? $_GET['city'] : null;

    try {
        $sql = "SELECT h.*, 
                       AVG(r.rating) as average_rating,
                       COUNT(r.id) as review_count,
                       GROUP_CONCAT(DISTINCT a.amenity_name) as amenities
                FROM hotels h
                LEFT JOIN reviews r ON h.id = r.hotel_id
                LEFT JOIN hotel_amenities ha ON h.id = ha.hotel_id
                LEFT JOIN amenities a ON ha.amenity_id = a.id
                WHERE 1=1";

        $params = array();
        $types = "";

        if (!empty($query)) {
            $sql .= " AND (h.name LIKE ? OR h.description LIKE ? OR h.location LIKE ?)";
            $searchTerm = "%$query%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $types .= "sss";
        }

        if ($minPrice !== null) {
            $sql .= " AND h.price >= ?";
            $params[] = $minPrice;
            $types .= "d";
        }

        if ($maxPrice !== null) {
            $sql .= " AND h.price <= ?";
            $params[] = $maxPrice;
            $types .= "d";
        }

        if ($rating !== null) {
            $sql .= " AND r.rating >= ?";
            $params[] = $rating;
            $types .= "d";
        }

        if ($city !== null) {
            $sql .= " AND h.city = ?";
            $params[] = $city;
            $types .= "s";
        }

        $sql .= " GROUP BY h.id";

        $stmt = $conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $hotels = array();
        while ($row = $result->fetch_assoc()) {
            $row['amenities'] = $row['amenities'] ? explode(',', $row['amenities']) : array();
            $hotels[] = $row;
        }

        echo json_encode([
            'success' => true,
            'hotels' => $hotels,
            'total' => count($hotels)
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
?>
