<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    echo "Creating student_parents table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS student_parents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        parent_id INT NOT NULL,
        relationship VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "student_parents table created/verified.\n";

    echo "Modifying users table to allow NULLs...\n";
    // We use MODIFY to change column definition. 
    // Note: We must repeat the full definition. Assuming defaults.
    $db->exec("ALTER TABLE users MODIFY dob DATE NULL");
    $db->exec("ALTER TABLE users MODIFY nationality VARCHAR(100) NULL");
    $db->exec("ALTER TABLE users MODIFY address TEXT NULL");
    $db->exec("ALTER TABLE users MODIFY medical_notes TEXT NULL");
    $db->exec("ALTER TABLE users MODIFY admission_number VARCHAR(50) NULL"); 
    echo "users table modified.\n";

    echo "Checking Parent role...\n";
    $stmt = $db->prepare("SELECT id FROM roles WHERE name = 'Parent'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $db->exec("INSERT INTO roles (name, description) VALUES ('Parent', 'Parent or Guardian')");
        echo "Parent role created.\n";
    } else {
        echo "Parent role exists.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
