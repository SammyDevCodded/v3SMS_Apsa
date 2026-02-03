<?php

namespace App\Controllers;

use App\Models\AcademicYear;
use App\Models\Term;
use App\Core\Auth;
use App\Config\Database;
use PDO;

class FeeController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        $database = new Database();
        $db = $database->connect();
        
        // Fetch Fee Structures with Year and Term names
        $query = "
            SELECT fs.*, ay.name as year_name, t.name as term_name 
            FROM fee_structures fs
            JOIN academic_years ay ON fs.academic_year_id = ay.id
            JOIN terms t ON fs.term_id = t.id
            ORDER BY ay.start_date DESC, t.start_date DESC, fs.name ASC
        ";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/finance/fees/index.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        $yearModel = new AcademicYear();
        $years = $yearModel->getAll();
        
        // We need terms too, ideally filtered by active year or AJAX loaded. 
        // For simplicity, let's fetch all terms or just active ones.
        // Let's fetch all terms for now.
        $termModel = new Term();
        $terms = $termModel->getAll(); // Need to ensure getAll exists in Term model
        
        require_once __DIR__ . '/../Views/finance/fees/create.php';
    }

    public function store() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Accountant']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->connect();
            
            try {
                $stmt = $db->prepare("INSERT INTO fee_structures (academic_year_id, term_id, name, fee_type, amount, description) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['academic_year_id'],
                    $_POST['term_id'],
                    $_POST['name'],
                    $_POST['fee_type'],
                    $_POST['amount'],
                    $_POST['description']
                ]);
                
                // Audit Log
                $audit = new \App\Models\AuditLog();
                $audit->log($_SESSION['user_id'], 'Create Fee Structure', "Created fee: " . $_POST['name'] . " (" . $_POST['amount'] . ")");
                
                \App\Helpers\Flash::set("Fee structure created successfully!", "success");
                header('Location: ' . BASE_URL . '/finance/fees');
                exit();
                
            } catch (\Exception $e) {
                \App\Helpers\Flash::set("Error: " . $e->getMessage(), "danger");
                header('Location: ' . BASE_URL . '/finance/fees/create');
                exit();
            }
        }
    }
}
