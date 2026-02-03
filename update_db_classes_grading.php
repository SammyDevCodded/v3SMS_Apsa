<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

try {
    $database = new Database();
    $db = $database->connect();
    
    // Check if column exists
    $stmt = $db->prepare("SHOW COLUMNS FROM classes LIKE 'grading_scheme_id'");
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE classes ADD COLUMN grading_scheme_id INT AFTER level";
        $db->exec($sql);
        
        $sql = "ALTER TABLE classes ADD CONSTRAINT fk_grading_scheme FOREIGN KEY (grading_scheme_id) REFERENCES grading_schemes(id)";
        $db->exec($sql);
        
        echo "Successfully added 'grading_scheme_id' column to 'classes' table.\n";
    } else {
        echo "Column 'grading_scheme_id' already exists in 'classes' table.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
