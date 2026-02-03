<?php
// Simulate environment
define('BASE_URL', '/X');
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role_name'] = 'Super Admin';
$_SESSION['logged_in'] = true;

require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Core/Auth.php';
require_once __DIR__ . '/src/Models/ClassSubject.php';
require_once __DIR__ . '/src/Models/Timetable.php';
require_once __DIR__ . '/src/Models/AcademicYear.php';
require_once __DIR__ . '/src/Models/Term.php';
require_once __DIR__ . '/src/Controllers/TimetableController.php';

use App\Controllers\TimetableController;

ob_start();

try {
    $controller = new TimetableController();
    
    // Test getTeacherData with a staff ID
    $db = new \App\Config\Database();
    $conn = $db->connect();
    $stmt = $conn->query("SELECT id FROM staff_profiles LIMIT 1");
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($staff) {
        echo "--- DATA FOR STAFF ID " . $staff['id'] . " ---\n";
        $controller->getTeacherData($staff['id']);
    } else {
        echo "No staff found to test.";
    }

} catch (Exception $e) {
    echo "FATAL EXCEPTION: " . $e->getMessage();
}

$output = ob_get_clean();
echo $output;
