<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

try {
    $conn->beginTransaction();

    // 1. Create students table
    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        admission_number VARCHAR(50) UNIQUE,
        dob DATE NULL,
        nationality VARCHAR(100) NULL,
        address TEXT NULL,
        profile_pic VARCHAR(255) NULL,
        medical_notes TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $conn->exec($sql);
    echo "Created students table.\n";

    // 2. Migrate data from users to students
    // Only migrate users with role 'Student' (assuming role_id for Student is known or we join roles)
    // Let's fetch Student role ID first
    $stmt = $conn->query("SELECT id FROM roles WHERE name = 'Student'");
    $roleId = $stmt->fetchColumn();

    if ($roleId) {
        $sql = "INSERT INTO students (user_id, admission_number, dob, nationality, address, profile_pic, medical_notes)
                SELECT id, admission_number, dob, nationality, address, profile_pic, medical_notes
                FROM users
                WHERE role_id = $roleId
                AND id NOT IN (SELECT user_id FROM students)"; // Avoid duplicates
        $conn->exec($sql);
        echo "Migrated student data.\n";
    }

    // 3. Drop columns from users (Optional, but cleaner. Maybe keep admission_number in users for login? Or move login to admission_number?)
    // User said "Student (profiles) not user accounts".
    // Let's keep admission_number in users if it's used for login, but maybe it should be unique in students.
    // For now, I will NOT drop columns to be safe, but I will stop using them in code.
    
    $conn->commit();
    echo "Migration successful.\n";

} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
