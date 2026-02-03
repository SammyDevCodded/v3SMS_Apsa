<?php

namespace App\Controllers;

use App\Models\AcademicYear;
use App\Core\Auth;

class AcademicController {
    public function index() {
        Auth::requireRole(['Super Admin']);
        $model = new AcademicYear();
        $years = $model->getAll();
        require_once __DIR__ . '/../Views/academic/years.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin']);
        $data = [
            'name' => $_POST['name'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date']
        ];
        
        $model = new AcademicYear();
        if ($model->create($data)) {
            header('Location: ' . BASE_URL . '/academic-years');
        } else {
            echo "Error creating academic year";
        }
    }

    public function setActive() {
        Auth::requireRole(['Super Admin']);
        $id = $_POST['id'];
        $model = new AcademicYear();
        if ($model->setActive($id)) {
            header('Location: ' . BASE_URL . '/academic-years');
        } else {
            echo "Error setting active year";
        }
    }

    public function archive() {
        Auth::requireRole(['Super Admin']);
        $id = $_POST['id'];
        $model = new AcademicYear();
        if ($model->archive($id)) {
            // Log this action
            $audit = new \App\Models\AuditLog();
            $audit->log($_SESSION['user_id'], 'Archive Academic Year', "Archived Year ID: $id");
            
            header('Location: ' . BASE_URL . '/academic-years');
        } else {
            echo "Error archiving year";
        }
    }
}
