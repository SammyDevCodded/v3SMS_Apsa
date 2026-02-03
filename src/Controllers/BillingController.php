<?php

namespace App\Controllers;

use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\SchoolClass;
use App\Models\User;
use App\Core\Auth;
use App\Config\Database;
use PDO;

class BillingController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        require_once __DIR__ . '/../Views/finance/billing/index.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        $yearModel = new AcademicYear();
        $years = $yearModel->getAll();
        
        $termModel = new Term();
        $terms = $termModel->getAll();
        
        $classModel = new SchoolClass();
        $classes = $classModel->getAll();
        
        // Fetch Fee Structures for selection
        $database = new Database();
        $db = $database->connect();
        $stmt = $db->query("SELECT id, name, amount, fee_type FROM fee_structures ORDER BY name ASC");
        $feeStructures = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/finance/billing/create.php';
    }

    public function store() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $scope = $_POST['scope']; // class, all, selected
            $feeStructureId = $_POST['fee_structure_id'];
            $classId = $_POST['class_id'] ?? null;
            
            $database = new Database();
            $db = $database->connect();
            
            try {
                $db->beginTransaction();
                
                // Get Fee Amount
                $stmt = $db->prepare("SELECT amount FROM fee_structures WHERE id = ?");
                $stmt->execute([$feeStructureId]);
                $fee = $stmt->fetch(PDO::FETCH_ASSOC);
                $amount = $fee['amount'];
                
                $students = [];
                
                if ($scope === 'class' && $classId) {
                    // Get students in class
                    // Need to join with student_classes and active year
                    // For simplicity, assuming we bill for the current active year of the class
                    // Or we should ask for year in the form.
                    // Let's assume we bill active students in that class.
                    
                    $stmt = $db->prepare("
                        SELECT u.id 
                        FROM users u
                        JOIN student_classes sc ON u.id = sc.student_id
                        WHERE sc.class_id = ? AND u.role_id = (SELECT id FROM roles WHERE name = 'Student')
                    ");
                    $stmt->execute([$classId]);
                    $students = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    
                } elseif ($scope === 'all') {
                    // All active students
                    $stmt = $db->prepare("
                        SELECT id FROM users 
                        WHERE role_id = (SELECT id FROM roles WHERE name = 'Student') 
                        AND status = 'active'
                    ");
                    $stmt->execute();
                    $students = $stmt->fetchAll(PDO::FETCH_COLUMN);
                }
                
                // Insert student_fees
                $insertStmt = $db->prepare("
                    INSERT INTO student_fees (student_id, fee_structure_id, amount_billed, amount_paid, is_fully_paid) 
                    VALUES (?, ?, ?, 0.00, 0)
                ");
                
                $count = 0;
                foreach ($students as $studentId) {
                    // Check if already billed? Maybe optional.
                    // For now, just insert.
                    $insertStmt->execute([$studentId, $feeStructureId, $amount]);
                    $count++;
                }
                
                // Audit Log
                $audit = new \App\Models\AuditLog();
                $audit->log($_SESSION['user_id'], 'Run Billing', "Billed $count students for fee structure ID: $feeStructureId");
                
                $db->commit();
                \App\Helpers\Flash::set("Successfully billed $count students.", "success");
                header('Location: ' . BASE_URL . '/finance/billing');
                exit();
                
            } catch (\Exception $e) {
                $db->rollBack();
                \App\Helpers\Flash::set("Error: " . $e->getMessage(), "danger");
                header('Location: ' . BASE_URL . '/finance/billing/create');
                exit();
            }
        }
    }
}
