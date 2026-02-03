<?php

namespace App\Core;

class AuthMiddleware {
    public function handle($role = null) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        // Check for specific role if required
        if ($role && $_SESSION['role_name'] !== $role && $_SESSION['role_name'] !== 'Super Admin') {
            // Super Admin can access everything, otherwise check specific role
            // You might want a more robust permission system later
            header('HTTP/1.0 403 Forbidden');
            echo "403 Forbidden - You do not have permission to access this page.";
            exit;
        }
    }
}
