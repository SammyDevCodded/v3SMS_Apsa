<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Timetable;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\ClassSubject;
use App\Helpers\Flash;

class TimetableController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher', 'Student', 'Parent']);
        
        // Get all staff (teachers) for the dropdown
        $db = new \App\Config\Database();
        $conn = $db->connect();
        $stmt = $conn->query("SELECT id, first_name, last_name FROM staff_profiles ORDER BY first_name ASC");
        $teachers = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get all classes for the dropdown
        $stmt = $conn->query("SELECT id, name FROM classes ORDER BY name ASC");
        $classes = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/timetable/index.php';
    }

    public function getTeacherData($teacherId) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            echo json_encode(['error' => 'No active session']);
            return;
        }

        // 1. Get Subjects assigned to this teacher
        $classSubjectModel = new ClassSubject();
        $subjects = $classSubjectModel->getByTeacher($teacherId, $activeYear['id'], $activeTerm['id']);
        
        // 2. Get Current Timetable for this teacher
        $timetableModel = new Timetable();
        $timetable = $timetableModel->getByTeacher($teacherId, $activeYear['id'], $activeTerm['id']);
        
        echo json_encode([
            'subjects' => $subjects,
            'timetable' => $timetable
        ]);
    }

    public function getClassData($classId) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher', 'Student', 'Parent']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            echo json_encode(['error' => 'No active session']);
            return;
        }

        // Get Current Timetable for this class
        $timetableModel = new Timetable();
        $timetable = $timetableModel->getByClass($classId, $activeYear['id'], $activeTerm['id']);
        
        echo json_encode([
            'timetable' => $timetable
        ]);
    }

    public function store() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();

        if (!$activeYear || !$activeTerm) {
            Flash::set("Active Academic Year or Term not set.", "danger");
            header('Location: ' . BASE_URL . '/timetable');
            exit;
        }

        $data = [
            'academic_year_id' => $activeYear['id'],
            'term_id' => $activeTerm['id'],
            'class_id' => $_POST['class_id'],
            'subject_id' => $_POST['subject_id'],
            'teacher_id' => $_POST['teacher_id'],
            'day_of_week' => $_POST['day_of_week'],
            'start_time' => $_POST['start_time'],
            'end_time' => $_POST['end_time'],
            'room' => !empty($_POST['room']) ? $_POST['room'] : null
        ];
        
        $model = new Timetable();
        if ($model->create($data)) {
            Flash::set("Entry added successfully", "success");
        } else {
            Flash::set("Error: Conflict detected or invalid data", "danger");
        }
        
        // Redirect back to timetable page
        header('Location: ' . BASE_URL . '/timetable');
    }

    public function delete($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $model = new Timetable();
        if ($model->delete($id)) {
             Flash::set("Entry deleted", "success");
        } else {
             Flash::set("Error deleting entry", "danger");
        }
        
        header('Location: ' . BASE_URL . '/timetable');
    }
}
