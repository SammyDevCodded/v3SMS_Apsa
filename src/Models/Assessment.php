<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Assessment {
    private $conn;
    private $table = 'assessments';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (class_subject_id, name, max_score, weight, academic_year_id, term_id) 
                  VALUES (:class_subject_id, :name, :max_score, :weight, :academic_year_id, :term_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_subject_id', $data['class_subject_id']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':max_score', $data['max_score']);
        $stmt->bindParam(':weight', $data['weight']);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        return $stmt->execute();
    }

    public function getByClassSubject($classSubjectId) {
        $query = "SELECT * FROM " . $this->table . " WHERE class_subject_id = :class_subject_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':class_subject_id', $classSubjectId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
