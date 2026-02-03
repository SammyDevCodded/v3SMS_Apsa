<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

try {
    $conn->beginTransaction();

    $tables = ['payments', 'student_fees', 'student_classes', 'scores', 'student_guardians'];

    foreach ($tables as $table) {
        // Check if table exists
        $check = $conn->query("SHOW TABLES LIKE '$table'");
        if ($check->rowCount() > 0) {
            echo "Updating $table...\n";
            // Update student_id to point to students.id instead of users.id
            // Logic: The current student_id is actually the user_id. 
            // We match it with students.user_id to get students.id.
            $sql = "UPDATE $table t
                    JOIN students s ON t.student_id = s.user_id
                    SET t.student_id = s.id";
            $conn->exec($sql);
            echo "Updated $table.\n";
            
            // Optional: Add FK constraint (might fail if there are orphan records)
            // $conn->exec("ALTER TABLE $table ADD CONSTRAINT fk_{$table}_student FOREIGN KEY (student_id) REFERENCES students(id)");
        }
    }

    $conn->commit();
    echo "Foreign keys updated successfully.\n";

} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
