<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Setting;
use App\Helpers\Flash;

class SettingsController {
    
    public function index() {
        Auth::requireRole(['Super Admin']);
        
        $model = new Setting();
        $settings = $model->getAll();
        
        require_once __DIR__ . '/../Views/settings/index.php';
    }

    public function update() {
        Auth::requireRole(['Super Admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new Setting();
            $data = $_POST;
            
            foreach ($data as $key => $value) {
                // Basic validation or sanitization if needed
                $model->set($key, $value);
            }
            
            Flash::set("Settings updated successfully", "success");
            header('Location: ' . BASE_URL . '/settings');
            exit;
        }
    }
}
