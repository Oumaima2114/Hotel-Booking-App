<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once 'config.php';

// Gérer les requêtes OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Obtenir l'ID de l'utilisateur à partir des en-têtes
function getUserId() {
    $headers = apache_request_headers();
    if (isset($headers['Authorization'])) {
        return $headers['Authorization'];
    }
    throw new Exception('User not authenticated');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $userId = getUserId();
        $query = "SELECT b.*, h.name as hotel_name, h.image as hotel_image 
                 FROM bookings b 
                 JOIN hotels h ON b.hotel_id = h.id 
                 WHERE b.user_id = ?
                 ORDER BY b.check_in_date DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $bookings = [];
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
        
        echo json_encode(['success' => true, 'bookings' => $bookings]);
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $data['user_id'];
        $hotelId = $data['hotel_id'];
        $checkIn = $data['check_in_date'];
        $checkOut = $data['check_out_date'];
        $totalPrice = $data['total_price'];
        
        // Vérifier la disponibilité
        $query = "SELECT COUNT(*) as count FROM bookings 
                 WHERE hotel_id = ? 
                 AND ((check_in_date BETWEEN ? AND ?) 
                 OR (check_out_date BETWEEN ? AND ?))";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sssss', $hotelId, $checkIn, $checkOut, $checkIn, $checkOut);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            throw new Exception('Ces dates ne sont pas disponibles');
        }
        
        // Créer la réservation
        $query = "INSERT INTO bookings (user_id, hotel_id, check_in_date, check_out_date, total_price) 
                 VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssssd', $userId, $hotelId, $checkIn, $checkOut, $totalPrice);
        
        if ($stmt->execute()) {
            $bookingId = $stmt->insert_id;
            echo json_encode([
                'success' => true, 
                'message' => 'Réservation créée avec succès',
                'booking_id' => $bookingId
            ]);
        } else {
            throw new Exception('Erreur lors de la création de la réservation');
        }
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        $bookingId = $_GET['id'];
        $checkIn = $data['check_in_date'];
        $checkOut = $data['check_out_date'];
        
        // Vérifier la disponibilité
        $query = "SELECT COUNT(*) as count FROM bookings 
                 WHERE hotel_id = (SELECT hotel_id FROM bookings WHERE id = ?) 
                 AND id != ? 
                 AND ((check_in_date BETWEEN ? AND ?) 
                 OR (check_out_date BETWEEN ? AND ?))";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssssss', $bookingId, $bookingId, $checkIn, $checkOut, $checkIn, $checkOut);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] > 0) {
            throw new Exception('Ces dates ne sont pas disponibles');
        }
        
        // Mettre à jour la réservation
        $query = "UPDATE bookings SET check_in_date = ?, check_out_date = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sss', $checkIn, $checkOut, $bookingId);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true, 
                'message' => 'Réservation mise à jour avec succès'
            ]);
        } else {
            throw new Exception('Erreur lors de la mise à jour de la réservation');
        }
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    try {
        $bookingId = $_GET['id'];
        
        $query = "DELETE FROM bookings WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $bookingId);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true, 
                'message' => 'Réservation supprimée avec succès'
            ]);
        } else {
            throw new Exception('Erreur lors de la suppression de la réservation');
        }
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

$conn->close();
?>
