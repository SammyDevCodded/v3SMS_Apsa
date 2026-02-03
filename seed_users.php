<?php

require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

$database = new Database();
$conn = $database->connect();

// Create Super Admin
$password = 'password123'; // Default password
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (role_id, username, password_hash, first_name, last_name, email, must_change_password) VALUES 
(1, 'admin', :hash, 'Super', 'Admin', 'admin@school.com', 1)
ON DUPLICATE KEY UPDATE password_hash = :hash";

$stmt = $conn->prepare($sql);
$stmt->bindParam(':hash', $hash);

if($stmt->execute()) {
    echo "Super Admin created successfully.\n";
    echo "Username: admin\n";
    echo "Password: password123\n";
} else {
    echo "Error creating Super Admin.\n";
}
