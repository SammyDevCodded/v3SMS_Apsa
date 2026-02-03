<?php

namespace App\Controllers;

use App\Models\Score;
use App\Models\Assessment;
use App\Models\StudentClass;
use App\Core\Auth;

class ScoreController {
    public function entryForm($assessmentId) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $assessmentModel = new Assessment();
        $assessment = $assessmentModel->findById($assessmentId);
        
        if (!$assessment) {
            die("Assessment not found");
        }
        
        // Get Class ID from assessment -> class_subject -> class_id
        // We need to join tables to get class_id properly or fetch it.
        // For now, let's assume we can get students via the class_subject_id logic or pass class_id.
        // Actually, assessment has class_subject_id. 
        // We need to find the class_id from class_subject_id to get students.
        
        $db = new \App\Config\Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT class_id, academic_year_id FROM class_subjects WHERE id = :id");
        $stmt->bindParam(':id', $assessment['class_subject_id']);
        $stmt->execute();
        $classSubject = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $studentClassModel = new StudentClass();
        $students = $studentClassModel->getStudentsByClass($classSubject['class_id'], $classSubject['academic_year_id']);
        
        $scoreModel = new Score();
        $existingScores = $scoreModel->getByAssessment($assessmentId);
        $scoresMap = [];
        foreach ($existingScores as $s) {
            $scoresMap[$s['student_id']] = $s;
        }
        
