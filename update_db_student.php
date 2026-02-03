<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

try {
    $database = new Database();
    $db = $database->connect();
    
    // Check if column exists
    $stmt = $db->prepare("SHOW COLUMNS FROM users LIKE 'admission_number'");
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE users ADD COLUMN admission_number VARCHAR(50) UNIQUE AFTER phone";
        $db->exec($sql);
        echo "Successfully added 'admission_number' column to 'users' table.\n";
    } else {
        echo "Column 'admission_number' already exists.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
