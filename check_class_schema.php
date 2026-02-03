<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

$tables = ['classes', 'subjects', 'class_subjects', 'student_classes'];

foreach ($tables as $table) {
    echo "Table: $table\n";
    try {
        $stmt = $db->query("DESCRIBE $table");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        foreach ($columns as $col) {
            echo "- $col\n";
        }
    } catch (Exception $e) {
        echo "Error describing $table: " . $e->getMessage() . "\n";
    }
    echo "\n";
}
