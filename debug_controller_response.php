<?php
// Simulate the environment
define('BASE_URL', '/X');
session_start();
$_SESSION['user_id'] = 1; // Mock user ID
$_SESSION['role'] = 'Super Admin'; // Mock role

// We need to ensure the session is populated BEFORE Auth is included if Auth checks session in constructor or statically
// But Auth::requireRole checks $_SESSION['role'] usually.

// Let's check Auth.php content to be sure.
// For now, let's assume we need to populate $_SESSION correctly.
$_SESSION['user_id'] = 1;
$_SESSION['role_name'] = 'Super Admin'; // Correct key for Auth::requireRole
$_SESSION['logged_in'] = true;
// We need to alias it to App\Core\Auth if the controller uses it
// But since we are including the controller file, it expects the real Auth class or we need to mock the namespace.
// Easier to just include the real Auth and mock the session which we did.

require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Core/Auth.php';
require_once __DIR__ . '/src/Models/SchoolClass.php';
require_once __DIR__ . '/src/Models/AcademicYear.php';
require_once __DIR__ . '/src/Models/StudentClass.php';
require_once __DIR__ . '/src/Models/Score.php';
require_once __DIR__ . '/src/Models/StudentFee.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Controllers/ClassController.php';

use App\Controllers\ClassController;

// Capture output
ob_start();

try {
    $controller = new ClassController();
    // We need to suppress header() calls because we are in CLI
    // But header() in CLI usually just does nothing or prints.
    // We can override header() function if we were using runkit, but we aren't.
    // However, the controller sends JSON.
    
    // Let's try to run it for a valid ID (1) and invalid (99999)
    echo "--- RESPONSE FOR ID 1 ---\n";
    $controller->getProfile(1);
    
    echo "\n\n--- RESPONSE FOR ID 99999 ---\n";
    $controller->getProfile(99999);

} catch (Exception $e) {
    echo "FATAL EXCEPTION: " . $e->getMessage();
}

$output = ob_get_clean();
echo $output;
