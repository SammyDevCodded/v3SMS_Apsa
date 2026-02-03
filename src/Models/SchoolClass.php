<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class SchoolClass {
    private $conn;
    private $table = 'classes';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = "SELECT c.*, gs.name as grading_scheme_name, 
                         sp.first_name as teacher_first_name, 
                         sp.last_name as teacher_last_name
                  FROM " . $this->table . " c
                  LEFT JOIN grading_schemes gs ON c.grading_scheme_id = gs.id
                  LEFT JOIN staff_profiles sp ON c.class_teacher_id = sp.id
                  ORDER BY c.level ASC, c.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (name, level, grading_scheme_id, class_teacher_id, status, capacity) 
                  VALUES (:name, :level, :grading_scheme_id, :class_teacher_id, :status, :capacity)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':level', $data['level']);
        $stmt->bindParam(':grading_scheme_id', $data['grading_scheme_id']);
        $stmt->bindParam(':class_teacher_id', $data['class_teacher_id']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':capacity', $data['capacity']);
        return $stmt->execute();
    }
    
    public function getGradingScheme($classId) {
        $query = "SELECT gs.* FROM grading_schemes gs
                  JOIN " . $this->table . " c ON c.grading_scheme_id = gs.id
                  WHERE c.id = :class_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findByName($name) {
        $query = "SELECT * FROM " . $this->table . " WHERE name = :name LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, level = :level, grading_scheme_id = :grading_scheme_id,
                      class_teacher_id = :class_teacher_id, status = :status, capacity = :capacity
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':level', $data['level']);
        $stmt->bindParam(':grading_scheme_id', $data['grading_scheme_id']);
        $stmt->bindParam(':class_teacher_id', $data['class_teacher_id']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':capacity', $data['capacity']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getStudentCount($classId, $academicYearId) {
        $query = "SELECT COUNT(*) as count FROM student_classes 
                  WHERE class_id = :class_id AND academic_year_id = :academic_year_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_id', $classId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] ?? 0;
    }
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
