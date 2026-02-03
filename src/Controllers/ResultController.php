<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Score;
use App\Models\ClassSubject;
use App\Models\GradingScheme;
use App\Models\ExamSession;
use App\Models\User;
use App\Helpers\Flash;

class ResultController {
    
    public function calculate($classSubjectId, $sessionId) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $scoreModel = new Score();
        $csModel = new ClassSubject();
        $gradingModel = new GradingScheme();
        
        // Fetch all scores for this class/subject/session
        // We need a method in Score model to get scores by class/session which we have: getByClass
        $scores = $scoreModel->getByClass($classSubjectId, $sessionId);
        
        // Fetch weights from class_subjects
        // We need to fetch the specific class_subject details
        // I'll add a findById to ClassSubject or just query it here.
        // Let's assume we can get it.
        $db = (new \App\Config\Database())->connect();
        $stmt = $db->prepare("SELECT * FROM class_subjects WHERE id = ?");
        $stmt->execute([$classSubjectId]);
        $classSubject = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$classSubject) {
            Flash::set("Class Subject not found", "danger");
            header('Location: ' . BASE_URL . '/assessment/enter-scores/' . $classSubjectId . '/' . $sessionId);
            exit;
        }
        
        $classWeight = $classSubject['class_score_weight'] ?? 30;
        $examWeight = $classSubject['exam_score_weight'] ?? 70;
        
        // Fetch Grading Rules (Assuming a default scheme or one linked to class/subject/year)
        // For now, let's fetch the first scheme or a default one.
        // Ideally, this should be configured per class or globally.
        $schemes = $gradingModel->getAll();
        $schemeId = $schemes[0]['id'] ?? null; // Fallback to first
        
        if (!$schemeId) {
             Flash::set("No grading scheme found. Please configure one.", "danger");
             header('Location: ' . BASE_URL . '/assessment/enter-scores/' . $classSubjectId . '/' . $sessionId);
             exit;
        }
        
        $rules = $gradingModel->getRules($schemeId);
        
        $count = 0;
        foreach ($scores as $studentScore) {
            // Check if scores exist
            if (!isset($studentScore['class_score']) || !isset($studentScore['exam_score'])) {
                continue; // Skip if incomplete
            }
            
            $total = ($studentScore['class_score'] * $classWeight / 100) + ($studentScore['exam_score'] * $examWeight / 100);
            $total = round($total, 2);
            
            $grade = $gradingModel->calculateGrade($total, $rules);
            
            $gradeLabel = $grade ? $grade['grade_label'] : 'N/A';
            $remark = $grade ? $grade['remark'] : '';
            
            $scoreModel->updateCalculations(
                $classSubjectId, 
                $sessionId, 
                $studentScore['student_id'], 
                $total, 
                $gradeLabel, 
                $remark
            );
            $count++;
        }
        
        Flash::set("Calculated results for $count students.", "success");
        header('Location: ' . BASE_URL . '/assessment/enter-scores/' . $classSubjectId . '/' . $sessionId);
    }

    public function viewReport($studentId) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher', 'Student', 'Parent']);
        
        // Access Control
        if ($_SESSION['role_name'] === 'Student' && $_SESSION['user_id'] != $studentId) {
             Flash::set("Unauthorized", "danger");
             header('Location: ' . BASE_URL . '/dashboard');
             exit;
        }
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new \App\Models\Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            Flash::set("Active Academic Year or Term not set.", "danger");
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        
        $scoreModel = new Score();
        $reportData = $scoreModel->getStudentReport($studentId, $activeYear['id'], $activeTerm['id']);
        
        $userModel = new User();
        $student = $userModel->findById($studentId);
        
        // Calculate Average and Position (Optional/Later)
        
        require_once __DIR__ . '/../Views/results/report_card.php';
    }
}
