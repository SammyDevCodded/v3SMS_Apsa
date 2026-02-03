<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class AcademicYear {
    private $conn;
    private $table = 'academic_years';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY start_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (name, start_date, end_date) VALUES (:name, :start_date, :end_date)";
        $stmt = $this->conn->prepare($query);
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

    public function archive($id) {
        // For now, we'll just mark it as inactive. 
        // In a real system, we might move it to an archive table or set an 'archived' flag.
        // Since we don't have an 'archived' column, we will just ensure it is not active.
        // This effectively "archives" it from being the current active year.
        
        // To be more robust without schema changes right now:
        // We check if it is the active one. If so, we deactivate it (set all to 0).
        
        $query = "UPDATE " . $this->table . " SET is_active = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
