<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/AcademicYear.php';
require_once __DIR__ . '/../src/Models/Term.php';
require_once __DIR__ . '/../src/Models/SchoolClass.php';
require_once __DIR__ . '/../src/Models/Subject.php';

use App\Config\Database;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\SchoolClass;
use App\Models\Subject;

echo "1. Testing Academic Year...\n";
$yearModel = new AcademicYear();
$yearData = ['name' => '2025-2026', 'start_date' => '2025-09-01', 'end_date' => '2026-07-31'];

// Clean up if exists
$years = $yearModel->getAll();
$yearId = null;
foreach ($years as $y) {
    if ($y['name'] === '2025-2026') {
        $yearId = $y['id'];
        break;
    }
}

if (!$yearId) {
    echo "   Creating Academic Year '2025-2026'...\n";
    $yearModel->create($yearData);
    $years = $yearModel->getAll();
    foreach ($years as $y) {
        if ($y['name'] === '2025-2026') {
            $yearId = $y['id'];
            break;
        }
    }
}

if ($yearId) {
    echo "   [PASS] Academic Year created (ID: $yearId).\n";
    
    echo "   Setting Active...\n";
    $yearModel->setActive($yearId);
    $active = $yearModel->getActive();
    if ($active && $active['id'] == $yearId) {
        echo "   [PASS] Academic Year set to active.\n";
    } else {
        echo "   [FAIL] Failed to set active year.\n";
    }
    
    echo "\n2. Testing Term...\n";
    $termModel = new Term();
    $termData = [
        'academic_year_id' => $yearId,
        'name' => 'First Term',
        'start_date' => '2025-09-01',
        'end_date' => '2025-12-15'
    ];
    
    $termModel->create($termData);
    $terms = $termModel->getAll();
    $termId = null;
    foreach ($terms as $t) {
        if ($t['name'] === 'First Term' && $t['academic_year_id'] == $yearId) {
            $termId = $t['id'];
            break;
        }
    }
    
    if ($termId) {
        echo "   [PASS] Term created (ID: $termId).\n";
        
        echo "   Setting Active Term...\n";
        $termModel->setActive($termId);
        $activeTerm = $termModel->getActive();
        if ($activeTerm && $activeTerm['id'] == $termId) {
            echo "   [PASS] Term set to active.\n";
        } else {
            echo "   [FAIL] Failed to set active term.\n";
        }
    } else {
        echo "   [FAIL] Term creation failed.\n";
    }
    
} else {
    echo "   [FAIL] Academic Year creation failed.\n";
}

echo "\n3. Testing Class & Subject...\n";
$classModel = new SchoolClass();
$classModel->create(['name' => 'Test Class', 'level' => 1]);
$classes = $classModel->getAll();
$classFound = false;
foreach ($classes as $c) {
    if ($c['name'] === 'Test Class') {
        $classFound = true;
        break;
    }
}

if ($classFound) {
    echo "   [PASS] Class created.\n";
} else {
    echo "   [FAIL] Class creation failed.\n";
}

$subjectModel = new Subject();
$subjectModel->create(['name' => 'Test Subject', 'code' => 'TST101']);
$subjects = $subjectModel->getAll();
$subjectFound = false;
foreach ($subjects as $s) {
    if ($s['code'] === 'TST101') {
        $subjectFound = true;
        break;
    }
}

if ($subjectFound) {
    echo "   [PASS] Subject created.\n";
} else {
    echo "   [FAIL] Subject creation failed.\n";
}
