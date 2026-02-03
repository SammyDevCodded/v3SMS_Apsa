<?php
require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/AcademicYear.php';
require_once __DIR__ . '/src/Models/Term.php';
require_once __DIR__ . '/src/Models/FeeStructure.php';
require_once __DIR__ . '/src/Models/StudentFee.php';
require_once __DIR__ . '/src/Models/Payment.php';
require_once __DIR__ . '/src/Models/AuditLog.php';

use App\Config\Database;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\FeeStructure;
use App\Models\StudentFee;
use App\Models\Payment;
use App\Models\AuditLog;

// Mock Session
$_SESSION['user_id'] = 1; // Assume Super Admin

$db = new Database();
$conn = $db->connect();

echo "Starting Verification...\n";

// 1. Get Active Year/Term
$yearModel = new AcademicYear();
$activeYear = $yearModel->getActive();
$termModel = new Term();
$activeTerm = $termModel->getActive();

if (!$activeYear || !$activeTerm) {
    die("Error: No active year/term found. Please set one active.\n");
}

echo "Active Year: {$activeYear['name']} (ID: {$activeYear['id']})\n";
echo "Active Term: {$activeTerm['name']} (ID: {$activeTerm['id']})\n";

// 2. Create Fee Structure
$feeModel = new FeeStructure();
$feeData = [
    'academic_year_id' => $activeYear['id'],
    'term_id' => $activeTerm['id'],
    'name' => 'Test Fee ' . time(),
    'amount' => 1000,
    'description' => 'Test Description'
];
if ($feeModel->create($feeData)) {
    $feeId = $conn->lastInsertId();
    echo "Fee Structure Created: ID $feeId\n";
} else {
    die("Error creating Fee Structure\n");
}

// 3. Bill Student (Assume student ID 1 exists, or fetch one)
$studentId = 1; // Replace with valid student ID if needed
$sfModel = new StudentFee();
if ($sfModel->assign($studentId, $feeId, 1000)) {
    $sfId = $conn->lastInsertId();
    echo "Student Billed: ID $sfId\n";
    
    // Verify binding
    $stmt = $conn->query("SELECT academic_year_id, term_id FROM student_fees WHERE id = $sfId");
    $sf = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($sf['academic_year_id'] == $activeYear['id'] && $sf['term_id'] == $activeTerm['id']) {
        echo "PASS: Student Fee bound to correct year/term.\n";
    } else {
        echo "FAIL: Student Fee binding mismatch.\n";
    }
} else {
    echo "Warning: Student already billed or error.\n";
    // Fetch existing for next step
    $stmt = $conn->query("SELECT id FROM student_fees WHERE student_id = $studentId AND fee_structure_id = $feeId");
    $sfId = $stmt->fetchColumn();
}

// 4. Record Payment
$paymentModel = new Payment();
$paymentData = [
    'student_id' => $studentId,
    'amount' => 500,
    'payment_date' => date('Y-m-d'),
    'payment_method' => 'Cash',
    'receipt_number' => 'TEST-' . time(),
    'recorded_by' => $_SESSION['user_id'],
    'academic_year_id' => $activeYear['id'],
    'term_id' => $activeTerm['id']
];
$paymentId = $paymentModel->record($paymentData);

if ($paymentId) {
    echo "Payment Recorded: ID $paymentId\n";
    
    // Verify binding
    $stmt = $conn->query("SELECT academic_year_id, term_id FROM payments WHERE id = $paymentId");
    $pay = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($pay['academic_year_id'] == $activeYear['id'] && $pay['term_id'] == $activeTerm['id']) {
        echo "PASS: Payment bound to correct year/term.\n";
    } else {
        echo "FAIL: Payment binding mismatch.\n";
    }
} else {
    echo "Error recording payment.\n";
}

// 5. Check Audit Log (Simulate log entry)
$audit = new AuditLog();
$audit->log($_SESSION['user_id'], 'Test Action', 'Testing binding', 'TEST', $activeTerm['id'], $activeYear['id']);

// Fetch the last log entry
$stmt = $conn->query("SELECT academic_year_id, term_id FROM audit_logs ORDER BY id DESC LIMIT 1");
$log = $stmt->fetch(PDO::FETCH_ASSOC);
if ($log['academic_year_id'] == $activeYear['id'] && $log['term_id'] == $activeTerm['id']) {
    echo "PASS: Audit Log bound to correct year/term.\n";
} else {
    echo "FAIL: Audit Log binding mismatch.\n";
    echo "Expected Year: {$activeYear['id']}, Actual: {$log['academic_year_id']}\n";
    echo "Expected Term: {$activeTerm['id']}, Actual: {$log['term_id']}\n";
}

echo "Verification Complete.\n";
