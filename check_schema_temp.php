<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = (new Database())->connect();
$stmt = $db->query("DESCRIBE students");
$columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (in_array('admission_date', $columns)) {
    echo "Column 'admission_date' exists.";
} else {
    echo "Column 'admission_date' MISSING.";
}
