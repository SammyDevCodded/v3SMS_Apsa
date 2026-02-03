<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/Student.php';

use App\Models\Student;

$studentModel = new Student();

$page = 1;
$limit = 10;
$search = '';
$offset = ($page - 1) * $limit;

echo "Fetching students with Limit: $limit, Offset: $offset, Search: '$search'\n";

$students = $studentModel->getPaginated($limit, $offset, $search);
$totalRecords = $studentModel->countTotal($search);

echo "Total Records: $totalRecords\n";
echo "Students Found: " . count($students) . "\n";
print_r($students);
