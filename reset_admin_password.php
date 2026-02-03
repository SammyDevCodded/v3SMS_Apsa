<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    $password = 'password123';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "UPDATE users SET password_hash = :hash, must_change_password = 0 WHERE username = 'admin'";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':hash', $hash);
    
    if ($stmt->execute()) {
        echo "Admin password reset to 'password123' and must_change_password set to 0.\n";
    } else {
        echo "Failed to reset password.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
