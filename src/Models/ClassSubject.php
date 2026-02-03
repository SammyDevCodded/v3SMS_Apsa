<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class ClassSubject {
    private $conn;
    private $table = 'class_subjects';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function assign($data) {
        // Check if already assigned
        $checkQuery = "SELECT id FROM " . $this->table . " 
                       WHERE academic_year_id = :academic_year_id 
                       AND term_id = :term_id 
                       AND class_id = :class_id 
                       AND subject_id = :subject_id";
        
        $stmt = $this->conn->prepare($checkQuery);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->bindParam(':class_id', $data['class_id']);
        $stmt->bindParam(':subject_id', $data['subject_id']);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return false; // Already assigned
        }

        $query = "INSERT INTO " . $this->table . " 
                  (academic_year_id, term_id, class_id, subject_id) 
                  VALUES (:academic_year_id, :term_id, :class_id, :subject_id)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->bindParam(':class_id', $data['class_id']);
        $stmt->bindParam(':subject_id', $data['subject_id']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getByClass($classId, $academicYearId, $termId) {
        $query = "SELECT cs.*, s.name as subject_name, s.code as subject_code, s.category, s.department,
                         GROUP_CONCAT(CONCAT(sp.first_name, ' ', sp.last_name) SEPARATOR ', ') as teachers
                  FROM " . $this->table . " cs
                  JOIN subjects s ON cs.subject_id = s.id
                  LEFT JOIN subject_teachers st ON cs.id = st.class_subject_id
                  LEFT JOIN staff_profiles sp ON st.teacher_id = sp.id
                  WHERE cs.class_id = :class_id 
                  AND cs.academic_year_id = :academic_year_id 
                  AND cs.term_id = :term_id
                  GROUP BY cs.id
                  ORDER BY s.name ASC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getByTeacher($teacherId, $academicYearId, $termId) {
        $query = "SELECT cs.*, s.name as subject_name, s.code as subject_code, s.category, s.department,
                         c.name as class_name, c.level
                  FROM " . $this->table . " cs
                  JOIN subjects s ON cs.subject_id = s.id
                  JOIN classes c ON cs.class_id = c.id
                  JOIN subject_teachers st ON cs.id = st.class_subject_id
                  WHERE st.teacher_id = :teacher_id 
                  AND cs.academic_year_id = :academic_year_id 
                  AND cs.term_id = :term_id
                  ORDER BY c.level, c.name, s.name";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':teacher_id', $teacherId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll($academicYearId, $termId) {
        $query = "SELECT cs.*, s.name as subject_name, s.code as subject_code, s.category, s.department,
                         c.name as class_name, c.level,
                         GROUP_CONCAT(CONCAT(sp.first_name, ' ', sp.last_name) SEPARATOR ', ') as teachers
                  FROM " . $this->table . " cs
                  JOIN subjects s ON cs.subject_id = s.id
                  JOIN classes c ON cs.class_id = c.id
                  LEFT JOIN subject_teachers st ON cs.id = st.class_subject_id
                  LEFT JOIN staff_profiles sp ON st.teacher_id = sp.id
                  WHERE cs.academic_year_id = :academic_year_id 
                  AND cs.term_id = :term_id
                  GROUP BY cs.id
                  ORDER BY c.level, c.name, s.name";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function removeByClassAndSubject($classId, $subjectId, $academicYearId, $termId) {
        // First get the ID
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE class_id = :class_id 
                  AND subject_id = :subject_id 
                  AND academic_year_id = :academic_year_id 
                  AND term_id = :term_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':subject_id', $subjectId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $id = $row['id'];
            
            // Delete from subject_teachers first
            $delSt = "DELETE FROM subject_teachers WHERE class_subject_id = :id";
            $stmtSt = $this->conn->prepare($delSt);
            $stmtSt->bindParam(':id', $id);
            $stmtSt->execute();
            
            // Delete from class_subjects
            $delCs = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmtCs = $this->conn->prepare($delCs);
            $stmtCs->bindParam(':id', $id);
            return $stmtCs->execute();
        }
        
        return false;
    }
}
