<?php

namespace App\Controllers;

use App\Models\AuditLog;
use App\Core\Auth;

class AuditController {
    public function index() {
        Auth::requireRole(['Super Admin']);
        
        $model = new AuditLog();
        $logs = $model->getAll();
        
        require_once __DIR__ . '/../Views/admin/audit.php';
    }
}
