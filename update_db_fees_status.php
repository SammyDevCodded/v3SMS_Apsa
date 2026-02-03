<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

try {
    $database = new Database();
    $db = $database->connect();
    
    // Check if column exists
    $stmt = $db->prepare("SHOW COLUMNS FROM student_fees LIKE 'status'");
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE student_fees ADD COLUMN status ENUM('active', 'carried_forward') DEFAULT 'active' AFTER is_fully_paid";
        $db->exec($sql);
        echo "Successfully added 'status' column to 'student_fees' table.\n";
    } else {
        echo "Column 'status' already exists in 'student_fees' table.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
