<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    $db->beginTransaction();

    // Create staff_profiles table
    $sql = "CREATE TABLE IF NOT EXISTS staff_profiles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        staff_type ENUM('teaching', 'non-teaching') NOT NULL,
        department VARCHAR(100) NULL,
        position VARCHAR(100) NULL,
        qualification VARCHAR(255) NULL,
        employment_date DATE NULL,
        shift VARCHAR(50) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_user_staff (user_id)
    )";
    $db->exec($sql);
    echo "Created staff_profiles table.\n";

    $db->commit();
    echo "Staff schema updates completed successfully.\n";

} catch (PDOException $e) {
    $db->rollBack();
    echo "Error creating schema: " . $e->getMessage() . "\n";
}
