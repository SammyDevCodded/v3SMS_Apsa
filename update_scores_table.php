<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    $sql = "ALTER TABLE scores 
            ADD COLUMN total_score DECIMAL(5,2) NULL AFTER exam_score,
            ADD COLUMN grade VARCHAR(5) NULL AFTER total_score,
            ADD COLUMN remark VARCHAR(255) NULL AFTER grade";
    
    $db->exec($sql);
    echo "Scores table updated successfully.\n";
} catch (PDOException $e) {
    echo "Error updating table: " . $e->getMessage() . "\n";
}
