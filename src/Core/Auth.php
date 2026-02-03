<?php

namespace App\Core;

class Auth {
    public static function login($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $user['id'];
        // Check if role_id exists, otherwise map from role name or fetch it
        $_SESSION['role_id'] = $user['role_id'] ?? 0; 
        $_SESSION['role_name'] = $user['role'] ?? $user['role_name'] ?? 'Guest'; // 'role' column in users table
        $_SESSION['username'] = $user['username'];
        $_SESSION['first_name'] = $user['first_name'] ?? 'User';
    }

    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        $_SESSION = [];
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        if (self::isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'role_id' => $_SESSION['role_id'],
                'username' => $_SESSION['username'],
                'role_name' => $_SESSION['role_name'] ?? 'Guest',
                'first_name' => $_SESSION['first_name'] ?? 'User'
            ];
        }
        return null;
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            $loginUrl = defined('BASE_URL') ? BASE_URL . '/login' : '/login';
            header('Location: ' . $loginUrl);
            exit();
        }
    }

    public static function requireRole($allowedRoles) {
        self::requireLogin();
        
        $hasPermission = false;
        foreach ($allowedRoles as $role) {
            if (is_int($role) && $_SESSION['role_id'] == $role) {
                $hasPermission = true;
                break;
            }
            if (is_string($role) && isset($_SESSION['role_name']) && $_SESSION['role_name'] === $role) {
                $hasPermission = true;
                break;
            }
        }

        if (!$hasPermission) {
            header('HTTP/1.0 403 Forbidden');
            echo "Access Denied";
            exit();
        }
    }
}
