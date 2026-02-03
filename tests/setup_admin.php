<?php
require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/User.php';

use App\Config\Database;
use App\Models\User;

$db = new Database();
$conn = $db->connect();

// Check if admin exists
$stmt = $conn->prepare("SELECT * FROM users WHERE username = 'admin'");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "Admin user found.\n";
    // Reset password to 'admin123' to be sure
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password_hash = :hash, status = 'active' WHERE id = :id");
    $stmt->bindParam(':hash', $hash);
    $stmt->bindParam(':id', $user['id']);
    $stmt->execute();
    echo "Password reset to 'admin123'.\n";
} else {
    echo "Admin user not found. Creating...\n";
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password_hash, first_name, last_name, email, role, status) 
            VALUES ('admin', :hash, 'Super', 'Admin', 'admin@school.com', 'Super Admin', 'active')";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':hash', $hash);
    $stmt->execute();
    echo "Admin user created.\n";
}

echo "\nCredentials:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
