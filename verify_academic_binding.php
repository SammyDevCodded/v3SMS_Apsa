<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/AcademicYear.php';
require_once __DIR__ . '/src/Models/Term.php';
require_once __DIR__ . '/src/Models/SchoolClass.php';
require_once __DIR__ . '/src/Models/Subject.php';
require_once __DIR__ . '/src/Models/ClassSubject.php';
require_once __DIR__ . '/src/Models/ExamSession.php';
require_once __DIR__ . '/src/Models/Score.php';
require_once __DIR__ . '/src/Models/Student.php';
require_once __DIR__ . '/src/Models/User.php';

use App\Config\Database;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\ClassSubject;
use App\Models\ExamSession;
use App\Models\Score;
use App\Models\Student;
use App\Models\User;

$db = new Database();
$conn = $db->connect();

echo "Starting Academic Binding Verification...\n";

// 1. Get Active Year and Term
$yearModel = new AcademicYear();
$activeYear = $yearModel->getActive();
$termModel = new Term();
$activeTerm = $termModel->getActive();

if (!$activeYear || !$activeTerm) {
    die("Error: No active academic year or term found.\n");
}
echo "Active Year: " . $activeYear['name'] . " (ID: " . $activeYear['id'] . ")\n";
echo "Active Term: " . $activeTerm['name'] . " (ID: " . $activeTerm['id'] . ")\n";

// 2. Create a Class
$classModel = new SchoolClass();
$className = "Test Class " . time();
$classId = $classModel->create([
    'name' => $className,
    'level' => 'Form 1',
    'status' => 'Active'
]);
// Note: SchoolClass::create returns true/false, not ID. We need to fetch it.
// Wait, I should check SchoolClass::create return value.
// If it returns bool, I need to fetch by name.
$class = $classModel->findByName($className);
$classId = $class['id'];
echo "Created Class: $className (ID: $classId)\n";

// 3. Create a Subject
$subjectModel = new Subject();
$subjectName = "Test Subject " . time();
$subjectId = $subjectModel->create([
    'name' => $subjectName,
    'code' => 'TST' . time(),
    'category' => 'Core',
    'department' => 'Science'
]);
// Subject::create also likely returns bool.
$subject = $conn->query("SELECT id FROM subjects WHERE name = '$subjectName'")->fetch();
$subjectId = $subject['id'];
echo "Created Subject: $subjectName (ID: $subjectId)\n";

// 4. Assign Subject to Class (ClassSubject)
$csModel = new ClassSubject();
$csData = [
    'academic_year_id' => $activeYear['id'],
    'term_id' => $activeTerm['id'],
    'class_id' => $classId,
    'subject_id' => $subjectId
];
$csId = $csModel->assign($csData);
echo "Assigned Subject to Class (ID: $csId)\n";

// Verify ClassSubject Binding
$csCheck = $conn->query("SELECT academic_year_id, term_id FROM class_subjects WHERE id = $csId")->fetch();
if ($csCheck['academic_year_id'] == $activeYear['id'] && $csCheck['term_id'] == $activeTerm['id']) {
    echo "PASS: ClassSubject is bound to active year and term.\n";
} else {
    echo "FAIL: ClassSubject binding mismatch.\n";
}

// 5. Create Exam Session
$sessionModel = new ExamSession();
$sessionName = "Test Session " . time();
$sessionData = [
    'academic_year_id' => $activeYear['id'],
    'term_id' => $activeTerm['id'],
    'name' => $sessionName,
    'start_date' => date('Y-m-d'),
    'end_date' => date('Y-m-d'),
    'status' => 'active'
];
$sessionModel->create($sessionData);
$session = $conn->query("SELECT id FROM exam_sessions WHERE name = '$sessionName'")->fetch();
$sessionId = $session['id'];
echo "Created Exam Session: $sessionName (ID: $sessionId)\n";

// 6. Create a Student (Profile + User)
// We need a student to enter scores.
// Assuming we have a student or create one.
// Let's pick an existing student or create.
$studentModel = new Student();
$students = $studentModel->getAll();
if (empty($students)) {
    die("Error: No students found. Please run migration or create a student.\n");
}
$studentId = $students[0]['id'];
echo "Using Student ID: $studentId\n";

// 7. Enter Scores
$scoreModel = new Score();
$scoreData = [
    [
        'student_id' => $studentId,
        'class_subject_id' => $csId,
        'exam_session_id' => $sessionId,
        'class_score' => 20,
        'exam_score' => 60
    ]
];
$scoreModel->enterScores($scoreData, $activeYear['id'], $activeTerm['id']);
echo "Entered Scores.\n";

// Verify Score Binding
$scoreCheck = $conn->query("SELECT academic_year_id, term_id FROM scores WHERE student_id = $studentId AND class_subject_id = $csId AND exam_session_id = $sessionId")->fetch();
if ($scoreCheck && $scoreCheck['academic_year_id'] == $activeYear['id'] && $scoreCheck['term_id'] == $activeTerm['id']) {
    echo "PASS: Score is bound to active year and term.\n";
} else {
    echo "FAIL: Score binding mismatch or record not found.\n";
    print_r($scoreCheck);
}

echo "Verification Complete.\n";
