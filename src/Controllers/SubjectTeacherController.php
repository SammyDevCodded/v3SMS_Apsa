<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\ClassSubject;
use App\Models\SubjectTeacher;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Helpers\Flash;

class SubjectTeacherController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            Flash::set("Active Academic Year or Term not set.", "danger");
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        
        $csModel = new ClassSubject();
        $assignments = $csModel->getAll($activeYear['id'], $activeTerm['id']);
        
        // Fetch all teachers for the modal dropdown
        $userModel = new User();
        // Assuming role_id 2 is Teacher, or use getByRole if available
        // We added getByRole to User model earlier? Let's check or just query.
        // User model has getByRole('Teacher')
        $teachers = $userModel->getByRole('Teacher');
        
        require_once __DIR__ . '/../Views/subject_teacher/index.php';
    }

    public function manage($classSubjectId) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $stModel = new SubjectTeacher();
        $assignedTeachers = $stModel->getTeachersByClassSubject($classSubjectId);
        
        header('Content-Type: application/json');
        echo json_encode($assignedTeachers);
    }

    public function assign() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classSubjectId = $_POST['class_subject_id'];
        $teacherId = $_POST['teacher_id'];
        $isPrimary = isset($_POST['is_primary']) ? 1 : 0;
        
        $stModel = new SubjectTeacher();
        if ($stModel->assign($classSubjectId, $teacherId, $isPrimary)) {
            Flash::set("Teacher assigned successfully", "success");
        } else {
            Flash::set("Teacher already assigned or error occurred", "danger");
        }
        
        $redirect = $_POST['redirect_to'] ?? '/subject-teachers';
        header('Location: ' . BASE_URL . $redirect);
    }

    public function remove() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classSubjectId = $_POST['class_subject_id'];
        $teacherId = $_POST['teacher_id'];
        
        $stModel = new SubjectTeacher();
        if ($stModel->remove($classSubjectId, $teacherId)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error removing teacher']);
        }
    }
}
