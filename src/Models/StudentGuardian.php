<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class StudentGuardian {
    private $conn;
    private $table = 'student_guardians';

    public function __construct($db = null) {
        if ($db) {
            $this->conn = $db;
        } else {
            $database = new Database();
            $this->conn = $database->connect();
        }
    }

    public function getByStudentId($studentId) {
        $query = "SELECT * FROM " . $this->table . " WHERE student_id = :student_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (student_id, first_name, last_name, relationship, phone, email, address) 
                  VALUES (:student_id, :first_name, :last_name, :relationship, :phone, :email, :address)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $data['student_id']);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':relationship', $data['relationship']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':address', $data['address']);
        
        return $stmt->execute();
    }

    public function deleteByStudentId($studentId) {
        $query = "DELETE FROM " . $this->table . " WHERE student_id = :student_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        return $stmt->execute();
    }
}
