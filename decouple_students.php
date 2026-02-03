<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

echo "Starting Decoupling Migration...\n";

try {
    // 1. Add columns to students table
    echo "Adding columns to students table...\n";
    $columns = [
        "ADD COLUMN first_name VARCHAR(100) NOT NULL AFTER user_id",
        "ADD COLUMN last_name VARCHAR(100) NOT NULL AFTER first_name",
        "ADD COLUMN email VARCHAR(150) NULL AFTER last_name",
        "ADD COLUMN phone VARCHAR(20) NULL AFTER email"
    ];
    
    foreach ($columns as $col) {
        try {
            $conn->exec("ALTER TABLE students $col");
            echo "Executed: $col\n";
        } catch (PDOException $e) {
            // Ignore if column exists
            if (strpos($e->getMessage(), 'Duplicate column') !== false) {
                echo "Column already exists, skipping.\n";
            } else {
                throw $e;
            }
        }
    }

    // 2. Make user_id nullable
    echo "Making user_id nullable...\n";
    $conn->exec("ALTER TABLE students MODIFY COLUMN user_id INT NULL");

    // 3. Migrate data from users to students
    echo "Migrating data from users to students...\n";
    $sql = "UPDATE students s 
            JOIN users u ON s.user_id = u.id 
            SET s.first_name = u.first_name, 
                s.last_name = u.last_name, 
                s.email = u.email, 
                s.phone = u.phone 
            WHERE s.first_name IS NULL OR s.first_name = ''";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    echo "Migrated " . $stmt->rowCount() . " records.\n";

    echo "Migration Complete.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
