<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/GradingScheme.php';
require_once __DIR__ . '/../src/Models/Assessment.php';
require_once __DIR__ . '/../src/Models/Score.php';
require_once __DIR__ . '/../src/Models/ClassSubject.php';
require_once __DIR__ . '/../src/Models/StudentClass.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/AcademicYear.php';
require_once __DIR__ . '/../src/Models/Term.php';
require_once __DIR__ . '/../src/Models/SchoolClass.php';
require_once __DIR__ . '/../src/Models/Subject.php';

use App\Models\Score;
use App\Models\Assessment;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\User;

echo "1. Setup for Report Test...\n";
// Assume data exists from previous tests (Year, Term, Assessment, Student, Score)
$yearModel = new AcademicYear();
$activeYear = $yearModel->getActive();
$termModel = new Term();
$activeTerm = $termModel->getActive();

if (!$activeYear || !$activeTerm) die("[FAIL] No active session.\n");

// Find an assessment
$db = new \App\Config\Database();
$conn = $db->connect();
$stmt = $conn->query("SELECT id FROM assessments LIMIT 1");
$assessment = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$assessment) die("[FAIL] No assessment found.\n");
$assessmentId = $assessment['id'];

// Find a student with score
$scoreModel = new Score();
$scores = $scoreModel->getByAssessment($assessmentId);
if (empty($scores)) die("[FAIL] No scores found for assessment.\n");
$studentId = $scores[0]['student_id'];

echo "   Assessment ID: $assessmentId\n";
echo "   Student ID: $studentId\n";

echo "\n2. Testing Approval...\n";
// Unapprove first to test
$conn->exec("UPDATE scores SET is_approved = 0 WHERE assessment_id = $assessmentId");

$report = $scoreModel->getStudentReport($studentId, $activeYear['id'], $activeTerm['id']);
if (empty($report)) {
    echo "   [PASS] Unapproved scores not in report.\n";
} else {
    echo "   [FAIL] Unapproved scores appear in report!\n";
}

// Approve
$scoreModel->approve($assessmentId);
$report = $scoreModel->getStudentReport($studentId, $activeYear['id'], $activeTerm['id']);

if (!empty($report)) {
    echo "   [PASS] Approved scores appear in report.\n";
    echo "   Score: " . $report[0]['score_obtained'] . "\n";
} else {
    echo "   [FAIL] Approved scores missing from report.\n";
}
