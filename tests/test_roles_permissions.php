<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/Role.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Core/Auth.php';

use App\Config\Database;
use App\Models\Role;
use App\Models\User;
use App\Core\Auth;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "1. Testing Role Management...\n";
$roleModel = new Role();

// Create Role
$roleData = ['name' => 'Test Role', 'description' => 'A role for testing'];
echo "   Creating role 'Test Role'...\n";
if ($roleModel->create($roleData)) {
    echo "   [PASS] Role created.\n";
} else {
    echo "   [FAIL] Role creation failed.\n";
}

// Get Roles
$roles = $roleModel->getAll();
$testRoleId = null;
foreach ($roles as $role) {
    if ($role['name'] === 'Test Role') {
        $testRoleId = $role['id'];
        break;
    }
}

if ($testRoleId) {
    echo "   [PASS] Role found (ID: $testRoleId).\n";
    
    echo "\n2. Testing User Management with Role...\n";
    $userModel = new User();
    $userData = [
        'role_id' => $testRoleId,
        'username' => 'testuser',
        'password' => 'password123',
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'phone' => '1234567890'
    ];
    
    // Clean up if exists
    $existing = $userModel->findByUsername('testuser');
    if ($existing) {
        $userModel->delete($existing['id']);
    }

    echo "   Creating user 'testuser'...\n";
    if ($userModel->create($userData)) {
        echo "   [PASS] User created.\n";
        
        $newUser = $userModel->findByUsername('testuser');
        if ($newUser && $newUser['role_id'] == $testRoleId) {
             echo "   [PASS] User has correct role ID.\n";
             
             echo "\n3. Testing Impersonation Logic...\n";
             // Mock Session for Super Admin
             $_SESSION['user_id'] = 1; // Assuming 1 is Super Admin
             $_SESSION['role_name'] = 'Super Admin';
             
             echo "   Original User ID: " . $_SESSION['user_id'] . "\n";
             
             // Simulate Impersonation
             $_SESSION['impersonator_id'] = $_SESSION['user_id'];
             Auth::login($newUser);
             
             if ($_SESSION['user_id'] == $newUser['id'] && isset($_SESSION['impersonator_id'])) {
                 echo "   [PASS] Impersonation active. Current User: " . $_SESSION['user_id'] . ", Impersonator: " . $_SESSION['impersonator_id'] . "\n";
             } else {
                 echo "   [FAIL] Impersonation failed.\n";
             }
             
             // Cleanup
             $userModel->delete($newUser['id']);
             $roleModel->delete($testRoleId);
             
        } else {
            echo "   [FAIL] User verification failed.\n";
        }
    } else {
        echo "   [FAIL] User creation failed.\n";
    }

} else {
    echo "   [FAIL] Could not find created role.\n";
}
