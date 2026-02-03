<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class AuditLog {
    private $conn;
    private $table = 'audit_logs';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function log($userId, $action, $details = '', $category = 'SYSTEM', $termId = null, $academicYearId = null) {
        $query = "INSERT INTO " . $this->table . " (user_id, category, term_id, academic_year_id, action, details, ip_address) 
                  VALUES (:user_id, :category, :term_id, :academic_year_id, :action, :details, :ip_address)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':term_id', $termId);
        $stmt->bindParam(':academic_year_id', $academicYearId);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':details', $details);
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        $stmt->bindParam(':ip_address', $ip);
        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT l.*, u.username, u.first_name, u.last_name, t.name as term_name 
                  FROM " . $this->table . " l
                  LEFT JOIN users u ON l.user_id = u.id
                  LEFT JOIN terms t ON l.term_id = t.id
                  ORDER BY l.created_at DESC LIMIT 100";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFiltered($filters = []) {
        $query = "SELECT l.*, u.username, u.first_name, u.last_name, t.name as term_name 
                  FROM " . $this->table . " l
                  LEFT JOIN users u ON l.user_id = u.id
                  LEFT JOIN terms t ON l.term_id = t.id
                  WHERE 1=1";
        
        $params = [];

        if (!empty($filters['category'])) {
            $query .= " AND l.category = :category";
            $params[':category'] = $filters['category'];
        }

        if (!empty($filters['user_id'])) {
            $query .= " AND l.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }

        if (!empty($filters['term_id'])) {
            $query .= " AND l.term_id = :term_id";
            $params[':term_id'] = $filters['term_id'];
        }

        if (!empty($filters['date_from'])) {
            $query .= " AND DATE(l.created_at) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $query .= " AND DATE(l.created_at) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        if (!empty($filters['search'])) {
            $query .= " AND (l.action LIKE :search OR l.details LIKE :search OR u.username LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $query .= " ORDER BY l.created_at DESC";
        
        if (isset($filters['limit'])) {
            $query .= " LIMIT " . (int)$filters['limit'];
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
