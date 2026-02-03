<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User {
    private $conn;
    private $table = 'users';

    public function __construct($db = null) {
        if ($db) {
            $this->conn = $db;
        } else {
            $database = new Database();
            $this->conn = $database->connect();
        }
    }

    public function findByUsername($username) {
        if (empty($username)) return false;
        $query = "SELECT u.*, r.name as role_name FROM " . $this->table . " u JOIN roles r ON u.role_id = r.id WHERE u.username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        if (isset($data['username'])) { $fields[] = 'username = :username'; $params[':username'] = $data['username']; }
        if (isset($data['first_name'])) { $fields[] = 'first_name = :first_name'; $params[':first_name'] = $data['first_name']; }
        if (isset($data['last_name'])) { $fields[] = 'last_name = :last_name'; $params[':last_name'] = $data['last_name']; }
        if (isset($data['email'])) { $fields[] = 'email = :email'; $params[':email'] = $data['email']; }
        if (isset($data['phone'])) { $fields[] = 'phone = :phone'; $params[':phone'] = $data['phone']; }
        if (isset($data['dob'])) { $fields[] = 'dob = :dob'; $params[':dob'] = $data['dob']; }
        if (isset($data['nationality'])) { $fields[] = 'nationality = :nationality'; $params[':nationality'] = $data['nationality']; }
        if (isset($data['address'])) { $fields[] = 'address = :address'; $params[':address'] = $data['address']; }
        if (isset($data['medical_notes'])) { $fields[] = 'medical_notes = :medical_notes'; $params[':medical_notes'] = $data['medical_notes']; }
        if (isset($data['profile_pic'])) { $fields[] = 'profile_pic = :profile_pic'; $params[':profile_pic'] = $data['profile_pic']; }
        if (isset($data['role_id'])) { $fields[] = 'role_id = :role_id'; $params[':role_id'] = $data['role_id']; }
        
        if (empty($fields)) return true;
        
        $query = "UPDATE " . $this->table . " SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }

    public function setStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function updatePassword($id, $hash) {
        $query = "UPDATE " . $this->table . " SET password_hash = :hash, must_change_password = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':hash', $hash);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT u.*, r.name as role_name FROM " . $this->table . " u JOIN roles r ON u.role_id = r.id WHERE u.username IS NOT NULL ORDER BY u.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (role_id, username, password_hash, first_name, last_name, email, phone, admission_number, must_change_password, dob, nationality, address, profile_pic, medical_notes) 
                  VALUES 
                  (:role_id, :username, :password_hash, :first_name, :last_name, :email, :phone, :admission_number, :must_change_password, :dob, :nationality, :address, :profile_pic, :medical_notes)";
        $stmt = $this->conn->prepare($query);
        
        $hash = null;
        if (!empty($data['password'])) {
            $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $admission_number = $data['admission_number'] ?? null;
        $must_change_password = $data['must_change_password'] ?? 1;
        $dob = $data['dob'] ?? null;
        $nationality = $data['nationality'] ?? null;
        $address = $data['address'] ?? null;
        $profile_pic = $data['profile_pic'] ?? null;
        $medical_notes = $data['medical_notes'] ?? null;
        
        $stmt->bindParam(':role_id', $data['role_id']);
        $stmt->bindParam(':username', $data['username']);
        $stmt->bindParam(':password_hash', $hash);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':admission_number', $admission_number);
        $stmt->bindParam(':must_change_password', $must_change_password);
        $stmt->bindParam(':dob', $dob);
        $stmt->bindParam(':nationality', $nationality);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':profile_pic', $profile_pic);
        $stmt->bindParam(':medical_notes', $medical_notes);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }
    public function getByRole($roleName) {
        $query = "SELECT u.*, r.name as role_name FROM " . $this->table . " u 
                  JOIN roles r ON u.role_id = r.id 
                  WHERE r.name = :role_name 
                  ORDER BY u.last_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':role_name', $roleName);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProfile($id) {
        $query = "SELECT u.*, sp.*, r.name as role_name 
                  FROM " . $this->table . " u 
                  LEFT JOIN staff_profiles sp ON u.id = sp.user_id 
                  JOIN roles r ON u.role_id = r.id 
                  WHERE u.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
