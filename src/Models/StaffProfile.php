<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class StaffProfile {
    private $conn;
    private $table = 'staff_profiles';

    public function __construct($db = null) {
        if ($db) {
            $this->conn = $db;
        } else {
            $database = new Database();
            $this->conn = $database->connect();
        }
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, first_name, last_name, email, phone, address, profile_pic, dob, nationality, medical_notes, staff_type, department, position, qualification, employment_date, shift, salary) 
                  VALUES (:user_id, :first_name, :last_name, :email, :phone, :address, :profile_pic, :dob, :nationality, :medical_notes, :staff_type, :department, :position, :qualification, :employment_date, :shift, :salary)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':profile_pic', $data['profile_pic']);
        $stmt->bindParam(':dob', $data['dob']);
        $stmt->bindParam(':nationality', $data['nationality']);
        $stmt->bindParam(':medical_notes', $data['medical_notes']);
        $stmt->bindParam(':staff_type', $data['staff_type']);
        $stmt->bindParam(':department', $data['department']);
        $stmt->bindParam(':position', $data['position']);
        $stmt->bindParam(':qualification', $data['qualification']);
        $stmt->bindParam(':employment_date', $data['employment_date']);
        $stmt->bindParam(':shift', $data['shift']);
        $stmt->bindParam(':salary', $data['salary']);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET first_name = :first_name,
                      last_name = :last_name,
                      email = :email,
                      phone = :phone,
                      address = :address,
                      profile_pic = :profile_pic,
                      dob = :dob,
                      nationality = :nationality,
                      medical_notes = :medical_notes,
                      staff_type = :staff_type, 
                      department = :department, 
                      position = :position, 
                      qualification = :qualification, 
                      employment_date = :employment_date, 
                      shift = :shift,
                      salary = :salary
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':profile_pic', $data['profile_pic']);
        $stmt->bindParam(':dob', $data['dob']);
        $stmt->bindParam(':nationality', $data['nationality']);
        $stmt->bindParam(':medical_notes', $data['medical_notes']);
        $stmt->bindParam(':staff_type', $data['staff_type']);
        $stmt->bindParam(':department', $data['department']);
        $stmt->bindParam(':position', $data['position']);
        $stmt->bindParam(':qualification', $data['qualification']);
        $stmt->bindParam(':employment_date', $data['employment_date']);
        $stmt->bindParam(':shift', $data['shift']);
        $stmt->bindParam(':salary', $data['salary']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    public function updateByUserId($userId, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET first_name = :first_name,
                      last_name = :last_name,
                      email = :email,
                      phone = :phone,
                      address = :address,
                      profile_pic = :profile_pic,
                      dob = :dob,
                      nationality = :nationality,
                      medical_notes = :medical_notes,
                      staff_type = :staff_type, 
                      department = :department, 
                      position = :position, 
                      qualification = :qualification, 
                      employment_date = :employment_date, 
                      shift = :shift,
                      salary = :salary
                  WHERE user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':profile_pic', $data['profile_pic']);
        $stmt->bindParam(':dob', $data['dob']);
        $stmt->bindParam(':nationality', $data['nationality']);
        $stmt->bindParam(':medical_notes', $data['medical_notes']);
        $stmt->bindParam(':staff_type', $data['staff_type']);
        $stmt->bindParam(':department', $data['department']);
        $stmt->bindParam(':position', $data['position']);
        $stmt->bindParam(':qualification', $data['qualification']);
        $stmt->bindParam(':employment_date', $data['employment_date']);
        $stmt->bindParam(':shift', $data['shift']);
        $stmt->bindParam(':salary', $data['salary']);
        $stmt->bindParam(':user_id', $userId);
        
        return $stmt->execute();
    }

    public function findByUserId($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProfile($id) {
        $query = "SELECT sp.*, u.username, u.role_id, r.name as role_name 
                  FROM " . $this->table . " sp 
                  LEFT JOIN users u ON sp.user_id = u.id 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  WHERE sp.id = :id";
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

    public function getTeachingStaff() {
        $query = "SELECT id, user_id, first_name, last_name 
                  FROM " . $this->table . " 
                  WHERE staff_type = 'teaching' 
                  ORDER BY first_name ASC, last_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
