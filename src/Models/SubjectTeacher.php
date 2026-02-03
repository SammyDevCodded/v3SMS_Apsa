<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class SubjectTeacher {
    private $conn;
    private $table = 'subject_teachers';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function assign($classSubjectId, $teacherId, $isPrimary = 0, $academicYearId = null, $termId = null) {
        // Check if already assigned
        $check = "SELECT id FROM " . $this->table . " WHERE class_subject_id = :csid AND teacher_id = :tid";
        $stmt = $this->conn->prepare($check);
        $stmt->bindParam(':csid', $classSubjectId);
        $stmt->bindParam(':tid', $teacherId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) return false;

        $query = "INSERT INTO " . $this->table . " (class_subject_id, teacher_id, is_primary, academic_year_id, term_id) 
                  VALUES (:class_subject_id, :teacher_id, :is_primary, :academic_year_id, :term_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_subject_id', $classSubjectId);
        $stmt->bindParam(':teacher_id', $teacherId);
        $stmt->bindParam(':is_primary', $isPrimary);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->bindParam(':term_id', $termId);
        return $stmt->execute();
    }

    public function remove($classSubjectId, $teacherId) {
        $query = "DELETE FROM " . $this->table . " WHERE class_subject_id = :csid AND teacher_id = :tid";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':csid', $classSubjectId);
        $stmt->bindParam(':tid', $teacherId);
        return $stmt->execute();
    }

    public function getTeachersByClassSubject($classSubjectId) {
        $query = "SELECT st.*, sp.first_name, sp.last_name 
                  FROM " . $this->table . " st
                  JOIN staff_profiles sp ON st.teacher_id = sp.id
                  WHERE st.class_subject_id = :csid
                  ORDER BY st.is_primary DESC, sp.last_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':csid', $classSubjectId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
