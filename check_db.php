<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

$database = new Database();
$db = $database->connect();

echo "Tables in database:\n";
$stmt = $db->query("SHOW TABLES");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
print_r($tables);

if (in_array('users', $tables)) {
    echo "\nColumns in users table:\n";
    $stmt = $db->query("DESCRIBE users");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if (in_array('student_parents', $tables)) {
    echo "\nColumns in student_parents table:\n";
    $stmt = $db->query("DESCRIBE student_parents");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} else {
    echo "\nstudent_parents table does NOT exist.\n";
}

if (in_array('roles', $tables)) {
    echo "\nRoles:\n";
    $stmt = $db->query("SELECT * FROM roles");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
}
