<?php
require_once __DIR__ . '/src/Config/Database.php';

use App\Config\Database;

$database = new Database();
$conn = $database->connect();

try {
    // 1. Add photo column to users table if it doesn't exist
    $checkColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'photo'");
    if ($checkColumn->rowCount() == 0) {
        $conn->exec("ALTER TABLE users ADD COLUMN photo VARCHAR(255) DEFAULT NULL AFTER email");
        echo "Added 'photo' column to users table.\n";
    } else {
        echo "'photo' column already exists in users table.\n";
    }

    // 2. Create attendance_summary table
    $sql = "CREATE TABLE IF NOT EXISTS attendance_summary (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        academic_year_id INT NOT NULL,
        term_id INT NOT NULL,
        days_present INT DEFAULT 0,
        days_opened INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id),
        FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
        FOREIGN KEY (term_id) REFERENCES terms(id),
        UNIQUE KEY unique_attendance (student_id, academic_year_id, term_id)
    )";
    $conn->exec($sql);
    echo "Created/Verified 'attendance_summary' table.\n";

    // 3. Create report_comments table
    $sql = "CREATE TABLE IF NOT EXISTS report_comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        academic_year_id INT NOT NULL,
        term_id INT NOT NULL,
        teacher_comment TEXT,
        headmaster_comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id),
        FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
        FOREIGN KEY (term_id) REFERENCES terms(id),
        UNIQUE KEY unique_comment (student_id, academic_year_id, term_id)
    )";
    $conn->exec($sql);
    echo "Created/Verified 'report_comments' table.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
