<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    $sql = "ALTER TABLE users 
            ADD COLUMN dob DATE NULL,
            ADD COLUMN nationality VARCHAR(100) NULL,
            ADD COLUMN address TEXT NULL,
            ADD COLUMN profile_pic VARCHAR(255) NULL,
            ADD COLUMN medical_notes TEXT NULL";
    
    $db->exec($sql);
    echo "Columns added successfully.\n";
} catch (PDOException $e) {
    echo "Error adding columns: " . $e->getMessage() . "\n";
}
