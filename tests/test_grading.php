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

use App\Models\GradingScheme;
use App\Models\Assessment;
use App\Models\Score;
use App\Models\ClassSubject;
use App\Models\StudentClass;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\SchoolClass;
use App\Models\Subject;

echo "1. Testing Grading Scheme...\n";
$schemeModel = new GradingScheme();
$schemeData = ['name' => 'WAEC Standard', 'type' => 'letter', 'description' => 'Standard Grading'];

// Create if not exists (simple check by name not implemented in getAll, so just create)
// For test idempotency, we might want to check, but let's just create for now or assume fresh DB for test
$schemeModel->create($schemeData);
$schemes = $schemeModel->getAll();
$schemeId = null;
foreach ($schemes as $s) {
    if ($s['name'] === 'WAEC Standard') {
        $schemeId = $s['id'];
        break;
    }
}

if ($schemeId) {
    echo "   [PASS] Scheme created (ID: $schemeId).\n";
    
    echo "   Adding Rules...\n";
    $ruleData = [
        'scheme_id' => $schemeId,
        'grade_label' => 'A',
        'min_score' => 70,
        'max_score' => 100,
        'remark' => 'Excellent',
        'gpa_point' => 5.0
    ];
    $schemeModel->addRule($ruleData);
    
    $rules = $schemeModel->getRules($schemeId);
    if (count($rules) > 0 && $rules[0]['grade_label'] === 'A') {
        echo "   [PASS] Rule added.\n";
    } else {
        echo "   [FAIL] Rule addition failed.\n";
    }
} else {
    echo "   [FAIL] Scheme creation failed.\n";
}

echo "\n2. Setup for Assessment...\n";
// Need a ClassSubject
$yearModel = new AcademicYear();
$activeYear = $yearModel->getActive();
$termModel = new Term();
$activeTerm = $termModel->getActive();
$classModel = new SchoolClass();
$classes = $classModel->getAll();
$subjectModel = new Subject();
$subjects = $subjectModel->getAll();

if (!$activeYear || !$activeTerm || empty($classes) || empty($subjects)) {
    die("[FAIL] Prerequisites missing (Year/Term/Class/Subject). Run previous tests.\n");
}

$classId = $classes[0]['id'];
$subjectId = $subjects[0]['id'];

$csModel = new ClassSubject();
// Ensure assignment exists
$csData = [
    'academic_year_id' => $activeYear['id'],
    'term_id' => $activeTerm['id'],
    'class_id' => $classId,
    'subject_id' => $subjectId,
    'teacher_id' => null
];
$csModel->assign($csData); 
$assignments = $csModel->getByClass($classId, $activeYear['id'], $activeTerm['id']);
$classSubjectId = null;
foreach ($assignments as $a) {
    if ($a['subject_id'] == $subjectId) {
        $classSubjectId = $a['id'];
        break;
    }
}

if (!$classSubjectId) die("[FAIL] ClassSubject not found.\n");

echo "   Using ClassSubject ID: $classSubjectId\n";

echo "\n3. Testing Assessment Creation...\n";
$assessmentModel = new Assessment();
$assessmentData = [
    'class_subject_id' => $classSubjectId,
    'name' => 'Test 1',
    'max_score' => 20,
    'weight' => 10
];
$assessmentModel->create($assessmentData);
$assessments = $assessmentModel->getByClassSubject($classSubjectId);
$assessmentId = null;
foreach ($assessments as $a) {
    if ($a['name'] === 'Test 1') {
        $assessmentId = $a['id'];
        break;
    }
}

if ($assessmentId) {
    echo "   [PASS] Assessment created (ID: $assessmentId).\n";
} else {
    echo "   [FAIL] Assessment creation failed.\n";
}

echo "\n4. Testing Score Entry...\n";
// Need a student
$scModel = new StudentClass();
$students = $scModel->getStudentsByClass($classId, $activeYear['id']);
if (empty($students)) die("[FAIL] No students in class. Run test_assignments.php.\n");

$studentId = $students[0]['id'];
echo "   Using Student ID: $studentId\n";

$scoreModel = new Score();
if ($scoreModel->enterScore($assessmentId, $studentId, 15.5, 'Good')) {
    echo "   [PASS] Score entered.\n";
    
    $scores = $scoreModel->getByAssessment($assessmentId);
    $foundScore = false;
    foreach ($scores as $s) {
        if ($s['student_id'] == $studentId && $s['score_obtained'] == 15.5) {
            $foundScore = true;
            break;
        }
    }
    
    if ($foundScore) {
        echo "   [PASS] Score retrieved correctly.\n";
    } else {
        echo "   [FAIL] Score retrieval failed.\n";
    }
} else {
    echo "   [FAIL] Score entry failed.\n";
}
