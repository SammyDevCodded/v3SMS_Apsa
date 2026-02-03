<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

$stmt = $db->query("SHOW CREATE TABLE users");
$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo $result['Create Table'];
