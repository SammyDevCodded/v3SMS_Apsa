<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Message {
    private $conn;
    private $table = 'messages';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function send($senderId, $recipientId, $subject, $body) {
        $query = "INSERT INTO " . $this->table . " (sender_id, recipient_id, subject, body) 
                  VALUES (:sender_id, :recipient_id, :subject, :body)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sender_id', $senderId);
        $stmt->bindParam(':recipient_id', $recipientId);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':body', $body);
        return $stmt->execute();
    }

    public function getInbox($userId) {
        $query = "SELECT m.*, u.first_name, u.last_name 
                  FROM " . $this->table . " m
                  JOIN users u ON m.sender_id = u.id
                  WHERE m.recipient_id = :user_id 
                  ORDER BY m.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSent($userId) {
        $query = "SELECT m.*, u.first_name, u.last_name 
                  FROM " . $this->table . " m
                  JOIN users u ON m.recipient_id = u.id
                  WHERE m.sender_id = :user_id 
                  ORDER BY m.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT m.*, s.first_name as sender_first, s.last_name as sender_last,
                         r.first_name as recipient_first, r.last_name as recipient_last
                  FROM " . $this->table . " m
                  JOIN users s ON m.sender_id = s.id
                  JOIN users r ON m.recipient_id = r.id
                  WHERE m.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function markAsRead($id) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function getUnreadCount($userId) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE recipient_id = :user_id AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
}
