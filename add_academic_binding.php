<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

try {
    $conn->beginTransaction();

    $tables = ['class_subjects', 'assessments', 'scores', 'subject_teachers'];

    foreach ($tables as $table) {
        // Check if columns exist
        $stmt = $conn->query("SHOW COLUMNS FROM $table LIKE 'academic_year_id'");
        if ($stmt->rowCount() == 0) {
            echo "Adding academic_year_id to $table...\n";
            $conn->exec("ALTER TABLE $table ADD COLUMN academic_year_id INT NULL");
            $conn->exec("ALTER TABLE $table ADD CONSTRAINT fk_{$table}_year FOREIGN KEY (academic_year_id) REFERENCES academic_years(id)");
        }

        $stmt = $conn->query("SHOW COLUMNS FROM $table LIKE 'term_id'");
        if ($stmt->rowCount() == 0) {
            echo "Adding term_id to $table...\n";
            $conn->exec("ALTER TABLE $table ADD COLUMN term_id INT NULL");
            $conn->exec("ALTER TABLE $table ADD CONSTRAINT fk_{$table}_term FOREIGN KEY (term_id) REFERENCES terms(id)");
        }
    }

    $conn->commit();
    echo "Academic binding columns added successfully.\n";

} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
