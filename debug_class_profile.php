<?php
// Turn on output buffering to catch any whitespace
ob_start();

require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/StudentClass.php';
require_once __DIR__ . '/src/Models/Score.php';
require_once __DIR__ . '/src/Models/StudentFee.php';

use App\Models\StudentClass;
use App\Models\Score;
use App\Models\StudentFee;

$output = ob_get_clean();
if (strlen($output) > 0) {
    echo "WARNING: Unexpected output detected before script execution: [" . $output . "]\n";
}

try {
    $classId = 99999;
    $yearId = 1;

    echo "Testing StudentClass::getStudentsByClass...\n";
    $scModel = new StudentClass();
    $students = $scModel->getStudentsByClass($classId, $yearId);
    echo "Students found: " . count($students) . "\n";
    // print_r($students);

    echo "\nTesting Score::getClassPerformance...\n";
    $scoreModel = new Score();
    $performance = $scoreModel->getClassPerformance($classId, $yearId);
    echo "Performance rows: " . count($performance) . "\n";
    print_r($performance);

    echo "\nTesting StudentFee::getClassFinancials...\n";
    $feeModel = new StudentFee();
    $financials = $feeModel->getClassFinancials($classId, $yearId);
    echo "Financials result: ";
    var_dump($financials);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
