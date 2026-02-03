<?php

namespace App\Controllers;

use App\Models\FeeStructure;
use App\Models\StudentFee;
use App\Models\Payment;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Core\Auth;

class FinanceController {
    public function index() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        require_once __DIR__ . '/../Views/finance/index.php';
    }

    public function fees() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if ($activeYear && $activeTerm) {
            $model = new FeeStructure();
            $fees = $model->getAll($activeYear['id'], $activeTerm['id']);
        } else {
            $fees = [];
        }
        
        require_once __DIR__ . '/../Views/finance/fees.php';
    }

    public function createFee() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) die("Active session required.");

        $data = [
            'academic_year_id' => $activeYear['id'],
            'term_id' => $activeTerm['id'],
            'name' => $_POST['name'],
            'amount' => $_POST['amount'],
            'description' => $_POST['description']
        ];
        
        $model = new FeeStructure();
        if ($model->create($data)) {
            header('Location: ' . BASE_URL . '/finance/fees');
        } else {
            echo "Error creating fee";
        }
    }

    public function billing() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        
        // Get students and fees to populate form
        // Get students and fees to populate form
        $studentModel = new \App\Models\Student();
        // We need a method to get all students with names. 
        // Let's assume getAll() or create it.
        // For now, let's use a raw query or add getAll to Student model.
        // I'll add getAll to Student model later or use a custom query here.
        $db = new \App\Config\Database();
        $conn = $db->connect();
        $stmt = $conn->query("SELECT s.id, u.first_name, u.last_name, s.admission_number FROM students s JOIN users u ON s.user_id = u.id ORDER BY u.first_name");
        $students = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        $feeModel = new FeeStructure();
        $fees = ($activeYear && $activeTerm) ? $feeModel->getAll($activeYear['id'], $activeTerm['id']) : [];
        
        require_once __DIR__ . '/../Views/finance/billing.php';
    }

    public function billStudent() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        
        $studentId = $_POST['student_id'];
        $feeId = $_POST['fee_structure_id'];
        // We need amount from fee structure
        // For simplicity, assume passed or fetched. Let's fetch.
        // Or just use the fee structure ID to link. 
        // The StudentFee model stores amount_billed.
        
        // Fetch fee amount
        // Quick hack: we need a getById in FeeStructure or pass amount hidden.
        // Let's assume we pass amount for now or fetch it properly.
        // I'll add a quick fetch in the model or just use a direct query here for speed.
        
        $db = new \App\Config\Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT amount FROM fee_structures WHERE id = ?");
        $stmt->execute([$feeId]);
        $fee = $stmt->fetch();
        
        $model = new StudentFee();
        if ($model->assign($studentId, $feeId, $fee['amount'])) {
            header('Location: ' . BASE_URL . '/finance/billing?success=1');
        } else {
            echo "Error billing student (already billed?)";
        }
    }

    public function payment() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        require_once __DIR__ . '/../Views/finance/payment.php';
    }
    
    public function searchStudentFees() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        $studentId = $_POST['student_id'];
        
        $model = new StudentFee();
        $fees = $model->getByStudent($studentId);
        
        // Return JSON or render partial
        // For simplicity, let's just render the payment page with data
        // Return JSON or render partial
        // For simplicity, let's just render the payment page with data
        $studentModel = new \App\Models\Student();
        $student = $studentModel->getById($studentId);
        
        require_once __DIR__ . '/../Views/finance/payment.php';
    }

    public function recordPayment() {
        Auth::requireRole(['Super Admin', 'Accountant']);
        
        $studentId = $_POST['student_id'];
        $studentFeeId = $_POST['student_fee_id'];
        $amount = $_POST['amount'];
        
        // Fetch active year and term
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new \App\Models\Term();
        $activeTerm = $termModel->getActive();

        if (!$activeYear || !$activeTerm) {
            die("Active academic year and term required.");
        }

        // Record Payment
        $paymentData = [
            'student_id' => $studentId,
            'amount' => $amount,
            'payment_date' => date('Y-m-d'),
            'payment_method' => 'Cash', // Default for now
            'receipt_number' => 'RCP-' . time(),
            'recorded_by' => $_SESSION['user_id'],
            'academic_year_id' => $activeYear['id'],
            'term_id' => $activeTerm['id']
        ];
        
        $paymentModel = new Payment();
        $paymentId = $paymentModel->record($paymentData);
        
        if ($paymentId) {
            // Update Student Fee Balance
            $sfModel = new StudentFee();
            $sfModel->updatePayment($studentFeeId, $amount);
            
            header('Location: ' . BASE_URL . '/finance/receipt/' . $paymentId);
        } else {
            echo "Error recording payment";
        }
    }

    public function receipt($id) {
        Auth::requireRole(['Super Admin', 'Accountant', 'Student', 'Parent']);
        $model = new Payment();
        $payment = $model->getById($id);
        require_once __DIR__ . '/../Views/finance/receipt.php';
    }
}
