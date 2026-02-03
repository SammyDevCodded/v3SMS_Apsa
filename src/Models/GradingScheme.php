<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class GradingScheme {
    private $conn;
    private $table = 'grading_schemes';
    private $rulesTable = 'grading_rules';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (name, type, description) VALUES (:name, :type, :description)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':description', $data['description']);
        return $stmt->execute();
    }

    public function addRule($data) {
        $query = "INSERT INTO " . $this->rulesTable . " 
                  (scheme_id, grade_label, min_score, max_score, remark, gpa_point) 
                  VALUES (:scheme_id, :grade_label, :min_score, :max_score, :remark, :gpa_point)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':scheme_id', $data['scheme_id']);
        $stmt->bindParam(':grade_label', $data['grade_label']);
        $stmt->bindParam(':min_score', $data['min_score']);
        $stmt->bindParam(':max_score', $data['max_score']);
        $stmt->bindParam(':remark', $data['remark']);
        $stmt->bindParam(':gpa_point', $data['gpa_point']);
        return $stmt->execute();
    }

    public function getRules($schemeId) {
        $query = "SELECT * FROM " . $this->rulesTable . " WHERE scheme_id = :scheme_id ORDER BY min_score DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':scheme_id', $schemeId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function calculateGrade($score, $rules) {
        foreach ($rules as $rule) {
            if ($score >= $rule['min_score'] && $score <= $rule['max_score']) {
                return $rule;
            }
        }
        return null; // No matching rule
    }
}
