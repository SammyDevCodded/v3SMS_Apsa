<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

$tables = [
    'users', 
    'classes', 
    'subjects', 
    'student_classes', 
    'assessments', 
    'scores', 
    'subject_teachers'
];

foreach ($tables as $table) {
    echo "Table: $table\n";
    try {
        $stmt = $conn->query("DESCRIBE $table");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        // Check for academic_year_id and term_id
        $hasYear = in_array('academic_year_id', $columns) ? 'YES' : 'NO';
        $hasTerm = in_array('term_id', $columns) ? 'YES' : 'NO';
        echo "  academic_year_id: $hasYear\n";
        echo "  term_id: $hasTerm\n";
        // print_r($columns); // Optional: print all columns if needed
    } catch (PDOException $e) {
        echo "Error describing $table: " . $e->getMessage() . "\n";
    }
    echo "-----------------------------------\n";
}
