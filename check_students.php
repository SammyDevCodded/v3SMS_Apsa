<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

echo "All Students with User Details:\n";
$sql = "SELECT s.id, s.admission_number, u.first_name, u.last_name, u.username 
        FROM students s 
        JOIN users u ON s.user_id = u.id";
$stmt = $conn->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($data)) {
    echo "No students found.\n";
} else {
    foreach ($data as $row) {
        print_r($row);
    }
}
