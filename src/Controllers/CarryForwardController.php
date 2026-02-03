<?php

namespace App\Controllers;

use App\Models\AcademicYear;
use App\Models\Term;
use App\Core\Auth;
use App\Config\Database;
use PDO;

class CarryForwardController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        $yearModel = new AcademicYear();
        $years = $yearModel->getAll();
        
        $termModel = new Term();
        $terms = $termModel->getAll();
        
        require_once __DIR__ . '/../Views/finance/carry_forward/index.php';
    }

    public function preview() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sourceYearId = $_POST['source_year_id'];
            $sourceTermId = $_POST['source_term_id'];
            
            $database = new Database();
            $db = $database->connect();
            
            // Find students with outstanding balances in source term
            $query = "
                SELECT 
                    u.id as student_id, u.first_name, u.last_name, u.admission_number,
                    SUM(sf.amount_billed - sf.amount_paid) as outstanding_balance
                FROM student_fees sf
                JOIN fee_structures fs ON sf.fee_structure_id = fs.id
                JOIN users u ON sf.student_id = u.id
                WHERE fs.academic_year_id = ? 
                AND fs.term_id = ? 
                AND sf.is_fully_paid = 0
                AND sf.status = 'active'
                GROUP BY u.id
                HAVING outstanding_balance > 0
            ";
            
            $stmt = $db->prepare($query);
            $stmt->execute([$sourceYearId, $sourceTermId]);
            $balances = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            require_once __DIR__ . '/../Views/finance/carry_forward/preview.php';
        }
    }

    public function process() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sourceYearId = $_POST['source_year_id'];
            $sourceTermId = $_POST['source_term_id'];
            $targetYearId = $_POST['target_year_id'];
            $targetTermId = $_POST['target_term_id'];
            
            $database = new Database();
            $db = $database->connect();
            
            try {
                $db->beginTransaction();
                
                // 1. Create 'Arrears' Fee Structure for Target Term
                // Check if exists first
                $stmt = $db->prepare("SELECT id FROM fee_structures WHERE academic_year_id = ? AND term_id = ? AND fee_type = 'Other' AND name LIKE 'Arrears%'");
                $stmt->execute([$targetYearId, $targetTermId]);
                $arrearsFeeId = $stmt->fetchColumn();
                
                if (!$arrearsFeeId) {
                    // Create generic Arrears structure (amount 0, will be overridden per student)
                    // Wait, fee_structures usually have fixed amount. 
                    // But student_fees has amount_billed. We can override amount_billed.
                    // So we create a placeholder structure.
                    
                    $stmt = $db->prepare("INSERT INTO fee_structures (academic_year_id, term_id, name, fee_type, amount, description) VALUES (?, ?, ?, 'Other', 0.00, 'Balance carried forward')");
                    $stmt->execute([$targetYearId, $targetTermId, 'Arrears B/F']);
                    $arrearsFeeId = $db->lastInsertId();
                }
                
                // 2. Fetch Balances again (to be safe)
                $query = "
                    SELECT 
                        sf.id as fee_id,
                        sf.student_id,
                        (sf.amount_billed - sf.amount_paid) as balance
                    FROM student_fees sf
                    JOIN fee_structures fs ON sf.fee_structure_id = fs.id
                    WHERE fs.academic_year_id = ? 
                    AND fs.term_id = ? 
                    AND sf.is_fully_paid = 0
                    AND sf.status = 'active'
                ";
                $stmt = $db->prepare($query);
                $stmt->execute([$sourceYearId, $sourceTermId]);
                $fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $studentBalances = [];
                $feeIdsToUpdate = [];
                
                foreach ($fees as $fee) {
                    if (!isset($studentBalances[$fee['student_id']])) {
                        $studentBalances[$fee['student_id']] = 0;
                    }
                    $studentBalances[$fee['student_id']] += $fee['balance'];
                    $feeIdsToUpdate[] = $fee['fee_id'];
                }
                
                // 3. Insert new student_fees for Arrears
                $insertStmt = $db->prepare("INSERT INTO student_fees (student_id, fee_structure_id, amount_billed, amount_paid, is_fully_paid) VALUES (?, ?, ?, 0.00, 0)");
                
                foreach ($studentBalances as $studentId => $amount) {
                    if ($amount > 0) {
                        $insertStmt->execute([$studentId, $arrearsFeeId, $amount]);
                    }
                }
                
                // 4. Update old fees status to 'carried_forward'
                if (!empty($feeIdsToUpdate)) {
                    $inQuery = implode(',', array_fill(0, count($feeIdsToUpdate), '?'));
                    $updateStmt = $db->prepare("UPDATE student_fees SET status = 'carried_forward' WHERE id IN ($inQuery)");
                    $updateStmt->execute($feeIdsToUpdate);
                }
                
                // Audit Log
                $audit = new \App\Models\AuditLog();
                $audit->log($_SESSION['user_id'], 'Carry Forward', "Carried forward balances from Year $sourceYearId Term $sourceTermId to Year $targetYearId Term $targetTermId");
                
                $db->commit();
                \App\Helpers\Flash::set("Balances carried forward successfully.", "success");
                header('Location: ' . BASE_URL . '/finance/billing'); // Redirect to billing or reports
                exit();
                
            } catch (\Exception $e) {
                $db->rollBack();
                \App\Helpers\Flash::set("Error: " . $e->getMessage(), "danger");
                header('Location: ' . BASE_URL . '/finance/carry-forward');
                exit();
            }
        }
    }
}