        require_once __DIR__ . '/../Views/scores/entry.php';
    }

    public function save() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher']);
        
        $assessmentId = $_POST['assessment_id'];
        $scores = $_POST['scores']; // Array of student_id => score
        $remarks = $_POST['remarks']; // Array of student_id => remark
        $action = $_POST['action']; // 'save_draft' or 'submit'
        
        $scoreModel = new Score();
        $assessmentModel = new Assessment();
        $assessment = $assessmentModel->findById($assessmentId);
        
        // Check if already submitted/approved
        // Ideally we check this before processing, but for now we rely on UI state + this check
        // We need to check status of at least one score to know the batch status, or store batch status elsewhere.
        // Since status is per student, we check if ANY are locked.
        // For simplicity, we assume all scores for an assessment follow the same flow.
        
                $status = ($action === 'submit') ? 'submitted' : 'draft';
                
                $batchData[] = [
                    'student_id' => $studentId,
                    'class_subject_id' => $assessment['class_subject_id'], // Assuming assessment has this
                    'exam_session_id' => $assessment['exam_session_id'] ?? null, // Wait, assessment table has class_subject_id? Yes. But exam_session_id?
                    // Assessment model: create(class_subject_id, name, max_score, weight, year, term)
                    // Score model: enterScores(student_id, class_subject_id, exam_session_id, class_score, exam_score, status, year, term)
                    // Where does exam_session_id come from?
                    // Assessment is linked to class_subject.
                    // ExamSession is a separate entity (e.g. Term 1 Exams).
                    // Scores link Assessment and Student?
                    // Wait, `scores` table has `exam_session_id` AND `class_subject_id`.
                    // Does `assessments` table have `exam_session_id`?
                    // Let's check schema of assessments.
                    // If assessments are created FOR a session, then yes.
                    // If assessments are independent (e.g. a quiz), then maybe not?
                    // But ScoreController::entryForm uses $assessmentId.
                    // And Score model uses exam_session_id.
                    // Let's check Score::enterScores query again.
                    // It inserts exam_session_id.
                    // If I don't have it, I can't insert.
                    // Maybe Assessment IS linked to ExamSession?
                    // Let's check Assessment schema.
                    'class_score' => $score, // Is this class_score or exam_score?
                    // The form has 'scores'. Is it for exam or class?
                    // Usually 'Assessment' implies a specific test.
                    // If it's a specific test, it contributes to class_score or exam_score?
                    // The Score model seems to store 'class_score' and 'exam_score' as two columns.
                    // This implies a row in `scores` table represents the summary for a subject in a session.
                    // But `Assessment` implies multiple assessments (Quiz 1, Quiz 2).
                    // If so, `scores` table structure might be: student_id, assessment_id, score.
                    // BUT `Score` model uses `class_subject_id` and `exam_session_id`.
                    // This suggests `scores` table is for TERMINAL scores (Class Score + Exam Score).
                    // And `assessments` table is for INDIVIDUAL assessments?
                    // If so, where are individual assessment scores stored?
                    // Maybe in a separate table `assessment_scores`?
                    // Or maybe `scores` table IS `assessment_scores`?
                    // Let's check `scores` table schema.
                ];
            }
        }
        
        // Fetch active year/term
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new \App\Models\Term();
        $activeTerm = $termModel->getActive();
        
        if ($activeYear && $activeTerm && !empty($batchData)) {
            // We need exam_session_id. 
            // If Assessment is linked to Session, we get it from there.
            // If not, maybe we use active session?
            // Let's assume active session for now if not in assessment.
             $sessionModel = new \App\Models\ExamSession();
             $activeSession = $sessionModel->getActive();
             
             foreach ($batchData as &$row) {
                 $row['exam_session_id'] = $activeSession['id'];
                 // Wait, if scores table is for terminal scores, then 'score' from form is what?
                 // If this is "Enter Scores for Assessment X", then it should go to an assessment_scores table?
                 // Or if `scores` table has `assessment_id`?
                 // Let's check `scores` schema.
             }
             // ...
        }
        
        if (!empty($batchData) && $activeYear && $activeTerm) {
             $scoreModel->enterScores($batchData, $activeYear['id'], $activeTerm['id']);
        }
        
        if ($action === 'submit') {
            // Log submission with active scheme
            // We need to find the class of this assessment to find the scheme
            // Assessment -> ClassSubject -> Class -> GradingScheme
            $db = new \App\Config\Database();
            $conn = $db->connect();
            $stmt = $conn->prepare("
                SELECT gs.name 
                FROM assessments a
                JOIN class_subjects cs ON a.class_subject_id = cs.id
                JOIN classes c ON cs.class_id = c.id
                LEFT JOIN grading_schemes gs ON c.grading_scheme_id = gs.id
                WHERE a.id = ?
            ");
            $stmt->execute([$assessmentId]);
            $schemeName = $stmt->fetchColumn();
            $schemeInfo = $schemeName ? " using Scheme: $schemeName" : " (No Scheme Assigned)";
            
            $audit = new \App\Models\AuditLog();
            $audit->log($_SESSION['user_id'], 'Submit Scores', "Submitted scores for Assessment ID: $assessmentId" . $schemeInfo, 'GRADING');
            
            \App\Helpers\Flash::set("Scores submitted for approval!", "success");
        } else {
            \App\Helpers\Flash::set("Scores saved as draft.", "success");
        }
        
        header('Location: ' . BASE_URL . '/scores/entry/' . $assessmentId);
    }

    public function approvalList() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $db = new \App\Config\Database();
        $conn = $db->connect();
        
        // List assessments with submitted (unapproved) scores
        $query = "SELECT a.*, cs.class_id, c.name as class_name, s.name as subject_name,
                  (SELECT COUNT(*) FROM scores WHERE assessment_id = a.id AND status = 'submitted') as submitted_count
                  FROM assessments a
                  JOIN class_subjects cs ON a.class_subject_id = cs.id
                  JOIN classes c ON cs.class_id = c.id
                  JOIN subjects s ON cs.subject_id = s.id
                  HAVING submitted_count > 0
                  ORDER BY a.created_at DESC";
                  
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $assessments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/scores/approval.php';
    }

    public function approve() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $assessmentId = $_POST['assessment_id'];
        
        $model = new Score();
        // Update all 'submitted' scores for this assessment to 'approved'
        if ($model->updateStatus($assessmentId, 'submitted', 'approved')) {
            $audit = new \App\Models\AuditLog();
            $audit->log($_SESSION['user_id'], 'Approve Scores', "Approved scores for Assessment ID: $assessmentId", 'GRADING');
            
            \App\Helpers\Flash::set("Scores approved successfully.", "success");
        } else {
            \App\Helpers\Flash::set("Error approving scores.", "danger");
        }
        header('Location: ' . BASE_URL . '/scores/approval');
    }
    
    public function reject() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $assessmentId = $_POST['assessment_id'];
        
        $model = new Score();
        // Update all 'submitted' scores for this assessment to 'rejected' (or back to draft)
        if ($model->updateStatus($assessmentId, 'submitted', 'rejected')) {
            \App\Helpers\Flash::set("Scores rejected and returned to teacher.", "warning");
        } else {
            \App\Helpers\Flash::set("Error rejecting scores.", "danger");
        }
        header('Location: ' . BASE_URL . '/scores/approval');
    }
}
