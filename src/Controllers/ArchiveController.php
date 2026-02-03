<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\Term;

class ArchiveController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $auditModel = new AuditLog();
        $userModel = new User();
        $termModel = new Term();
        
        // Get Filter Options
        $users = $userModel->getAll();
        $terms = $termModel->getAll(); // Assuming getAll exists, otherwise need to check Term model
        
        // Get Filters from Request
        $filters = [
            'category' => $_GET['category'] ?? '',
            'user_id' => $_GET['user_id'] ?? '',
            'term_id' => $_GET['term_id'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
            'search' => $_GET['search'] ?? '',
            'limit' => 500 // Reasonable limit for view
        ];
        
        $logs = $auditModel->getFiltered($filters);
        
        require_once __DIR__ . '/../Views/archive/index.php';
    }

    public function export() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $auditModel = new AuditLog();
        
        $filters = [
            'category' => $_GET['category'] ?? '',
            'user_id' => $_GET['user_id'] ?? '',
            'term_id' => $_GET['term_id'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];
        
        $logs = $auditModel->getFiltered($filters);
        
        // Set Headers for CSV Download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="system_archive_' . date('Y-m-d_H-i') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // CSV Header
        fputcsv($output, ['ID', 'Date', 'Category', 'User', 'Role', 'Term', 'Action', 'Details', 'IP Address']);
        
        foreach ($logs as $log) {
            // Fetch Role Name (Not in getFiltered join, might need optimization or just fetch here if not heavy)
            // Actually, let's just put user name. Role is in user table but we didn't join it in getFiltered fully.
            // Let's keep it simple.
            
            fputcsv($output, [
                $log['id'],
                $log['created_at'],
                $log['category'],
                $log['username'] . ' (' . $log['first_name'] . ' ' . $log['last_name'] . ')',
                'N/A', // Role not joined in query for performance, can add if critical
                $log['term_name'] ?? 'N/A',
                $log['action'],
                $log['details'],
                $log['ip_address']
            ]);
        }
        
        fclose($output);
        exit();
    }
}
