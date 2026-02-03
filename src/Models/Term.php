<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Term {
    private $conn;
    private $table = 'terms';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = "SELECT t.*, ay.name as academic_year_name FROM " . $this->table . " t 
                  JOIN academic_years ay ON t.academic_year_id = ay.id 
                  ORDER BY t.start_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (academic_year_id, name, start_date, end_date) VALUES (:academic_year_id, :name, :start_date, :end_date)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':start_date', $data['start_date']);
        $stmt->bindParam(':end_date', $data['end_date']);
        return $stmt->execute();
    }

    public function setActive($id) {
        try {
            $this->conn->beginTransaction();

            // Deactivate all
            $query = "UPDATE " . $this->table . " SET is_active = 0";
            $this->conn->exec($query);

            // Activate specific
            $query = "UPDATE " . $this->table . " SET is_active = 1 WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (\Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
    
    public function getActive() {
        $query = "SELECT * FROM " . $this->table . " WHERE is_active = 1 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
