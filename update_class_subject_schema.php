<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    $db->beginTransaction();

    // 1. Create subject_teachers table
    $sql = "CREATE TABLE IF NOT EXISTS subject_teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        class_subject_id INT NOT NULL,
        teacher_id INT NOT NULL,
        is_primary TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (class_subject_id) REFERENCES class_subjects(id) ON DELETE CASCADE,
        FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $db->exec($sql);
    echo "Created subject_teachers table.\n";

    // 2. Update classes table
    // Check if columns exist first to avoid errors on re-run
    $stmt = $db->query("SHOW COLUMNS FROM classes LIKE 'status'");
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE classes 
                ADD COLUMN status ENUM('Active', 'Inactive') DEFAULT 'Active',
                ADD COLUMN class_teacher_id INT NULL,
                ADD FOREIGN KEY (class_teacher_id) REFERENCES users(id) ON DELETE SET NULL";
        $db->exec($sql);
        echo "Updated classes table.\n";
    } else {
        echo "classes table already updated.\n";
    }

    // 3. Update subjects table
    $stmt = $db->query("SHOW COLUMNS FROM subjects LIKE 'category'");
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE subjects 
                ADD COLUMN category ENUM('Core', 'Elective', 'Other') DEFAULT 'Core',
                ADD COLUMN department VARCHAR(100) NULL,
                ADD COLUMN status ENUM('Active', 'Inactive') DEFAULT 'Active'";
        $db->exec($sql);
        echo "Updated subjects table.\n";
    } else {
        echo "subjects table already updated.\n";
    }

    // 4. Migrate existing teacher assignments (Optional/One-time)
    // If class_subjects has teacher_id, move to subject_teachers
    $stmt = $db->query("SHOW COLUMNS FROM class_subjects LIKE 'teacher_id'");
    if ($stmt->rowCount() > 0) {
        $sql = "INSERT INTO subject_teachers (class_subject_id, teacher_id, is_primary)
                SELECT id, teacher_id, 1 FROM class_subjects WHERE teacher_id IS NOT NULL";
        $db->exec($sql);
        echo "Migrated existing teacher assignments.\n";
        
        // We might want to drop teacher_id later, but keep for now for safety
    }

    $db->commit();
    echo "Schema updates completed successfully.\n";

} catch (PDOException $e) {
    $db->rollBack();
    echo "Error updating schema: " . $e->getMessage() . "\n";
}
