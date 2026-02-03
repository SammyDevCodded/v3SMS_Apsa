<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

try {
    $database = new Database();
    $db = $database->connect();
    
    // Check if table exists
    $stmt = $db->prepare("SHOW TABLES LIKE 'student_parents'");
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $sql = "CREATE TABLE student_parents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            parent_id INT NOT NULL,
            relationship VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES users(id),
            FOREIGN KEY (parent_id) REFERENCES users(id)
        )";
        $db->exec($sql);
        echo "Successfully created 'student_parents' table.\n";
    } else {
        echo "Table 'student_parents' already exists.\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
