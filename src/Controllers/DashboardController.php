<?php

namespace App\Controllers;

use App\Core\Auth;

class DashboardController {
    public function index() {
        Auth::requireLogin();
        $user = Auth::user();
        $roleName = $user['role_name'];
        
        // In a real app, we'd fetch stats based on role
        require_once __DIR__ . '/../Views/dashboard.php';
    }
}
