<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class ReportCard {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getStudentReport($student_id, $academic_year_id, $term_id) {
        // 1. Get Student Class
        $query = "SELECT c.name as class_name, c.level 
                  FROM student_classes sc
                  JOIN classes c ON sc.class_id = c.id
                  WHERE sc.student_id = :sid AND sc.academic_year_id = :aid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sid', $student_id);
        $stmt->bindParam(':aid', $academic_year_id);
        $stmt->execute();
        $classInfo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$classInfo) return null;

        // 2. Get Subjects and Scores
        // This is complex. We need to sum up scores for each subject.
        // For simplicity, let's assume one assessment per subject or just list assessments.
        // Ideally, we sum (score / max * weight) for each assessment to get total subject score.
        
        $query = "SELECT 
                    s.name as subject_name, 
                    s.code as subject_code,
                    a.name as assessment_name,
                    sc.score_obtained,
                    a.max_score,
                    a.weight
                  FROM class_subjects cs
                  JOIN subjects s ON cs.subject_id = s.id
                  JOIN assessments a ON cs.id = a.class_subject_id
                  LEFT JOIN scores sc ON a.id = sc.assessment_id AND sc.student_id = :sid
                  WHERE cs.academic_year_id = :aid AND cs.term_id = :tid AND cs.class_id = (
                      SELECT class_id FROM student_classes WHERE student_id = :sid AND academic_year_id = :aid
                  )";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sid', $student_id);
        $stmt->bindParam(':aid', $academic_year_id);
        $stmt->bindParam(':tid', $term_id);
        $stmt->execute();
        $rawScores = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Process scores to group by subject
        $report = [];
        foreach ($rawScores as $row) {
            $subject = $row['subject_name'];
            if (!isset($report[$subject])) {
                $report[$subject] = [
                    'code' => $row['subject_code'],
                    'total_score' => 0,
                    'assessments' => []
                ];
            }
            
            $score = $row['score_obtained'] ?? 0;
            $max = $row['max_score'];
            $weight = $row['weight'];
            
            // Calculate weighted score: (score / max) * weight
            $weightedScore = ($max > 0) ? ($score / $max) * $weight : 0;
            
            $report[$subject]['total_score'] += $weightedScore;
            $report[$subject]['assessments'][] = [
                'name' => $row['assessment_name'],
                'score' => $score,
                'max' => $max,
                'weight' => $weight
            ];
        }

        return [
            'class' => $classInfo,
            'subjects' => $report
        ];
    }
}
