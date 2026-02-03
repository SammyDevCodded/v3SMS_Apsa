<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Models/Student.php';
require_once __DIR__ . '/src/Models/Role.php';

use App\Models\User;
use App\Models\Student;
use App\Models\Role;

$db = (new App\Config\Database())->connect();

echo "Starting Registration Flow Test...\n";

// 1. Get Role ID
$roleModel = new Role();
$role = $roleModel->findByName('Student');
if (!$role) die("Role 'Student' not found.\n");
$roleId = $role['id'];
echo "Role ID: $roleId\n";

// 2. Create User
$userModel = new User($db);
$username = "TestUser_" . time();
$userData = [
    'first_name' => 'Test',
    'last_name' => 'Student',
    'username' => $username,
    'email' => $username . '@example.com',
    'password' => 'password',
    'role_id' => $roleId,
    'admission_number' => $username
];

echo "Creating User...\n";
$userId = $userModel->create($userData);
echo "User Creation Result: " . var_export($userId, true) . "\n";

if (!$userId || $userId === true) {
    die("FAILED: User::create returned boolean or false. Expected ID.\n");
}

// 3. Create Student
$studentModel = new Student($db);
$studentData = [
    'user_id' => $userId,
    'admission_number' => $username,
    'dob' => '2010-01-01',
    'nationality' => 'Testland',
    'address' => '123 Test St',
    'profile_pic' => null,
    'medical_notes' => 'None'
];

echo "Creating Student linked to User ID $userId...\n";
$studentId = $studentModel->create($studentData);
echo "Student Creation Result: " . var_export($studentId, true) . "\n";

if ($studentId) {
    echo "SUCCESS: Student created with ID $studentId linked to User ID $userId.\n";
} else {
    echo "FAILED: Student creation failed.\n";
}
