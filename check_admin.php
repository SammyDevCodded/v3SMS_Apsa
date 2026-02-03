<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    echo "Roles:\n";
    $sql = "SELECT * FROM roles";
    $stmt = $db->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }

    echo "\nAdmin User:\n";
    $sql = "SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.username = 'admin'";
    $stmt = $db->query($sql);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    print_r($user);

    if ($user && $user['must_change_password'] == 1) {
        echo "\nAdmin must change password. Setting to 0.\n";
        $updateSql = "UPDATE users SET must_change_password = 0 WHERE username = 'admin'";
        $db->exec($updateSql);
        echo "must_change_password set to 0.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
