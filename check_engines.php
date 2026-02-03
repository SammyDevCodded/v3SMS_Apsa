<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

$tables = ['users', 'class_subjects', 'exam_sessions'];

foreach ($tables as $table) {
    $stmt = $db->query("SHOW TABLE STATUS LIKE '$table'");
    $status = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Table: $table, Engine: " . $status['Engine'] . "\n";
}
