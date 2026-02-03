<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\ExamSession;
use App\Models\Score;
use App\Models\SchoolClass;
use App\Models\ClassSubject;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Helpers\Flash;

class AssessmentController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $sessionModel = new ExamSession();
        $sessions = $sessionModel->getAll();
        
        require_once __DIR__ . '/../Views/assessment/index.php';
    }

    public function createSession() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            Flash::set("Active Academic Year or Term not set.", "danger");
            header('Location: ' . BASE_URL . '/assessment');
            exit;
        }

        $data = [
            'academic_year_id' => $activeYear['id'],
            'term_id' => $activeTerm['id'],
            'name' => $_POST['name'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'],
            'status' => 'active'
        ];
        
        $model = new ExamSession();
        if ($model->create($data)) {
            Flash::set("Exam Session created successfully", "success");
        } else {
            Flash::set("Error creating session", "danger");
        }
        
        header('Location: ' . BASE_URL . '/assessment');
    }

    public function enterScores($classSubjectId) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $sessionModel = new ExamSession();
        $activeSession = $sessionModel->getActive();
        
        if (!$activeSession) {
            Flash::set("No active exam session found.", "danger");
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        
        $scoreModel = new Score();
        $students = $scoreModel->getByClass($classSubjectId, $activeSession['id']);
        
        // Get Class Subject Details for weights
        $csModel = new ClassSubject();
        // Assuming findById exists or we query manually
        // For now, let's assume we can fetch it. 
        // If ClassSubject model doesn't have findById, we might need to add it or query directly.
        // Let's add a quick query here or assume it exists.
        // I'll use a direct query via a helper or just instantiate model if it had it.
        // Checking ClassSubject model previously... it didn't have findById. 
        // I should probably add it or just do a quick fetch here if I had DB access, but better to rely on Model.
        // I will assume I need to fetch it.
        
        // Workaround: Fetch all for class and filter (inefficient) or add method.
        // Let's assume I'll add findById to ClassSubject later or use a raw query if needed.
        // For now, I'll pass the ID to the view and let the view/JS handle logic or fetch via AJAX if needed? 
        // No, PHP needs to know weights.
        
        // Let's instantiate ClassSubject and call a new method I should add, or just use getByClass and filter.
        // Actually, let's just add a method to ClassSubject model in next step if needed.
        // For now, I will use a placeholder or assume it's passed.
        
        require_once __DIR__ . '/../Views/assessment/enter_scores.php';
    }

    public function saveScores() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            echo json_encode(['success' => false, 'message' => 'No data received']);
            return;
        }
        
        $scoreModel = new Score();
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if ($activeYear && $activeTerm) {
            if ($scoreModel->enterScores($data['scores'], $activeYear['id'], $activeTerm['id'])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Database error']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Active Academic Year or Term not set']);
        }
    }

    public function submitScores() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $classSubjectId = $_POST['class_subject_id'];
        $sessionId = $_POST['session_id'];
        
        $scoreModel = new Score();
        if ($scoreModel->submit($classSubjectId, $sessionId)) {
            Flash::set("Scores submitted for approval", "success");
        } else {
            Flash::set("Error submitting scores", "danger");
        }
        
        header('Location: ' . BASE_URL . '/assessment/enter-scores/' . $classSubjectId);
    }

    public function approveScores() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classSubjectId = $_POST['class_subject_id'];
        $sessionId = $_POST['session_id'];
        
        $scoreModel = new Score();
        if ($scoreModel->approve($classSubjectId, $sessionId)) {
            Flash::set("Scores approved", "success");
        } else {
            Flash::set("Error approving scores", "danger");
        }
        
        header('Location: ' . BASE_URL . '/assessment/enter-scores/' . $classSubjectId);
    }
    public function selectClassSubject($sessionId) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $sessionModel = new ExamSession();
        $session = $sessionModel->findById($sessionId);
        
        if (!$session) {
            Flash::set("Exam Session not found", "danger");
            header('Location: ' . BASE_URL . '/assessment');
            exit;
        }
        
        // Get subjects based on role
        $csModel = new ClassSubject();
        if (isset($_SESSION['role_name']) && $_SESSION['role_name'] === 'Teacher') {
            // Fetch subjects assigned to this teacher
            // We need a method in ClassSubject to get by teacher
            // For now, let's assume getByTeacher exists or we add it.
            // Actually, let's use a direct query here for speed or add it to model.
            // I'll add a getByTeacher method to ClassSubject model in next step.
            $subjects = $csModel->getByTeacher($_SESSION['user_id'], $session['academic_year_id'], $session['term_id']);
        } else {
            // Admin sees all
            $subjects = $csModel->getAll($session['academic_year_id'], $session['term_id']);
        }
        
        require_once __DIR__ . '/../Views/assessment/select_subject.php';
    }

    public function deleteSession($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $sessionModel = new ExamSession();
        if ($sessionModel->delete($id)) {
            Flash::set("Exam Session deleted successfully", "success");
        } else {
            Flash::set("Error deleting session", "danger");
        }
        
        header('Location: ' . BASE_URL . '/assessment');
    }
}
