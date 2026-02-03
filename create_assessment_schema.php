<?php
require_once __DIR__ . '/src/Config/Database.php';
use App\Config\Database;

$database = new Database();
$db = $database->connect();

try {
    $db->beginTransaction();

    // 1. Modify class_subjects table
    // Check if columns exist before adding to avoid errors on re-run
    $checkCols = $db->query("SHOW COLUMNS FROM class_subjects LIKE 'assessment_type'");
    if ($checkCols->rowCount() == 0) {
        $sql = "ALTER TABLE class_subjects 
                ADD COLUMN assessment_type ENUM('combined', 'exam_only') DEFAULT 'combined',
                ADD COLUMN class_score_weight INT DEFAULT 30,
                ADD COLUMN exam_score_weight INT DEFAULT 70";
        $db->exec($sql);
        echo "Modified class_subjects table.\n";
    }

    // 2. Create exam_sessions table
    $sql = "CREATE TABLE IF NOT EXISTS exam_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        academic_year_id INT NOT NULL,
        term_id INT NOT NULL,
        name VARCHAR(100) NOT NULL,
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        status ENUM('active', 'closed') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
        FOREIGN KEY (term_id) REFERENCES terms(id)
    )";
    $db->exec($sql);
    echo "Created exam_sessions table.\n";

    // 3. Create scores table
    $sql = "CREATE TABLE IF NOT EXISTS scores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        class_subject_id INT NOT NULL,
        exam_session_id INT NOT NULL,
        class_score DECIMAL(5,2) NULL,
        exam_score DECIMAL(5,2) NULL,
        grade VARCHAR(2) NULL,
        status ENUM('draft', 'submitted', 'approved') DEFAULT 'draft',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        FOREIGN KEY (class_subject_id) REFERENCES class_subjects(id) ON DELETE CASCADE,
        FOREIGN KEY (exam_session_id) REFERENCES exam_sessions(id) ON DELETE CASCADE,
        UNIQUE KEY unique_score_entry (student_id, class_subject_id, exam_session_id)
    )";
    $db->exec($sql);
    echo "Created scores table.\n";

    $db->commit();
    echo "Assessment schema updates completed successfully.\n";

} catch (PDOException $e) {
    $db->rollBack();
    echo "Error creating schema: " . $e->getMessage() . "\n";
}
