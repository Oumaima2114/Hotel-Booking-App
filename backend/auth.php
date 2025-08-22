<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['action'])) {
        switch ($data['action']) {
            case 'login':
                handleLogin($conn, $data);
                break;
            case 'register':
                handleRegister($conn, $data);
                break;
            default:
                echo json_encode(['error' => 'Invalid action']);
        }
    }
}

function handleLogin($conn, $data) {
    if (!isset($data['email']) || !isset($data['password'])) {
        echo json_encode(['error' => 'Email and password are required']);
        return;
    }

    $email = $conn->real_escape_string($data['email']);
    $password = $data['password'];
    
    $query = "SELECT id, email, password FROM users WHERE email = '$email'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            echo json_encode([
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'email' => $user['email']
                ]
            ]);
        } else {
            echo json_encode(['error' => 'Invalid credentials']);
        }
    } else {
        echo json_encode(['error' => 'User not found']);
    }
}

function handleRegister($conn, $data) {
    if (!isset($data['email']) || !isset($data['password'])) {
        echo json_encode(['error' => 'Email and password are required']);
        return;
    }

    $email = $conn->real_escape_string($data['email']);
    $password = $data['password'];

    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['error' => 'Invalid email format']);
        return;
    }

    // Validation du mot de passe
    if (strlen($password) < 6) {
        echo json_encode(['error' => 'Password must be at least 6 characters long']);
        return;
    }

    // Vérifier si l'email existe déjà
    $checkQuery = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($checkQuery);
    
    if ($result->num_rows > 0) {
        echo json_encode(['error' => 'Email already exists']);
        return;
    }

    // Hasher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insérer le nouvel utilisateur
    $query = "INSERT INTO users (email, password) VALUES ('$email', '$hashedPassword')";
    
    if ($conn->query($query)) {
        $userId = $conn->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'User registered successfully',
            'user' => [
                'id' => $userId,
                'email' => $email
            ]
        ]);
    } else {
        echo json_encode(['error' => 'Registration failed: ' . $conn->error]);
    }
}
?>
