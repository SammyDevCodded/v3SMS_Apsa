<?php

namespace App\Controllers;

use App\Models\ReportCard;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Core\Auth;

class ReportCardController {
    public function index() {
        Auth::requireRole([1, 2, 3, 6, 7]); // Admin, Parent, Student
        
        // If student, force their ID
        // If parent, force their child's ID (not implemented yet)
        // If admin, allow selection
        
        $student_id = $_GET['student_id'] ?? null;
        $year_id = $_GET['year_id'] ?? null;
        $term_id = $_GET['term_id'] ?? null;

        if ($student_id && $year_id && $term_id) {
            $reportModel = new ReportCard();
            $data = $reportModel->getStudentReport($student_id, $year_id, $term_id);
            
            $userModel = new User();
            $student = $userModel->findById($student_id);
            
            require_once __DIR__ . '/../Views/reports/card.php';
        } else {
            // Show selection form
            $yearModel = new AcademicYear();
            $years = $yearModel->getAll();
            
            // Fetch terms if year selected (omitted for simplicity, just fetch all terms or assume active)
            // Ideally this is a dynamic form
            
            require_once __DIR__ . '/../Views/reports/select.php';
        }
    }
}
