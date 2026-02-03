<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\Attendance;
use App\Models\ReportComment;
use App\Models\AcademicYear;
use App\Models\Term;

class AcademicDataController {
    
    public function attendanceForm() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $classId = $_GET['class_id'] ?? null;
        $classModel = new SchoolClass();
        $classes = $classModel->getAll();
        
        $students = [];
        if ($classId) {
            // Get students in class
            $database = new \App\Config\Database();
            $db = $database->connect();
            $stmt = $db->prepare("
                SELECT u.id, u.first_name, u.last_name, u.username
                FROM users u
                JOIN student_classes sc ON u.id = sc.student_id
                JOIN academic_years ay ON sc.academic_year_id = ay.id
                WHERE sc.class_id = ? AND ay.is_active = 1
                ORDER BY u.last_name
            ");
            $stmt->execute([$classId]);
            $students = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            // Fetch existing attendance
            $yearModel = new AcademicYear();
            $activeYear = $yearModel->getActive();
            $termModel = new Term();
            $activeTerm = $termModel->getActive();
            
            if ($activeYear && $activeTerm) {
                $attModel = new Attendance();
                foreach ($students as &$student) {
                    $data = $attModel->get($student['id'], $activeYear['id'], $activeTerm['id']);
                    $student['days_present'] = $data['days_present'] ?? '';
                    $student['days_opened'] = $data['days_opened'] ?? '';
                }
            }
        }
        
        require_once __DIR__ . '/../Views/academic/attendance.php';
    }

    public function saveAttendance() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            die("Active Session not set.");
        }
        
        $attModel = new Attendance();
        $students = $_POST['students'] ?? [];
        
        foreach ($students as $studentId => $data) {
            $saveData = [
                'student_id' => $studentId,
                'academic_year_id' => $activeYear['id'],
                'term_id' => $activeTerm['id'],
                'days_present' => $data['present'],
                'days_opened' => $data['opened']
            ];
            $attModel->save($saveData);
        }
        
        \App\Helpers\Flash::set("Attendance saved successfully!", "success");
        header('Location: ' . BASE_URL . '/academic/attendance?class_id=' . $_POST['class_id']);
    }

    public function commentsForm() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $classId = $_GET['class_id'] ?? null;
        $classModel = new SchoolClass();
        $classes = $classModel->getAll();
        
        $students = [];
        if ($classId) {
            $database = new \App\Config\Database();
            $db = $database->connect();
            $stmt = $db->prepare("
                SELECT u.id, u.first_name, u.last_name, u.username
                FROM users u
                JOIN student_classes sc ON u.id = sc.student_id
                JOIN academic_years ay ON sc.academic_year_id = ay.id
                WHERE sc.class_id = ? AND ay.is_active = 1
                ORDER BY u.last_name
            ");
            $stmt->execute([$classId]);
            $students = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            $yearModel = new AcademicYear();
            $activeYear = $yearModel->getActive();
            $termModel = new Term();
            $activeTerm = $termModel->getActive();
            
            if ($activeYear && $activeTerm) {
                $comModel = new ReportComment();
                foreach ($students as &$student) {
                    $data = $comModel->get($student['id'], $activeYear['id'], $activeTerm['id']);
                    $student['teacher_comment'] = $data['teacher_comment'] ?? '';
                    $student['headmaster_comment'] = $data['headmaster_comment'] ?? '';
                }
            }
        }
        
        require_once __DIR__ . '/../Views/academic/comments.php';
    }

    public function saveComments() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            die("Active Session not set.");
        }
        
        $comModel = new ReportComment();
        $students = $_POST['students'] ?? [];
        
        foreach ($students as $studentId => $data) {
            $saveData = [
                'student_id' => $studentId,
                'academic_year_id' => $activeYear['id'],
                'term_id' => $activeTerm['id'],
                'teacher_comment' => $data['teacher'],
                'headmaster_comment' => $data['headmaster']
            ];
            $comModel->save($saveData);
        }
        
        \App\Helpers\Flash::set("Comments saved successfully!", "success");
        header('Location: ' . BASE_URL . '/academic/comments?class_id=' . $_POST['class_id']);
    }
}
