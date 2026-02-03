<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class StudentClass {
    private $conn;
    private $table = 'student_classes';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function assign($studentId, $classId, $academicYearId) {
        // Check if already assigned for this year
        $checkQuery = "SELECT id FROM " . $this->table . " 
                       WHERE student_id = :student_id 
                       AND academic_year_id = :academic_year_id";
        
        $stmt = $this->conn->prepare($checkQuery);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Update existing assignment
            $query = "UPDATE " . $this->table . " SET class_id = :class_id 
                      WHERE student_id = :student_id AND academic_year_id = :academic_year_id";
        } else {
            // Create new assignment
            $query = "INSERT INTO " . $this->table . " (student_id, class_id, academic_year_id) 
                      VALUES (:student_id, :class_id, :academic_year_id)";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        
        return $stmt->execute();
    }

    public function getStudentsByClass($classId, $academicYearId) {
        $query = "SELECT s.id, s.admission_number, s.first_name, s.last_name, s.email 
                  FROM " . $this->table . " sc
                  JOIN students s ON sc.student_id = s.id
                  WHERE sc.class_id = :class_id 
                  AND sc.academic_year_id = :academic_year_id
                  ORDER BY s.last_name ASC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
