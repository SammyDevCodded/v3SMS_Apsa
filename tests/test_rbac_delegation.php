<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/Role.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Core/Auth.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';

use App\Config\Database;
use App\Models\Role;
use App\Models\User;
use App\Core\Auth;
use App\Controllers\UserController;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "1. Setup Roles...\n";
$roleModel = new Role();
$roles = $roleModel->getAll();
$roleMap = [];
foreach ($roles as $r) {
    $roleMap[$r['name']] = $r['id'];
}

// Ensure roles exist
$requiredRoles = ['Super Admin', 'Super User', 'School Admin', 'Teacher'];
foreach ($requiredRoles as $rName) {
    if (!isset($roleMap[$rName])) {
        echo "   Creating role $rName...\n";
        $roleModel->create(['name' => $rName, 'description' => 'Test Role']);
        // Refresh map
        $roles = $roleModel->getAll();
        foreach ($roles as $r) {
            $roleMap[$r['name']] = $r['id'];
        }
    }
}

echo "2. Testing Super User Delegation...\n";
// Mock Session as Super User
$_SESSION['user_id'] = 999;
$_SESSION['role_id'] = $roleMap['Super User'];
$_SESSION['role_name'] = 'Super User';
$_SESSION['username'] = 'superuser';

// Instantiate Controller (Reflection to test private methods or just test public create logic)
// We'll test public create() but we need to mock POST data.
// Actually, let's use Reflection to test getManageableRoles logic which is cleaner for unit testing.

$controller = new UserController();
$reflection = new ReflectionClass($controller);
$method = $reflection->getMethod('getManageableRoles');
$method->setAccessible(true);

$manageable = $method->invoke($controller);
$names = array_column($manageable, 'name');

echo "   Super User can manage: " . implode(', ', $names) . "\n";
if (!in_array('Super Admin', $names) && in_array('School Admin', $names)) {
    echo "   [PASS] Super User cannot manage Super Admin but can manage School Admin.\n";
} else {
    echo "   [FAIL] Super User permissions incorrect.\n";
}

echo "\n3. Testing School Admin Delegation...\n";
// Mock Session as School Admin
$_SESSION['role_name'] = 'School Admin';

$manageable = $method->invoke($controller);
$names = array_column($manageable, 'name');

echo "   School Admin can manage: " . implode(', ', $names) . "\n";
if (!in_array('Super User', $names) && in_array('Teacher', $names)) {
    echo "   [PASS] School Admin cannot manage Super User but can manage Teacher.\n";
} else {
    echo "   [FAIL] School Admin permissions incorrect.\n";
}

echo "\n4. Testing Permission Check (canManageUser)...\n";
$method = $reflection->getMethod('canManageUser');
$method->setAccessible(true);

// As School Admin
if ($method->invoke($controller, 'Teacher') === true) {
    echo "   [PASS] School Admin can manage Teacher.\n";
} else {
    echo "   [FAIL] School Admin should manage Teacher.\n";
}

if ($method->invoke($controller, 'Super User') === false) {
    echo "   [PASS] School Admin cannot manage Super User.\n";
} else {
    echo "   [FAIL] School Admin should NOT manage Super User.\n";
}
