<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

$stmt = $conn->query("DESCRIBE payments");
$columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
print_r($columns);
