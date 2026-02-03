<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Student {
    private $conn;
    private $table = 'students';

    public function __construct($db = null) {
        if ($db) {
            $this->conn = $db;
        } else {
            $database = new Database();
            $this->conn = $database->connect();
        }
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (user_id, first_name, last_name, email, phone, admission_number, admission_date, dob, nationality, address, profile_pic, medical_notes) 
                  VALUES (:user_id, :first_name, :last_name, :email, :phone, :admission_number, :admission_date, :dob, :nationality, :address, :profile_pic, :medical_notes)";
        $stmt = $this->conn->prepare($query);
        
        $userId = !empty($data['user_id']) ? $data['user_id'] : null;
        
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':admission_number', $data['admission_number']);
        $stmt->bindParam(':admission_date', $data['admission_date']);
        $stmt->bindParam(':dob', $data['dob']);
        $stmt->bindParam(':nationality', $data['nationality']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':profile_pic', $data['profile_pic']);
        $stmt->bindParam(':medical_notes', $data['medical_notes']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getByUserId($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT s.*, u.username, c.name as class_name 
                  FROM " . $this->table . " s
                  LEFT JOIN users u ON s.user_id = u.id
                  LEFT JOIN student_classes sc ON s.id = sc.student_id
                  LEFT JOIN classes c ON sc.class_id = c.id
                  WHERE s.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone,
                      dob = :dob, admission_date = :admission_date, nationality = :nationality, address = :address, 
                      medical_notes = :medical_notes, profile_pic = :profile_pic
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':dob', $data['dob']);
        $stmt->bindParam(':admission_date', $data['admission_date']);
        $stmt->bindParam(':nationality', $data['nationality']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':medical_notes', $data['medical_notes']);
        $stmt->bindParam(':profile_pic', $data['profile_pic']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT s.id, s.admission_number, s.first_name, s.last_name 
                  FROM " . $this->table . " s
                  ORDER BY s.first_name, s.last_name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPaginated($limit, $offset, $search = '') {
        $query = "SELECT s.*, u.username, c.name as class_name 
                  FROM " . $this->table . " s
                  LEFT JOIN users u ON s.user_id = u.id
                  LEFT JOIN student_classes sc ON s.id = sc.student_id
                  LEFT JOIN classes c ON sc.class_id = c.id
                  WHERE (s.first_name LIKE :search OR s.last_name LIKE :search OR s.admission_number LIKE :search)
                  ORDER BY s.first_name, s.last_name
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%$search%";
        $stmt->bindParam(':search', $searchTerm);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countTotal($search = '') {
        $query = "SELECT COUNT(*) as total 
                  FROM " . $this->table . " s
                  WHERE (s.first_name LIKE :search OR s.last_name LIKE :search OR s.admission_number LIKE :search)";
        
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%$search%";
        $stmt->bindParam(':search', $searchTerm);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
