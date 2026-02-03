<?php

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/FeeStructure.php';
require_once __DIR__ . '/../src/Models/StudentFee.php';
require_once __DIR__ . '/../src/Models/Payment.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/AcademicYear.php';
require_once __DIR__ . '/../src/Models/Term.php';

use App\Models\FeeStructure;
use App\Models\StudentFee;
use App\Models\Payment;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;

echo "1. Setup for Finance Test...\n";
$yearModel = new AcademicYear();
$activeYear = $yearModel->getActive();
$termModel = new Term();
$activeTerm = $termModel->getActive();

if (!$activeYear || !$activeTerm) die("[FAIL] No active session.\n");

// Find a student
$db = new \App\Config\Database();
$conn = $db->connect();
$stmt = $conn->query("SELECT id FROM users WHERE role_id = (SELECT id FROM roles WHERE name = 'Student') LIMIT 1");
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student) die("[FAIL] No student found.\n");
$studentId = $student['id'];

echo "   Student ID: $studentId\n";

echo "\n2. Testing Fee Structure...\n";
$feeModel = new FeeStructure();
$feeData = [
    'academic_year_id' => $activeYear['id'],
    'term_id' => $activeTerm['id'],
    'name' => 'Test Tuition',
    'amount' => 5000.00,
    'description' => 'Test Fee'
];
$feeModel->create($feeData);

$fees = $feeModel->getAll($activeYear['id'], $activeTerm['id']);
$feeId = null;
foreach ($fees as $f) {
    if ($f['name'] === 'Test Tuition') {
        $feeId = $f['id'];
        break;
    }
}

if ($feeId) {
    echo "   [PASS] Fee Structure created (ID: $feeId).\n";
} else {
    echo "   [FAIL] Fee creation failed.\n";
}

echo "\n3. Testing Billing...\n";
$sfModel = new StudentFee();
// Clean up previous test data if any
// $conn->exec("DELETE FROM student_fees WHERE student_id = $studentId AND fee_structure_id = $feeId");

if ($sfModel->assign($studentId, $feeId, 5000.00)) {
    echo "   [PASS] Student billed.\n";
} else {
    echo "   [INFO] Student already billed (expected if re-running).\n";
}

$studentFees = $sfModel->getByStudent($studentId);
$studentFeeId = null;
foreach ($studentFees as $sf) {
    if ($sf['fee_structure_id'] == $feeId) {
        $studentFeeId = $sf['id'];
        break;
    }
}

if (!$studentFeeId) die("[FAIL] Student fee record not found.\n");

echo "\n4. Testing Payment...\n";
$paymentModel = new Payment();
$paymentData = [
    'student_id' => $studentId,
    'amount' => 2000.00,
    'payment_date' => date('Y-m-d'),
    'payment_method' => 'Test',
    'receipt_number' => 'TEST-' . time(),
    'recorded_by' => 1 // Assume Super Admin ID 1
];

$paymentId = $paymentModel->record($paymentData);
if ($paymentId) {
    echo "   [PASS] Payment recorded (ID: $paymentId).\n";
    
    $sfModel->updatePayment($studentFeeId, 2000.00);
    
    // Verify balance
    $updatedFees = $sfModel->getByStudent($studentId);
    foreach ($updatedFees as $sf) {
        if ($sf['id'] == $studentFeeId) {
            echo "   Billed: " . $sf['amount_billed'] . "\n";
            echo "   Paid: " . $sf['amount_paid'] . "\n";
            if ($sf['amount_paid'] >= 2000.00) {
                echo "   [PASS] Balance updated correctly.\n";
            } else {
                echo "   [FAIL] Balance update failed.\n";
            }
            break;
        }
    }
} else {
    echo "   [FAIL] Payment recording failed.\n";
}
