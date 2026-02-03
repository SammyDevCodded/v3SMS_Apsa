<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class ExamSession {
    private $conn;
    private $table = 'exam_sessions';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (academic_year_id, term_id, name, start_date, end_date, status) 
                  VALUES (:academic_year_id, :term_id, :name, :start_date, :end_date, :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':start_date', $data['start_date']);
        $stmt->bindParam(':end_date', $data['end_date']);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }
    
    public function getAll() {
        $query = "SELECT es.*, ay.name as year_name, t.name as term_name 
                  FROM " . $this->table . " es
                  JOIN academic_years ay ON es.academic_year_id = ay.id
                  JOIN terms t ON es.term_id = t.id
                  ORDER BY es.start_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActive() {
        $query = "SELECT * FROM " . $this->table . " WHERE status = 'active' ORDER BY start_date DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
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
}
