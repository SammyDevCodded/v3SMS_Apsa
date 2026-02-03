<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

$username = 'schooladmin';
$password = 'schooladmin123';

$sql = "SELECT * FROM users WHERE username = :username";
$stmt = $db->prepare($sql);
$stmt->bindParam(':username', $username);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "User found: " . $user['username'] . "\n";
    if (password_verify($password, $user['password_hash'])) {
        echo "Password verification SUCCESS.\n";
    } else {
        echo "Password verification FAILED.\n";
    }
} else {
    echo "User not found.\n";
}
