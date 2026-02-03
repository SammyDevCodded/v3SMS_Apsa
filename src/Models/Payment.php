<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Payment {
    private $conn;
    private $table = 'payments';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function record($data) {
        $query = "INSERT INTO " . $this->table . " (student_id, amount, payment_date, payment_method, receipt_number, recorded_by, academic_year_id, term_id) 
                  VALUES (:student_id, :amount, :payment_date, :payment_method, :receipt_number, :recorded_by, :academic_year_id, :term_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $data['student_id']);
        $stmt->bindParam(':amount', $data['amount']);
        $stmt->bindParam(':payment_date', $data['payment_date']);
        $stmt->bindParam(':payment_method', $data['payment_method']);
        $stmt->bindParam(':receipt_number', $data['receipt_number']);
        $stmt->bindParam(':recorded_by', $data['recorded_by']);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getById($id) {
        $query = "SELECT p.*, u.first_name, u.last_name, u.username 
                  FROM " . $this->table . " p
                  JOIN users u ON p.student_id = u.id
                  WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
