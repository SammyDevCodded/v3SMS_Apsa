<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

echo "--- Audit Logs Schema ---\n";
$stmt = $conn->query("DESCRIBE audit_logs");
print_r($stmt->fetchAll(PDO::FETCH_COLUMN));

echo "\n--- Last Audit Log Entry ---\n";
$stmt = $conn->query("SELECT * FROM audit_logs ORDER BY id DESC LIMIT 1");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
