<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

try {
    $database = new Database();
    $db = $database->connect();
    
    // Check if column exists
    $stmt = $db->prepare("SHOW COLUMNS FROM fee_structures LIKE 'fee_type'");
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE fee_structures ADD COLUMN fee_type ENUM('Tuition', 'Feeding', 'Transport', 'Other') NOT NULL DEFAULT 'Other' AFTER name";
        $db->exec($sql);
        echo "Successfully added 'fee_type' column to 'fee_structures' table.\n";
    } else {
        echo "Column 'fee_type' already exists in 'fee_structures' table.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
