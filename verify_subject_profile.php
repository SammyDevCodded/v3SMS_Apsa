<?php
// Simulate environment
define('BASE_URL', '/X');
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role_name'] = 'Super Admin';
$_SESSION['logged_in'] = true;

require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Core/Auth.php';
require_once __DIR__ . '/src/Models/Subject.php';
require_once __DIR__ . '/src/Models/AcademicYear.php';
require_once __DIR__ . '/src/Controllers/SubjectController.php';

use App\Controllers\SubjectController;

ob_start();

try {
    $controller = new SubjectController();
    
    // Test with ID 1 (assuming it exists)
    echo "--- RESPONSE FOR ID 1 ---\n";
    $controller->getProfile(1);
    
    // Test with invalid ID
    echo "\n\n--- RESPONSE FOR ID 99999 ---\n";
    $controller->getProfile(99999);

} catch (Exception $e) {
    echo "FATAL EXCEPTION: " . $e->getMessage();
}

$output = ob_get_clean();
echo $output;
