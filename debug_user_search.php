<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$db = new Database();
$conn = $db->connect();

$query = "SELECT * FROM users WHERE first_name LIKE '%Opoku%' OR last_name LIKE '%Opoku%' OR first_name LIKE '%Vine%' OR last_name LIKE '%Vine%'";
$stmt = $conn->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h1>User Search Debug</h1>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Username</th><th>First Name</th><th>Last Name</th></tr>";
foreach ($users as $u) {
    echo "<tr>";
    echo "<td>" . $u['id'] . "</td>";
    echo "<td>" . $u['username'] . "</td>";
    echo "<td>" . $u['first_name'] . "</td>";
    echo "<td>" . $u['last_name'] . "</td>";
    echo "</tr>";
}
echo "</table>";
