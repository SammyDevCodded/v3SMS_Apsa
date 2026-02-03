<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Attendance {
    private $conn;
    private $table = 'attendance_summary';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function save($data) {
        // Check if exists
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE student_id = :student_id 
                  AND academic_year_id = :academic_year_id 
                  AND term_id = :term_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $data['student_id']);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Update
            $query = "UPDATE " . $this->table . " 
                      SET days_present = :days_present, days_opened = :days_opened 
                      WHERE student_id = :student_id 
                      AND academic_year_id = :academic_year_id 
                      AND term_id = :term_id";
        } else {
            // Insert
            $query = "INSERT INTO " . $this->table . " 
                      (student_id, academic_year_id, term_id, days_present, days_opened) 
                      VALUES (:student_id, :academic_year_id, :term_id, :days_present, :days_opened)";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $data['student_id']);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->bindParam(':days_present', $data['days_present']);
        $stmt->bindParam(':days_opened', $data['days_opened']);

        return $stmt->execute();
    }

    public function get($studentId, $yearId, $termId) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE student_id = :student_id 
                  AND academic_year_id = :academic_year_id 
                  AND term_id = :term_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':academic_year_id', $yearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
