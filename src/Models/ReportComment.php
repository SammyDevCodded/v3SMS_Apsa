<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class ReportComment {
    private $conn;
    private $table = 'report_comments';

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
                      SET teacher_comment = :teacher_comment, headmaster_comment = :headmaster_comment 
                      WHERE student_id = :student_id 
                      AND academic_year_id = :academic_year_id 
                      AND term_id = :term_id";
        } else {
            // Insert
            $query = "INSERT INTO " . $this->table . " 
                      (student_id, academic_year_id, term_id, teacher_comment, headmaster_comment) 
                      VALUES (:student_id, :academic_year_id, :term_id, :teacher_comment, :headmaster_comment)";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $data['student_id']);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->bindParam(':teacher_comment', $data['teacher_comment']);
        $stmt->bindParam(':headmaster_comment', $data['headmaster_comment']);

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
