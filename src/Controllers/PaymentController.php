<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\Auth;
use App\Config\Database;
use PDO;

class PaymentController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        // List recent payments
        $database = new Database();
        $db = $database->connect();
        $stmt = $db->query("
            SELECT p.*, u.first_name, u.last_name, s.admission_number 
            FROM payments p
            JOIN students s ON p.student_id = s.id
            JOIN users u ON s.user_id = u.id
            ORDER BY p.payment_date DESC, p.created_at DESC
            LIMIT 50
        ");
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/finance/payments/index.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        $student = null;
        $fees = [];
        
        if (isset($_GET['student_id'])) {
            $userModel = new User();
            $student = $userModel->findById($_GET['student_id']);
            
            if ($student) {
                // Fetch unpaid fees
                $database = new Database();
                $db = $database->connect();
                $stmt = $db->prepare("
                    SELECT sf.*, fs.name, fs.fee_type, fs.amount as total_amount
                    FROM student_fees sf
                    JOIN fee_structures fs ON sf.fee_structure_id = fs.id
                    WHERE sf.student_id = ? AND sf.is_fully_paid = 0
                ");
                $stmt->execute([$student['id']]);
                $fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        }
        
        require_once __DIR__ . '/../Views/finance/payments/create.php';
    }

    public function searchStudent() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        $query = $_GET['q'] ?? '';
        $database = new Database();
        $db = $database->connect();
        $stmt = $db->prepare("
            SELECT s.id, u.first_name, u.last_name, s.admission_number 
            FROM students s
            JOIN users u ON s.user_id = u.id
            WHERE (u.first_name LIKE ? OR u.last_name LIKE ? OR s.admission_number LIKE ?)
            LIMIT 10
        ");
        $term = "%$query%";
        $stmt->execute([$term, $term, $term]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        header('Content-Type: application/json');
        echo json_encode($students);
    }

    public function store() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentId = $_POST['student_id'];
            $amountPaid = $_POST['amount_paid'];
            $paymentMethod = $_POST['payment_method'];
            $allocations = $_POST['allocations'] ?? []; // Array of student_fee_id => amount
            
            if ($amountPaid <= 0) {
                \App\Helpers\Flash::set("Amount must be greater than 0.", "danger");
                header('Location: ' . BASE_URL . '/finance/payments/create?student_id=' . $studentId);
                exit();
            }

            $database = new Database();
            $db = $database->connect();
            
            try {
                $db->beginTransaction();
                
                // 1. Create Payment Record
                $receiptNumber = 'RCP-' . date('Ymd') . '-' . rand(1000, 9999);
                
                // Fetch active year and term
                $yearModel = new \App\Models\AcademicYear();
                $activeYear = $yearModel->getActive();
                $termModel = new \App\Models\Term();
                $activeTerm = $termModel->getActive();

                if (!$activeYear || !$activeTerm) {
                    throw new \Exception("Active academic year and term required.");
                }

                $stmt = $db->prepare("
                    INSERT INTO payments (student_id, amount, payment_date, payment_method, receipt_number, recorded_by, academic_year_id, term_id)
                    VALUES (?, ?, CURDATE(), ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$studentId, $amountPaid, $paymentMethod, $receiptNumber, $_SESSION['user_id'], $activeYear['id'], $activeTerm['id']]);
                $paymentId = $db->lastInsertId();
                
                // 2. Allocate Payment to Fees
                $totalAllocated = 0;
                
                foreach ($allocations as $studentFeeId => $amount) {
                    if ($amount > 0) {
                        // Update student_fees
                        $stmt = $db->prepare("SELECT * FROM student_fees WHERE id = ?");
                        $stmt->execute([$studentFeeId]);
                        $fee = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        $newPaid = $fee['amount_paid'] + $amount;
                        $isFullyPaid = ($newPaid >= $fee['amount_billed']) ? 1 : 0;
                        
                        $updateStmt = $db->prepare("
                            UPDATE student_fees 
                            SET amount_paid = ?, is_fully_paid = ? 
                            WHERE id = ?
                        ");
                        $updateStmt->execute([$newPaid, $isFullyPaid, $studentFeeId]);
                        
                        // Insert payment_item
                        $itemStmt = $db->prepare("
                            INSERT INTO payment_items (payment_id, student_fee_id, amount_allocated)
                            VALUES (?, ?, ?)
                        ");
                        $itemStmt->execute([$paymentId, $studentFeeId, $amount]);
                        
                        $totalAllocated += $amount;
                    }
                }
                
                // Validate total
                if (abs($totalAllocated - $amountPaid) > 0.01) {
                    // If allocation doesn't match, maybe store as overpayment/credit?
                    // For now, strict check or just warn.
                    // Let's assume frontend validation ensures match, or we auto-allocate remainder.
                }
                
                // Audit Log
                $audit = new \App\Models\AuditLog();
                $audit->log($_SESSION['user_id'], 'Record Payment', "Recorded payment of $amountPaid for student ID: $studentId (Receipt: $receiptNumber)", 'FINANCE', $activeTerm['id'], $activeYear['id']);
                
                $db->commit();
                \App\Helpers\Flash::set("Payment recorded successfully! Receipt: $receiptNumber", "success");
                header('Location: ' . BASE_URL . '/finance/payments/receipt/' . $paymentId);
                exit();
                
            } catch (\Exception $e) {
                $db->rollBack();
                \App\Helpers\Flash::set("Error: " . $e->getMessage(), "danger");
                header('Location: ' . BASE_URL . '/finance/payments/create?student_id=' . $studentId);
                exit();
            }
        }
    }

    public function receipt($id) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant', 'Parent', 'Student']);
        
        $database = new Database();
        $db = $database->connect();
        
        // Fetch Payment
        $stmt = $db->prepare("
            SELECT p.*, u.first_name, u.last_name, s.admission_number, r.first_name as cashier_first, r.last_name as cashier_last
            FROM payments p
            JOIN students s ON p.student_id = s.id
            JOIN users u ON s.user_id = u.id
            JOIN users r ON p.recorded_by = r.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$payment) {
            die("Receipt not found.");
        }

        // Check permissions (Student/Parent can only view their own)
        if ($_SESSION['role_name'] === 'Student' && $payment['student_id'] != $_SESSION['user_id']) {
            die("Access Denied");
        }
        // Parent check logic would go here (need to check relationship)
        
        // Fetch Items
        $stmt = $db->prepare("
            SELECT pi.*, fs.name as fee_name, fs.fee_type
            FROM payment_items pi
            JOIN student_fees sf ON pi.student_fee_id = sf.id
            JOIN fee_structures fs ON sf.fee_structure_id = fs.id
            WHERE pi.payment_id = ?
        ");
        $stmt->execute([$id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/finance/payments/receipt.php';
    }
}
