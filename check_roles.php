<?php
require_once __DIR__ . '/public/index.php'; // Load config/db via index or just manually connect

use App\Models\Role;
use App\Config\Database;

// Manually setup if needed, but let's try to use the classes
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/Role.php';

$roleModel = new Role();
$student = $roleModel->findByName('Student');
$parent = $roleModel->findByName('Parent');

echo "Student Role: " . ($student ? "Found (ID: " . $student['id'] . ")" : "NOT FOUND") . "\n";
echo "Parent Role: " . ($parent ? "Found (ID: " . $parent['id'] . ")" : "NOT FOUND") . "\n";
