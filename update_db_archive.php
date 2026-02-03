<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

$database = new Database();
$conn = $database->connect();

try {
    // 1. Add category column to audit_logs table if it doesn't exist
    $checkColumn = $conn->query("SHOW COLUMNS FROM audit_logs LIKE 'category'");
    if ($checkColumn->rowCount() == 0) {
        $conn->exec("ALTER TABLE audit_logs ADD COLUMN category VARCHAR(50) DEFAULT 'SYSTEM' AFTER user_id");
        echo "Added 'category' column to audit_logs table.\n";
    } else {
        echo "'category' column already exists in audit_logs table.\n";
    }

    // 2. Add term_id column to audit_logs table if it doesn't exist
    $checkColumn = $conn->query("SHOW COLUMNS FROM audit_logs LIKE 'term_id'");
    if ($checkColumn->rowCount() == 0) {
        $conn->exec("ALTER TABLE audit_logs ADD COLUMN term_id INT DEFAULT NULL AFTER category");
        // Add foreign key if terms table exists (it should)
        $conn->exec("ALTER TABLE audit_logs ADD CONSTRAINT fk_audit_term FOREIGN KEY (term_id) REFERENCES terms(id) ON DELETE SET NULL");
        echo "Added 'term_id' column to audit_logs table.\n";
    } else {
        echo "'term_id' column already exists in audit_logs table.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
