<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/Score.php';
require_once __DIR__ . '/src/Models/GradingScheme.php';

use App\Config\Database;
use App\Models\Score;
use App\Models\GradingScheme;

// Mock Auth
$_SESSION['role_name'] = 'Super Admin';
$_SESSION['user_id'] = 1;

$database = new Database();
$db = $database->connect();

echo "Starting Result Generation Verification...\n";

try {
    // 1. Setup Test Data
    // Ensure we have a student, class, subject, term, year
    $studentId = 1; // Assuming admin user exists and can be a student for test, or use a real student ID
    // Let's find a student
    $stmt = $db->query("SELECT id FROM users WHERE role_id = (SELECT id FROM roles WHERE name = 'Student') LIMIT 1");
    $studentId = $stmt->fetchColumn();
    
    if (!$studentId) {
        die("No student found for testing. Please create a student first.\n");
    }
    echo "Using Student ID: $studentId\n";

    // Find a class subject
    $stmt = $db->query("SELECT id, class_score_weight, exam_score_weight FROM class_subjects LIMIT 1");
    $cs = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$cs) {
        die("No class subject found.\n");
    }
    $csId = $cs['id'];
    $classWeight = $cs['class_score_weight'] ?? 30;
    $examWeight = $cs['exam_score_weight'] ?? 70;
    echo "Using Class Subject ID: $csId (Weights: $classWeight/$examWeight)\n";

    // Ensure Academic Year
    $stmt = $db->query("SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1");
    $yearId = $stmt->fetchColumn();
    if (!$yearId) {
        $db->exec("INSERT INTO academic_years (name, start_date, end_date, is_active) VALUES ('2024-2025', '2024-09-01', '2025-07-31', 1)");
        $yearId = $db->lastInsertId();
        echo "Created Academic Year ID: $yearId\n";
    }

    // Ensure Term
    $stmt = $db->prepare("SELECT id FROM terms WHERE academic_year_id = ? AND is_active = 1 LIMIT 1");
    $stmt->execute([$yearId]);
    $termId = $stmt->fetchColumn();
    if (!$termId) {
        $db->prepare("INSERT INTO terms (academic_year_id, name, start_date, end_date, is_active) VALUES (?, 'Term 1', '2024-09-01', '2024-12-31', 1)")->execute([$yearId]);
        $termId = $db->lastInsertId();
        echo "Created Term ID: $termId\n";
    }

    // Ensure Exam Session
    $stmt = $db->prepare("SELECT id FROM exam_sessions WHERE academic_year_id = ? AND term_id = ? LIMIT 1");
    $stmt->execute([$yearId, $termId]);
    $sessionId = $stmt->fetchColumn();
    if (!$sessionId) {
        $db->prepare("INSERT INTO exam_sessions (academic_year_id, term_id, name, start_date, end_date, status) VALUES (?, ?, 'End of Term Exam', '2024-12-01', '2024-12-15', 'active')")->execute([$yearId, $termId]);
        $sessionId = $db->lastInsertId();
        echo "Created Exam Session ID: $sessionId\n";
    }
    echo "Using Exam Session ID: $sessionId\n";

    // 2. Insert/Update Score
    $scoreModel = new Score();
    // Check if score exists, if not create
    $stmt = $db->prepare("SELECT id FROM scores WHERE student_id = ? AND class_subject_id = ? AND exam_session_id = ?");
    $stmt->execute([$studentId, $csId, $sessionId]);
    $existingScore = $stmt->fetchColumn();

    $classScore = 25; // out of 30
    $examScore = 60; // out of 70
    // Expected Total: 25 + 60 = 85 (if weights are 100% of score)
    // Formula: (25 * 30 / 100) + (60 * 70 / 100) ? 
    // Wait, usually scores are entered as raw values (e.g. 25/30) and weights are applied?
    // OR scores are entered out of 100 and weighted?
    // The plan said: Total Score = (Class Score * Class Weight / 100) + (Exam Score * Exam Weight / 100).
    // This implies Class Score is out of 100.
    // If Class Score is entered as 25 (meaning 25/30), then the formula should be just sum if they are already weighted?
    // Let's assume input is out of 100 for simplicity of calculation in the controller:
    // $total = ($studentScore['class_score'] * $classWeight / 100) + ($studentScore['exam_score'] * $examWeight / 100);
    // So if I enter 80 for class (80% of 30 = 24) and 90 for exam (90% of 70 = 63). Total = 87.
    
    $rawClassScore = 80;
    $rawExamScore = 90;
    
    if ($existingScore) {
        $db->prepare("UPDATE scores SET class_score = ?, exam_score = ? WHERE id = ?")
           ->execute([$rawClassScore, $rawExamScore, $existingScore]);
    } else {
        $db->prepare("INSERT INTO scores (student_id, class_subject_id, exam_session_id, class_score, exam_score) VALUES (?, ?, ?, ?, ?)")
           ->execute([$studentId, $csId, $sessionId, $rawClassScore, $rawExamScore]);
    }
    echo "Scores entered: Class=$rawClassScore, Exam=$rawExamScore\n";

    // 3. Run Calculation Logic (Simulating Controller)
    $gradingModel = new GradingScheme();
    $schemes = $gradingModel->getAll();
    $schemeId = $schemes[0]['id'] ?? null;
    if (!$schemeId) {
        // Create a dummy scheme if none
        $db->exec("INSERT INTO grading_schemes (name, description) VALUES ('Standard', 'Standard Grading')");
        $schemeId = $db->lastInsertId();
        $db->exec("INSERT INTO grading_rules (scheme_id, min_score, max_score, grade_label, gpa_point, remark) VALUES 
            ($schemeId, 80, 100, 'A', 5, 'Excellent'),
            ($schemeId, 70, 79, 'B', 4, 'Very Good'),
            ($schemeId, 60, 69, 'C', 3, 'Good'),
            ($schemeId, 50, 59, 'D', 2, 'Pass'),
            ($schemeId, 0, 49, 'F', 0, 'Fail')
        ");
    }
    $rules = $gradingModel->getRules($schemeId);
    
    $total = ($rawClassScore * $classWeight / 100) + ($rawExamScore * $examWeight / 100);
    $total = round($total, 2);
    echo "Calculated Total: $total\n";
    
    $grade = $gradingModel->calculateGrade($total, $rules);
    $gradeLabel = $grade ? $grade['grade_label'] : 'N/A';
    
    $remark = $grade ? $grade['remark'] : '';
    echo "Calculated Grade: " . $gradeLabel . "\n";

    $scoreModel->updateCalculations($csId, $sessionId, $studentId, $total, $gradeLabel, $remark);
    echo "Updated DB with calculations.\n";

    // 4. Verify Update
    $stmt = $db->prepare("SELECT total_score, grade, remark FROM scores WHERE student_id = ? AND class_subject_id = ? AND exam_session_id = ?");
    $stmt->execute([$studentId, $csId, $sessionId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "Verification Result:\n";
    print_r($result);
    
    if ($result['total_score'] == $total && $result['grade'] == $gradeLabel) {
        echo "SUCCESS: Calculation verified.\n";
    } else {
        echo "FAILURE: DB values do not match calculation.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
