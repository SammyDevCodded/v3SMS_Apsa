<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

$tables = [
    'payments' => ['academic_year_id', 'term_id'],
    'student_fees' => ['academic_year_id', 'term_id'],
    'fee_structures' => ['academic_year_id', 'term_id'],
    'audit_logs' => ['academic_year_id', 'term_id']
];

foreach ($tables as $table => $columns) {
    foreach ($columns as $column) {
        try {
            // Check if column exists
            $stmt = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
            if ($stmt->rowCount() == 0) {
                echo "Adding $column to $table...\n";
                $sql = "ALTER TABLE $table ADD COLUMN $column INT DEFAULT NULL";
                // Add foreign key constraint if possible, but for now just the column
                // We can add FKs later or now. Let's try to add FKs for data integrity.
                if ($column == 'academic_year_id') {
                    $sql .= ", ADD CONSTRAINT fk_{$table}_{$column} FOREIGN KEY ($column) REFERENCES academic_years(id)";
                } elseif ($column == 'term_id') {
                    $sql .= ", ADD CONSTRAINT fk_{$table}_{$column} FOREIGN KEY ($column) REFERENCES terms(id)";
                }
                
                $conn->exec($sql);
                echo "Added $column to $table.\n";
            } else {
                echo "Column $column already exists in $table.\n";
            }
        } catch (PDOException $e) {
            echo "Error modifying $table: " . $e->getMessage() . "\n";
        }
    }
}

echo "Database schema update complete.\n";
