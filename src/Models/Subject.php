<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Subject {
    private $conn;
    private $table = 'subjects';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll($search = '', $classId = null) {
        $query = "SELECT s.*, 
                         GROUP_CONCAT(DISTINCT c.name ORDER BY c.level, c.name SEPARATOR ', ') as assigned_classes
                  FROM " . $this->table . " s
                  LEFT JOIN class_subjects cs ON s.id = cs.subject_id
                  LEFT JOIN classes c ON cs.class_id = c.id";
        
        $conditions = [];
        $params = [];
        
        if (!empty($search)) {
            $conditions[] = "(s.name LIKE :search OR s.code LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        if (!empty($classId)) {
            // If filtering by class, we need to ensure the subject is assigned to that class
            // But we also want to see all subjects if just searching.
            // Wait, if filtering by class, we only want subjects assigned to that class.
            $conditions[] = "cs.class_id = :class_id";
            $params[':class_id'] = $classId;
        }
        
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $query .= " GROUP BY s.id ORDER BY s.name ASC";
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (name, code, category, department, status) 
                  VALUES (:name, :code, :category, :department, :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':code', $data['code']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':department', $data['department']);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, code = :code, category = :category, 
                      department = :department, status = :status 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':code', $data['code']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':department', $data['department']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function findById($id) {
        $query = "SELECT s.*, 
                         GROUP_CONCAT(DISTINCT c.name ORDER BY c.level, c.name SEPARATOR ', ') as assigned_classes
                  FROM " . $this->table . " s
                  LEFT JOIN class_subjects cs ON s.id = cs.subject_id
                  LEFT JOIN classes c ON cs.class_id = c.id
                  WHERE s.id = :id
                  GROUP BY s.id
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }

    public function getAssignedClasses($subjectId, $academicYearId) {
        $query = "SELECT c.id, c.name, c.level, 
                         GROUP_CONCAT(CONCAT(sp.first_name, ' ', sp.last_name) SEPARATOR ', ') as teacher_name
                  FROM class_subjects cs
                  JOIN classes c ON cs.class_id = c.id
                  LEFT JOIN subject_teachers st ON cs.id = st.class_subject_id
                  LEFT JOIN staff_profiles sp ON st.teacher_id = sp.id
                  WHERE cs.subject_id = :subject_id 
                  AND cs.academic_year_id = :year_id
                  GROUP BY c.id
                  ORDER BY c.level, c.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':subject_id', $subjectId);
        $stmt->bindParam(':year_id', $academicYearId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAssignedTeachers($subjectId, $academicYearId) {
        $query = "SELECT DISTINCT sp.id, sp.first_name, sp.last_name, sp.email
                  FROM class_subjects cs
                  JOIN subject_teachers st ON cs.id = st.class_subject_id
                  JOIN staff_profiles sp ON st.teacher_id = sp.id
                  WHERE cs.subject_id = :subject_id 
                  AND cs.academic_year_id = :year_id
                  ORDER BY sp.last_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':subject_id', $subjectId);
        $stmt->bindParam(':year_id', $academicYearId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAcademicHistory($subjectId, $academicYearId) {
        // Average score per class for this subject
        $query = "SELECT c.name as class_name, AVG(sc.total_score) as average_score
                  FROM scores sc
                  JOIN class_subjects cs ON sc.class_subject_id = cs.id
                  JOIN classes c ON cs.class_id = c.id
                  JOIN exam_sessions es ON sc.exam_session_id = es.id
                  WHERE cs.subject_id = :subject_id 
                  AND es.academic_year_id = :year_id
                  GROUP BY c.id, c.name
                  ORDER BY c.level, c.name";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':subject_id', $subjectId);
        $stmt->bindParam(':year_id', $academicYearId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
