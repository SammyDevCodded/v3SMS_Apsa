<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Score {
    private $conn;
    private $table = 'scores';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function enterScores($data, $academicYearId, $termId) {
        // $data is array of [student_id, class_subject_id, exam_session_id, class_score, exam_score]
        $query = "INSERT INTO " . $this->table . " 
                  (student_id, class_subject_id, exam_session_id, class_score, exam_score, status, academic_year_id, term_id) 
                  VALUES (:student_id, :class_subject_id, :exam_session_id, :class_score, :exam_score, 'draft', :academic_year_id, :term_id)
                  ON DUPLICATE KEY UPDATE 
                  class_score = VALUES(class_score), 
                  exam_score = VALUES(exam_score),
                  status = 'draft'"; // Reset to draft on update
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($data as $row) {
            $stmt->bindParam(':student_id', $row['student_id']);
            $stmt->bindParam(':class_subject_id', $row['class_subject_id']);
            $stmt->bindParam(':exam_session_id', $row['exam_session_id']);
            $stmt->bindParam(':class_score', $row['class_score']);
            $stmt->bindParam(':exam_score', $row['exam_score']);
            $stmt->bindParam(':academic_year_id', $academicYearId);
            $stmt->bindParam(':term_id', $termId);
            if (!$stmt->execute()) return false;
        }
        return true;
    }

    public function getByClass($classSubjectId, $sessionId) {
        $query = "SELECT s.id as student_id, s.first_name, s.last_name, s.admission_number,
                         sc.class_score, sc.exam_score, sc.status
                  FROM students s
                  JOIN student_classes sc_link ON s.id = sc_link.student_id
                  JOIN class_subjects cs ON cs.id = :class_subject_id
                  LEFT JOIN " . $this->table . " sc ON s.id = sc.student_id 
                                                  AND sc.class_subject_id = :class_subject_id 
                                                  AND sc.exam_session_id = :session_id
                  WHERE sc_link.class_id = cs.class_id
                  ORDER BY s.last_name, s.first_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_subject_id', $classSubjectId);
        $stmt->bindParam(':session_id', $sessionId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function submit($classSubjectId, $sessionId) {
        $query = "UPDATE " . $this->table . " SET status = 'submitted' 
                  WHERE class_subject_id = :csid AND exam_session_id = :esid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':csid', $classSubjectId);
        $stmt->bindParam(':esid', $sessionId);
        return $stmt->execute();
    }

    public function approve($classSubjectId, $sessionId) {
        $query = "UPDATE " . $this->table . " SET status = 'approved' 
                  WHERE class_subject_id = :csid AND exam_session_id = :esid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':csid', $classSubjectId);
        $stmt->bindParam(':esid', $sessionId);
        return $stmt->execute();
    }
    public function updateCalculations($classSubjectId, $examSessionId, $studentId, $total, $grade, $remark) {
        $query = "UPDATE " . $this->table . " 
                  SET total_score = :total, grade = :grade, remark = :remark 
                  WHERE class_subject_id = :csid 
                  AND exam_session_id = :esid 
                  AND student_id = :sid";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':total', $total);
        $stmt->bindParam(':grade', $grade);
        $stmt->bindParam(':remark', $remark);
        $stmt->bindParam(':csid', $classSubjectId);
        $stmt->bindParam(':esid', $examSessionId);
        $stmt->bindParam(':sid', $studentId);
        
        return $stmt->execute();
    }

    public function getStudentReport($studentId, $academicYearId, $termId) {
        // Fetch all scores for the student in the given year/term
        $query = "SELECT sc.*, s.name as subject_name, s.code as subject_code, s.category,
                         cs.class_id, c.name as class_name
                  FROM " . $this->table . " sc
                  JOIN class_subjects cs ON sc.class_subject_id = cs.id
                  JOIN subjects s ON cs.subject_id = s.id
                  JOIN classes c ON cs.class_id = c.id
                  JOIN exam_sessions es ON sc.exam_session_id = es.id
                  WHERE sc.student_id = :student_id
                  AND es.academic_year_id = :year_id
                  AND es.term_id = :term_id
                  ORDER BY s.category, s.name";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':year_id', $academicYearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getClassPerformance($classId, $academicYearId) {
        $query = "SELECT s.name as subject_name, AVG(sc.total_score) as average_score
                  FROM " . $this->table . " sc
                  JOIN class_subjects cs ON sc.class_subject_id = cs.id
                  JOIN subjects s ON cs.subject_id = s.id
                  JOIN exam_sessions es ON sc.exam_session_id = es.id
                  WHERE cs.class_id = :class_id AND es.academic_year_id = :year_id
                  GROUP BY s.id, s.name
                  ORDER BY average_score DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':year_id', $academicYearId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
