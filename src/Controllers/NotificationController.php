<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Notification;

class NotificationController {
    
    public function getLatest() {
        Auth::requireLogin();
        
        $model = new Notification();
        $notifications = $model->getUnread($_SESSION['user_id']);
        
        header('Content-Type: application/json');
        echo json_encode($notifications);
    }

    public function markRead() {
        Auth::requireLogin();
        
        $id = $_POST['id'];
        $model = new Notification();
        
        if ($model->markAsRead($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
    
    public function markAllRead() {
        Auth::requireLogin();
        
        $model = new Notification();
        if ($model->markAllAsRead($_SESSION['user_id'])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
