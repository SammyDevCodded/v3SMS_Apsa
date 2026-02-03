<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/AcademicYear.php';
require_once __DIR__ . '/../src/Models/Term.php';
require_once __DIR__ . '/../src/Models/SchoolClass.php';
require_once __DIR__ . '/../src/Models/Subject.php';
require_once __DIR__ . '/../src/Models/ClassSubject.php';
require_once __DIR__ . '/../src/Models/StudentClass.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/Role.php';

use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\ClassSubject;
use App\Models\StudentClass;
use App\Models\User;
use App\Models\Role;

echo "1. Setup for Assignments...\n";
// Ensure Active Year/Term
$yearModel = new AcademicYear();
$activeYear = $yearModel->getActive();
if (!$activeYear) {
    echo "   [INFO] No active year, setting one.\n";
    $years = $yearModel->getAll();
    if (!empty($years)) {
        $yearModel->setActive($years[0]['id']);
        $activeYear = $yearModel->getActive();
    } else {
        die("[FAIL] No academic years found. Run test_academic_structure.php first.\n");
    }
}

$termModel = new Term();
$activeTerm = $termModel->getActive();
if (!$activeTerm) {
    echo "   [INFO] No active term, setting one.\n";
    $terms = $termModel->getAll();
    if (!empty($terms)) {
        $termModel->setActive($terms[0]['id']);
        $activeTerm = $termModel->getActive();
    } else {
        die("[FAIL] No terms found. Run test_academic_structure.php first.\n");
    }
}

echo "   Active Year: " . $activeYear['name'] . "\n";
echo "   Active Term: " . $activeTerm['name'] . "\n";

// Get Class and Subject
$classModel = new SchoolClass();
$classes = $classModel->getAll();
if (empty($classes)) die("[FAIL] No classes found.\n");
$classId = $classes[0]['id'];
echo "   Using Class: " . $classes[0]['name'] . "\n";

$subjectModel = new Subject();
$subjects = $subjectModel->getAll();
if (empty($subjects)) die("[FAIL] No subjects found.\n");
$subjectId = $subjects[0]['id'];
echo "   Using Subject: " . $subjects[0]['name'] . "\n";

echo "\n2. Testing Subject Assignment...\n";
$csModel = new ClassSubject();
$data = [
    'academic_year_id' => $activeYear['id'],
    'term_id' => $activeTerm['id'],
    'class_id' => $classId,
    'subject_id' => $subjectId,
    'teacher_id' => null
];

// Try assign
$csModel->assign($data); // Might fail if already exists, which is fine for idempotency check
$assigned = $csModel->getByClass($classId, $activeYear['id'], $activeTerm['id']);

$found = false;
foreach ($assigned as $a) {
    if ($a['subject_id'] == $subjectId) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "   [PASS] Subject assigned to class.\n";
} else {
    echo "   [FAIL] Subject assignment failed.\n";
}

echo "\n3. Testing Student Assignment...\n";
$userModel = new User();
// Create a dummy student if needed
$student = $userModel->findByUsername('student_test');
if (!$student) {
    $roleModel = new \App\Models\Role();
    $roles = $roleModel->getAll();
    $studentRoleId = null;
    foreach ($roles as $r) {
        if ($r['name'] === 'Student') {
            $studentRoleId = $r['id'];
            break;
        }
    }
    
    if ($studentRoleId) {
        $userModel->create([
            'role_id' => $studentRoleId,
            'username' => 'student_test',
            'password' => 'password',
            'first_name' => 'Student',
            'last_name' => 'Test',
            'email' => 'student@test.com',
            'phone' => '000'
        ]);
        $student = $userModel->findByUsername('student_test');
    } else {
        die("[FAIL] Student role not found.\n");
    }
}

$scModel = new StudentClass();
if ($scModel->assign($student['id'], $classId, $activeYear['id'])) {
    echo "   [PASS] Student assigned to class.\n";
    
    $studentsInClass = $scModel->getStudentsByClass($classId, $activeYear['id']);
    $foundStudent = false;
    foreach ($studentsInClass as $s) {
        if ($s['username'] === 'student_test') {
            $foundStudent = true;
            break;
        }
    }
    
    if ($foundStudent) {
        echo "   [PASS] Student found in class list.\n";
    } else {
        echo "   [FAIL] Student not found in class list.\n";
    }
} else {
    echo "   [FAIL] Student assignment failed.\n";
}
