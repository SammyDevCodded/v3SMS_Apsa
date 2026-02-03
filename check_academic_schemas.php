<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

$tables = ['users', 'classes', 'subjects', 'class_subjects', 'student_classes', 'assessments', 'scores'];

foreach ($tables as $table) {
    echo "Table: $table\n";
    try {
        $stmt = $conn->query("DESCRIBE $table");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        print_r($columns);
    } catch (PDOException $e) {
        echo "Error describing $table: " . $e->getMessage() . "\n";
    }
    echo "\n-----------------------------------\n";
}
