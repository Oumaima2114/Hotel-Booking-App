<?php
require_once 'config.php';

// Création de la table users si elle n'existe pas
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating users table: " . $conn->error);
}

// Création de la table hotels si elle n'existe pas
$sql = "CREATE TABLE IF NOT EXISTS hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    city VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    image_url VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating hotels table: " . $conn->error);
}

// Création de la table amenities si elle n'existe pas
$sql = "CREATE TABLE IF NOT EXISTS amenities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amenity_name VARCHAR(255) NOT NULL UNIQUE
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating amenities table: " . $conn->error);
}

// Création de la table hotel_amenities si elle n'existe pas
$sql = "CREATE TABLE IF NOT EXISTS hotel_amenities (
    hotel_id INT,
    amenity_id INT,
    PRIMARY KEY (hotel_id, amenity_id),
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating hotel_amenities table: " . $conn->error);
}

// Création de la table reviews si elle n'existe pas
$sql = "CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT,
    user_id INT,
    rating INT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating reviews table: " . $conn->error);
}

// Insérer quelques équipements de base
$amenities = [
    'WiFi', 'Piscine', 'Parking', 'Restaurant', 'Climatisation', 
    'Salle de sport', 'Spa', 'Room Service', 'Bar', 'Petit-déjeuner'
];

foreach ($amenities as $amenity) {
    $stmt = $conn->prepare("INSERT IGNORE INTO amenities (amenity_name) VALUES (?)");
    $stmt->bind_param("s", $amenity);
    $stmt->execute();
}

// Insérer quelques hôtels de test si la table est vide
$result = $conn->query("SELECT COUNT(*) as count FROM hotels");
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $hotels = [
        [
            'name' => 'Grand Hôtel Palace',
            'description' => 'Un hôtel luxueux au cœur de la ville',
            'price' => 200.00,
            'city' => 'Paris',
            'location' => 'Centre-ville',
            'image_url' => 'https://example.com/hotel1.jpg',
            'rating' => 4.5
        ],
        [
            'name' => 'Hôtel de la Plage',
            'description' => 'Vue magnifique sur la mer',
            'price' => 150.00,
            'city' => 'Nice',
            'location' => 'Bord de mer',
            'image_url' => 'https://example.com/hotel2.jpg',
            'rating' => 4.2
        ]
    ];

    $stmt = $conn->prepare("INSERT INTO hotels (name, description, price, city, location, image_url, rating) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($hotels as $hotel) {
        $stmt->bind_param("ssdsssd", 
            $hotel['name'], 
            $hotel['description'], 
            $hotel['price'], 
            $hotel['city'], 
            $hotel['location'], 
            $hotel['image_url'], 
            $hotel['rating']
        );
        $stmt->execute();
        
        // Ajouter quelques équipements pour cet hôtel
        $hotelId = $conn->insert_id;
        $randomAmenities = array_rand($amenities, 5); // Sélectionner 5 équipements aléatoires
        
        foreach ($randomAmenities as $amenityIndex) {
            $amenityName = $amenities[$amenityIndex];
            $conn->query("INSERT INTO hotel_amenities (hotel_id, amenity_id) 
                         SELECT $hotelId, id FROM amenities WHERE amenity_name = '$amenityName'");
        }
    }
}

echo "Base de données configurée avec succès!\n";
$conn->close();
?>
