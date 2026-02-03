<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

$username = 'schooladmin';
$password = 'schooladmin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password_hash = :hash, must_change_password = 0 WHERE username = :username";
$stmt = $db->prepare($sql);
$stmt->bindParam(':hash', $hash);
$stmt->bindParam(':username', $username);

if ($stmt->execute()) {
    echo "Password updated successfully for user: $username\n";
} else {
    echo "Error updating password.\n";
}
