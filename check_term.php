<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

echo "--- Column Check ---\n";
$stmt = $conn->query("SHOW COLUMNS FROM audit_logs LIKE 'term_id'");
print_r($stmt->fetch(PDO::FETCH_ASSOC));

echo "\n--- Value Check ---\n";
$stmt = $conn->query("SELECT term_id FROM audit_logs ORDER BY id DESC LIMIT 1");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
