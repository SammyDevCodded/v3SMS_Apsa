<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/Role.php';

use App\Models\Role;

$roleModel = new Role();
$student = $roleModel->findByName('Student');
$parent = $roleModel->findByName('Parent');

echo "Student Role: " . ($student ? "Found (ID: " . $student['id'] . ")" : "NOT FOUND") . "\n";
echo "Parent Role: " . ($parent ? "Found (ID: " . $parent['id'] . ")" : "NOT FOUND") . "\n";
