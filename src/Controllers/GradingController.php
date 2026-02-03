<?php

namespace App\Controllers;

use App\Models\GradingScheme;
use App\Core\Auth;

class GradingController {
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $model = new GradingScheme();
        $schemes = $model->getAll();
        require_once __DIR__ . '/../Views/grading/index.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $data = [
            'name' => $_POST['name'],
            'type' => $_POST['type'],
            'description' => $_POST['description']
        ];
        
        $model = new GradingScheme();
        if ($model->create($data)) {
            $audit = new \App\Models\AuditLog();
            $audit->log($_SESSION['user_id'], 'Create Grading Scheme', "Created scheme: " . $data['name'], 'GRADING');
            header('Location: ' . BASE_URL . '/grading');
        } else {
            echo "Error creating scheme";
        }
    }

    public function addRule() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $data = [
            'scheme_id' => $_POST['scheme_id'],
            'grade_label' => $_POST['grade_label'],
            'min_score' => $_POST['min_score'],
            'max_score' => $_POST['max_score'],
            'remark' => $_POST['remark'],
            'gpa_point' => !empty($_POST['gpa_point']) ? $_POST['gpa_point'] : null
        ];
        
        $model = new GradingScheme();
        if ($model->addRule($data)) {
            $audit = new \App\Models\AuditLog();
            $audit->log($_SESSION['user_id'], 'Add Grading Rule', "Added rule " . $data['grade_label'] . " to scheme ID: " . $data['scheme_id'], 'GRADING');
            header('Location: ' . BASE_URL . '/grading/rules/' . $_POST['scheme_id']);
        } else {
            echo "Error adding rule";
        }
    }

    public function viewRules($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $model = new GradingScheme();
        $rules = $model->getRules($id);
        $schemeId = $id;
        require_once __DIR__ . '/../Views/admin/grading_audit.php';
    }
}
