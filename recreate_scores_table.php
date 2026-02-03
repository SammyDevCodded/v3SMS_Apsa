<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    // Drop existing table
    $db->exec("DROP TABLE IF EXISTS scores");
    
    // Create new table
    $sql = "CREATE TABLE scores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        class_subject_id INT NOT NULL,
        exam_session_id INT NOT NULL,
        class_score DECIMAL(5,2) NULL,
        exam_score DECIMAL(5,2) NULL,
        total_score DECIMAL(5,2) NULL,
        grade VARCHAR(5) NULL,
        remark VARCHAR(255) NULL,
        status ENUM('draft', 'submitted', 'approved', 'rejected') DEFAULT 'draft',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_score (student_id, class_subject_id, exam_session_id),
        FOREIGN KEY (student_id) REFERENCES users(id),
        FOREIGN KEY (class_subject_id) REFERENCES class_subjects(id),
        FOREIGN KEY (exam_session_id) REFERENCES exam_sessions(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $db->exec($sql);
    echo "Scores table recreated successfully.\n";
} catch (PDOException $e) {
    echo "Error recreating table: " . $e->getMessage() . "\n";
}
