<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class FeeStructure {
    private $conn;
    private $table = 'fee_structures';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (academic_year_id, term_id, name, amount, description) 
                  VALUES (:academic_year_id, :term_id, :name, :amount, :description)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':academic_year_id', $data['academic_year_id']);
        $stmt->bindParam(':term_id', $data['term_id']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':amount', $data['amount']);
        $stmt->bindParam(':description', $data['description']);
        return $stmt->execute();
    }

    public function getAll($yearId, $termId) {
        $query = "SELECT * FROM " . $this->table . " WHERE academic_year_id = :year_id AND term_id = :term_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year_id', $yearId);
        $stmt->bindParam(':term_id', $termId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
