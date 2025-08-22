<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        getUserProfile($conn, $_GET['id']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    updateUserProfile($conn, $data);
}

function getUserProfile($conn, $userId) {
    $userId = $conn->real_escape_string($userId);
    $query = "SELECT id, email, created_at FROM users WHERE id = '$userId'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Get booking statistics
        $statsQuery = "SELECT 
            COUNT(*) as total_bookings,
            COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as confirmed_bookings,
            COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_bookings
            FROM bookings 
            WHERE user_id = '$userId'";
        
        $statsResult = $conn->query($statsQuery);
        $stats = $statsResult->fetch_assoc();
        
        $user['statistics'] = $stats;
        
        echo json_encode(['success' => true, 'user' => $user]);
    } else {
        echo json_encode(['error' => 'User not found']);
    }
}

function updateUserProfile($conn, $data) {
    $userId = $conn->real_escape_string($data['id']);
    $email = $conn->real_escape_string($data['email']);
    
    // Check if email is already taken by another user
    $checkQuery = "SELECT id FROM users WHERE email = '$email' AND id != '$userId'";
    $checkResult = $conn->query($checkQuery);
    
    if ($checkResult->num_rows > 0) {
        echo json_encode(['error' => 'Email already taken']);
        return;
    }
    
    $query = "UPDATE users SET email = '$email' WHERE id = '$userId'";
    
    if ($conn->query($query)) {
        echo json_encode([
            'success' => true,
            'message' => 'Profile updated successfully'
        ]);
    } else {
        echo json_encode(['error' => 'Failed to update profile']);
    }
}
?>
