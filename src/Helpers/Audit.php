<?php

namespace App\Helpers;

use App\Config\Database;

class Audit {
    public static function log($user_id, $action, $details = '') {
        $database = new Database();
        $conn = $database->connect();
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        
        $query = "INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (:uid, :action, :details, :ip)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':uid', $user_id);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':details', $details);
        $stmt->bindParam(':ip', $ip);
        $stmt->execute();
    }
}
