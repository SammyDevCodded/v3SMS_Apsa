<?php

namespace App\Controllers;

use App\Models\Subject;
use App\Core\Auth;

class SubjectController {
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $search = $_GET['q'] ?? '';
        $classId = $_GET['class_id'] ?? '';
        
        $subjectModel = new Subject();
        $subjects = $subjectModel->getAll($search, $classId);
        
        // Fetch classes for filter dropdown
        $classModel = new \App\Models\SchoolClass();
        $classes = $classModel->getAll();
        
        require_once __DIR__ . '/../Views/subjects/index.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $data = [
            'name' => $_POST['name'],
            'code' => $_POST['code'],
            'category' => $_POST['category'] ?? 'Core',
            'department' => $_POST['department'] ?? null,
            'status' => $_POST['status'] ?? 'Active'
        ];
        
        $model = new Subject();
        if ($model->create($data)) {
            $subjectId = $model->getLastInsertId(); // Need to implement this in Model or use DB connection
            
            // Optional: Assign to class
            if (!empty($_POST['class_id'])) {
                $classId = $_POST['class_id'];
                $yearModel = new \App\Models\AcademicYear();
                $activeYear = $yearModel->getActive();
                $termModel = new \App\Models\Term();
                $activeTerm = $termModel->getActive();
                
                if ($activeYear && $activeTerm) {
                    $csModel = new \App\Models\ClassSubject();
                    $csModel->assign([
                        'academic_year_id' => $activeYear['id'],
                        'term_id' => $activeTerm['id'],
                        'class_id' => $classId,
                        'subject_id' => $subjectId
                    ]);
                }
            }
            
            header('Location: ' . BASE_URL . '/subjects');
        } else {
            echo "Error creating subject";
        }
    }
    public function edit($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $model = new Subject();
        $subject = $model->findById($id);
        
        if ($subject) {
            header('Content-Type: application/json');
            echo json_encode($subject);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Subject not found']);
        }
    }

    public function update($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $data = [
            'name' => $_POST['name'],
            'code' => $_POST['code'],
            'category' => $_POST['category'] ?? 'Core',
            'department' => $_POST['department'] ?? null,
            'status' => $_POST['status'] ?? 'Active'
        ];
        
        $model = new Subject();
        if ($model->update($id, $data)) {
            header('Location: ' . BASE_URL . '/subjects');
        } else {
            echo "Error updating subject";
        }
    }

    public function delete($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $model = new Subject();
        if ($model->delete($id)) {
            header('Location: ' . BASE_URL . '/subjects');
        } else {
            echo "Error deleting subject";
        }
    }

    public function getProfile($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $model = new Subject();
        $subject = $model->findById($id);
        
        if (!$subject) {
            http_response_code(404);
            echo json_encode(['error' => 'Subject not found']);
            return;
        }
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        if ($activeYear) {
            $assignedClasses = $model->getAssignedClasses($id, $activeYear['id']);
            $assignedTeachers = $model->getAssignedTeachers($id, $activeYear['id']);
            $academicHistory = $model->getAcademicHistory($id, $activeYear['id']);
        } else {
            $assignedClasses = [];
            $assignedTeachers = [];
            $academicHistory = [];
        }
        
        header('Content-Type: application/json');
        echo json_encode([
            'subject' => $subject,
            'classes' => $assignedClasses,
            'teachers' => $assignedTeachers,
            'academic' => $academicHistory
        ]);
    }
}
