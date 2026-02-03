<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

$tables = ['users', 'class_subjects', 'exam_sessions', 'students', 'classes', 'subjects']; // Added others just in case

foreach ($tables as $table) {
    try {
        // Check if table exists first
        $check = $db->query("SHOW TABLES LIKE '$table'");
        if ($check->rowCount() > 0) {
            $db->exec("ALTER TABLE $table ENGINE=InnoDB");
            echo "Converted $table to InnoDB.\n";
        } else {
            echo "Table $table does not exist, skipping.\n";
        }
    } catch (PDOException $e) {
        echo "Error converting $table: " . $e->getMessage() . "\n";
    }
}
