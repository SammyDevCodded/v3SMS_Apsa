<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

try {
    $database = new Database();
    $db = $database->connect();
    
    // Check if column exists
    $stmt = $db->prepare("SHOW COLUMNS FROM scores LIKE 'status'");
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE scores ADD COLUMN status ENUM('draft', 'submitted', 'approved', 'rejected') DEFAULT 'draft' AFTER is_approved";
        $db->exec($sql);
        echo "Successfully added 'status' column to 'scores' table.\n";
    } else {
        echo "Column 'status' already exists in 'scores' table.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
