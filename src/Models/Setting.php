<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Setting {
    private $conn;
    private $table = 'settings';

    public function __construct($db = null) {
        if ($db) {
            $this->conn = $db;
        } else {
            $database = new Database();
            $this->conn = $database->connect();
        }
    }

    public function get($key) {
        $query = "SELECT setting_value FROM " . $this->table . " WHERE setting_key = :key LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':key', $key);
        $stmt->execute();
        
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return $row['setting_value'];
        }
        return null;
    }

    public function set($key, $value) {
        // Check if exists
        if ($this->get($key) !== null) {
            $query = "UPDATE " . $this->table . " SET setting_value = :value WHERE setting_key = :key";
        } else {
            $query = "INSERT INTO " . $this->table . " (setting_key, setting_value) VALUES (:key, :value)";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':key', $key);
        $stmt->bindParam(':value', $value);
        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT setting_key, setting_value FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }
}
