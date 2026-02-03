<?php
// Simulate environment
define('BASE_URL', 'http://localhost/X/public');
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SESSION['role_name'] = 'Super Admin'; // Mock auth

// Mock POST data
$_POST = [
    'first_name' => 'Test',
    'last_name' => 'Staff',
    'email' => 'test_staff_' . time() . '@example.com',
    'username' => 'test_staff_' . time(),
    'password' => 'password123',
    'role_id' => 2,
    'staff_type' => 'teaching',
    'department' => 'Science',
    'position' => 'Teacher'
];

// Mock Auth class
class MockAuth {
    public static function requireRole($roles) {
        return true;
    }
}
class_alias('MockAuth', 'App\Core\Auth');

// Mock Flash class
class MockFlash {
    public static function set($msg, $type) {
        echo "Flash [$type]: $msg\n";
    }
}
class_alias('MockFlash', 'App\Helpers\Flash');

// Require Controller
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Models/StaffProfile.php';
require_once __DIR__ . '/src/Models/Role.php';
require_once __DIR__ . '/src/Controllers/StaffController.php';

use App\Controllers\StaffController;

$controller = new StaffController();
$controller->store();
