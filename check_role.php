<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/Role.php';
use App\Models\Role;

$roleModel = new Role();
$role = $roleModel->findByName('Student');
if ($role) {
    echo "Role 'Student' found: ID " . $role['id'] . "\n";
} else {
    echo "Role 'Student' NOT FOUND.\n";
}
