<?php

namespace App\Controllers;

use App\Models\Score;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Core\Auth;

class ReportController {
    public function generate($studentId) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher', 'Student', 'Parent']);
        
        $data = $this->getReportData($studentId);
        
        // Extract variables for the view
        $student = $data['student'];
        $activeYear = $data['activeYear'];
        $activeTerm = $data['activeTerm'];
        $reportData = $data['reportData'];
        $attendance = $data['attendance'];
        $comments = $data['comments'];
        $position = $data['position'];
        $className = $data['class_name'];
        
        require_once __DIR__ . '/../Views/reports/card.php';
    }

    public function generateClass($classId) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classModel = new \App\Models\SchoolClass();
        $class = $classModel->findById($classId);
        
        if (!$class) {
            die("Class not found");
        }
        
        // Get all students in class
        $database = new \App\Config\Database();
        $db = $database->connect();
        $stmt = $db->prepare("
            SELECT u.id 
            FROM users u
            JOIN student_classes sc ON u.id = sc.student_id
            JOIN academic_years ay ON sc.academic_year_id = ay.id
            WHERE sc.class_id = ? AND ay.is_active = 1
        ");
        $stmt->execute([$classId]);
        $students = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        
        if (empty($students)) {
            die("No students found in this class.");
        }
        
        // We will buffer the output of generate() for each student and concatenate
        // This is a bit hacky but reuses the logic. 
        // Better approach: Refactor generate() to return data, then have a view render it.
        // For now, let's include a bulk view that loops.
        
        $reports = [];
        foreach ($students as $studentId) {
            // Capture data for each student
            // We need to replicate the logic in generate() but return data instead of requiring view
            $reports[] = $this->getReportData($studentId);
        }
        
        require_once __DIR__ . '/../Views/reports/bulk_card.php';
    }

    private function getReportData($studentId) {
        $userModel = new User();
        $student = $userModel->findById($studentId);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        $scoreModel = new Score();
        $rawScores = $scoreModel->getStudentReport($studentId, $activeYear['id'], $activeTerm['id']);
        
        $reportData = [];
        foreach ($rawScores as $row) {
            $subject = $row['subject_name'];
            if (!isset($reportData[$subject])) {
                $reportData[$subject] = [
                    'code' => $row['subject_code'],
                    'assessments' => [],
                    'total_score' => 0
                ];
            }
            $reportData[$subject]['assessments'][] = [
                'name' => $row['assessment_name'],
                'score' => $row['score_obtained'],
                'max' => $row['max_score']
            ];
            $reportData[$subject]['total_score'] += $row['score_obtained'];
        }
        
        // Grading Logic
        $classModel = new \App\Models\SchoolClass();
        $database = new \App\Config\Database();
        $db = $database->connect();
        $stmt = $db->prepare("SELECT class_id FROM student_classes WHERE student_id = ? AND academic_year_id = ?");
        $stmt->execute([$studentId, $activeYear['id']]);
        $classId = $stmt->fetchColumn();
        
        $gradingScheme = null;
        $gradingRules = [];
        if ($classId) {
            $gradingScheme = $classModel->getGradingScheme($classId);
            if ($gradingScheme) {
                $gradingSchemeModel = new \App\Models\GradingScheme();
                $gradingRules = $gradingSchemeModel->getRules($gradingScheme['id']);
            }
        }
        
        foreach ($reportData as &$data) {
            $score = $data['total_score'];
            $data['grade'] = '-';
            $data['remark'] = '-';
            if (!empty($gradingRules)) {
                $rule = $gradingSchemeModel->calculateGrade($score, $gradingRules);
                if ($rule) {
                    $data['grade'] = $rule['grade_label'];
                    $data['remark'] = $rule['remark'];
                }
            } else {
                 if ($score >= 70) $data['grade'] = 'A';
                elseif ($score >= 60) $data['grade'] = 'B';
                elseif ($score >= 50) $data['grade'] = 'C';
                elseif ($score >= 45) $data['grade'] = 'D';
                else $data['grade'] = 'F';
            }
        }
        
        // Attendance & Comments
        $attendanceModel = new \App\Models\Attendance();
        $attendance = $attendanceModel->get($studentId, $activeYear['id'], $activeTerm['id']);
        
        $commentModel = new \App\Models\ReportComment();
        $comments = $commentModel->get($studentId, $activeYear['id'], $activeTerm['id']);
        
        // Position
        $position = '-';
        if ($classId) {
            $stmt = $db->prepare("
                SELECT s.student_id, SUM(s.score_obtained) as total_score
                FROM scores s
                JOIN assessments a ON s.assessment_id = a.id
                JOIN class_subjects cs ON a.class_subject_id = cs.id
                WHERE cs.class_id = ? AND cs.academic_year_id = ? AND cs.term_id = ?
                GROUP BY s.student_id
                ORDER BY total_score DESC
            ");
            $stmt->execute([$classId, $activeYear['id'], $activeTerm['id']]);
            $rankings = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            $totalStudents = count($rankings);
            $rank = 1;
            foreach ($rankings as $r) {
                if ($r['student_id'] == $studentId) {
                    $position = $rank . ' / ' . $totalStudents;
                    break;
                }
                $rank++;
            }
        }

        return [
            'student' => $student,
            'activeYear' => $activeYear,
            'activeTerm' => $activeTerm,
            'reportData' => $reportData,
            'attendance' => $attendance,
            'comments' => $comments,
            'position' => $position,
            'class_name' => $classModel->findById($classId)['name'] ?? 'Unknown'
        ];
    }
}
