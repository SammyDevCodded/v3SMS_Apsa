<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Config\Database;
use PDO;

class FinancialReportController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        $database = new Database();
        $db = $database->connect();
        
        // Summary Stats
        $stats = [
            'total_billed' => 0,
            'total_collected' => 0,
            'outstanding' => 0
        ];
        
        $stmt = $db->query("
            SELECT 
                SUM(amount_billed) as billed,
                SUM(amount_paid) as paid
            FROM student_fees
        ");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            $stats['total_billed'] = $result['billed'] ?? 0;
            $stats['total_collected'] = $result['paid'] ?? 0;
            $stats['outstanding'] = $stats['total_billed'] - $stats['total_collected'];
        }
        
        require_once __DIR__ . '/../Views/finance/reports/index.php';
    }

    public function statement() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant', 'Parent', 'Student']);
        
        $studentId = $_GET['student_id'] ?? null;
        
        // If student/parent, force their ID
        if ($_SESSION['role_name'] === 'Student') {
            $studentId = $_SESSION['user_id'];
        }
        // Parent logic to check relationship needed here if implemented fully
        
        if (!$studentId) {
            \App\Helpers\Flash::set("Student ID required.", "warning");
            header('Location: ' . BASE_URL . '/finance/reports');
            exit();
        }
        
        $database = new Database();
        $db = $database->connect();
        
        // Fetch Student
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            die("Student not found.");
        }

        // Fetch Fees
        $stmt = $db->prepare("
            SELECT sf.*, fs.name, fs.fee_type, fs.academic_year_id, fs.term_id,
                   ay.name as year_name, t.name as term_name
            FROM student_fees sf
            JOIN fee_structures fs ON sf.fee_structure_id = fs.id
            JOIN academic_years ay ON fs.academic_year_id = ay.id
            JOIN terms t ON fs.term_id = t.id
            WHERE sf.student_id = ?
            ORDER BY ay.start_date DESC, t.start_date DESC
        ");
        $stmt->execute([$studentId]);
        $fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Fetch Payments
        $stmt = $db->prepare("
            SELECT * FROM payments WHERE student_id = ? ORDER BY payment_date DESC
        ");
        $stmt->execute([$studentId]);
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/finance/reports/statement.php';
    }
}
