<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

try {
    $sql = "ALTER TABLE scores ADD COLUMN is_approved BOOLEAN DEFAULT FALSE AFTER remarks";
    $conn->exec($sql);
    echo "Database updated successfully.\n";
} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage() . "\n";
}
