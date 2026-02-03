<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class PasswordReset {
    private $conn;
    private $table = 'password_resets';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
        
        // Ensure table exists (quick fix for demo, ideally migration)
        $this->createTableIfNotExists();
    }
    
    private function createTableIfNotExists() {
        $sql = "CREATE TABLE IF NOT EXISTS password_resets (
            email VARCHAR(100) NOT NULL,
            token VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $this->conn->exec($sql);
    }

    public function createToken($email) {
        // Delete old tokens
        $this->deleteToken($email);
        
        $token = bin2hex(random_bytes(32));
        $query = "INSERT INTO " . $this->table . " (email, token) VALUES (:email, :token)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':token', $token);
        
        if ($stmt->execute()) {
            return $token;
        }
        return false;
    }

    public function verifyToken($token) {
        $query = "SELECT email FROM " . $this->table . " WHERE token = :token AND created_at > (NOW() - INTERVAL 1 HOUR)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function deleteToken($email) {
        $query = "DELETE FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        return $stmt->execute();
    }
}
