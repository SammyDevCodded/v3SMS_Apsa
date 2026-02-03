<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/Student.php';

use App\Models\Student;

$studentModel = new Student();
echo "Testing getPaginated:\n";
$students = $studentModel->getPaginated(10, 0, '');
print_r($students);

echo "\nTesting countTotal:\n";
$total = $studentModel->countTotal('');
echo "Total: $total\n";
