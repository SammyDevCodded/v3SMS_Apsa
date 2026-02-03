<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = (new Database())->connect();

try {
    $sql = "ALTER TABLE students ADD COLUMN admission_date DATE DEFAULT NULL AFTER admission_number";
    $db->exec($sql);
    echo "Column 'admission_date' added successfully.";
    
    // Update existing records to have today's date or a default if needed
    // $db->exec("UPDATE students SET admission_date = CURDATE() WHERE admission_date IS NULL");
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
