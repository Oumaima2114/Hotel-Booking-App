<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get all hotels or a specific hotel
    if (isset($_GET['id'])) {
        getHotelById($conn, $_GET['id']);
    } else {
        getAllHotels($conn);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add a new hotel
    $data = json_decode(file_get_contents('php://input'), true);
    addHotel($conn, $data);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Delete a hotel
    $id = $_GET['id'];
    deleteHotel($conn, $id);
}

function getAllHotels($conn) {
    $query = "SELECT * FROM hotels";
    $result = $conn->query($query);
    
    $hotels = [];
    while ($row = $result->fetch_assoc()) {
        $hotels[] = $row;
    }
    
    echo json_encode(['success' => true, 'hotels' => $hotels]);
}

function getHotelById($conn, $id) {
    $id = $conn->real_escape_string($id);
    $query = "SELECT * FROM hotels WHERE id = '$id'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $hotel = $result->fetch_assoc();
        echo json_encode(['success' => true, 'hotel' => $hotel]);
    } else {
        echo json_encode(['error' => 'Hotel not found']);
    }
}

function addHotel($conn, $data) {
    $name = $conn->real_escape_string($data['name']);
    $description = $conn->real_escape_string($data['description']);
    $price = $conn->real_escape_string($data['price']);
    $location = $conn->real_escape_string($data['location']);
    $image_url = $conn->real_escape_string($data['image_url']);
    
    $query = "INSERT INTO hotels (name, description, price, location, image_url) 
              VALUES ('$name', '$description', '$price', '$location', '$image_url')";
    
    if ($conn->query($query)) {
        echo json_encode([
            'success' => true,
            'message' => 'Hotel added successfully'
        ]);
    } else {
        echo json_encode(['error' => 'Failed to add hotel']);
    }
}

function deleteHotel($conn, $id) {
    $id = $conn->real_escape_string($id);
    $query = "DELETE FROM hotels WHERE id = '$id'";
    
    if ($conn->query($query)) {
        echo json_encode(['success' => true, 'message' => 'Hotel deleted successfully']);
    } else {
        echo json_encode(['error' => 'Failed to delete hotel: ' . $conn->error]);
    }
}
?>
