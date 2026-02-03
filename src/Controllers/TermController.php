<?php

namespace App\Controllers;

use App\Models\Term;
use App\Models\AcademicYear;
use App\Core\Auth;

class TermController {
    public function index() {
        Auth::requireRole(['Super Admin']);
        $termModel = new Term();
        $terms = $termModel->getAll();
        
        $yearModel = new AcademicYear();
        $years = $yearModel->getAll();
        
        require_once __DIR__ . '/../Views/academic/terms.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin']);
        $data = [
            'academic_year_id' => $_POST['academic_year_id'],
            'name' => $_POST['name'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date']
        ];
        
        $model = new Term();
        if ($model->create($data)) {
            header('Location: ' . BASE_URL . '/terms');
        } else {
            echo "Error creating term";
        }
    }

    public function setActive() {
        Auth::requireRole(['Super Admin']);
        $id = $_POST['id'];
        $model = new Term();
        if ($model->setActive($id)) {
            header('Location: ' . BASE_URL . '/terms');
        } else {
            echo "Error setting active term";
        }
    }
}
