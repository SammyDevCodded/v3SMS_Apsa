<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Message;
use App\Models\User;
use App\Helpers\Flash;

class MessageController {
    
    public function index() {
        Auth::requireLogin();
        
        $model = new Message();
        $messages = $model->getInbox($_SESSION['user_id']);
        
        require_once __DIR__ . '/../Views/messages/index.php';
    }

    public function sent() {
        Auth::requireLogin();
        
        $model = new Message();
        $messages = $model->getSent($_SESSION['user_id']);
        
        require_once __DIR__ . '/../Views/messages/sent.php';
    }

    public function compose() {
        Auth::requireLogin();
        
        $userModel = new User();
        // Get all users except self for recipient list
        // Ideally we should filter by role or have groups
        $users = $userModel->getAll(); // Need to ensure getAll exists or use getByRole
        // Let's get teachers and admins for now
        $teachers = $userModel->getByRole('Teacher');
        $admins = $userModel->getByRole('School Admin');
        
        require_once __DIR__ . '/../Views/messages/compose.php';
    }

    public function store() {
        Auth::requireLogin();
        
        $recipientId = $_POST['recipient_id'];
        $subject = $_POST['subject'];
        $body = $_POST['body'];
        
        $model = new Message();
        $userModel = new User();
        
        if ($recipientId === 'all_teachers') {
            $teachers = $userModel->getByRole('Teacher');
            foreach ($teachers as $teacher) {
                $model->send($_SESSION['user_id'], $teacher['id'], $subject, $body);
            }
            Flash::set("Message sent to all teachers", "success");
        } else {
            if ($model->send($_SESSION['user_id'], $recipientId, $subject, $body)) {
                Flash::set("Message sent successfully", "success");
            } else {
                Flash::set("Error sending message", "danger");
            }
        }
        
        header('Location: ' . BASE_URL . '/messages');
    }

    public function read($id) {
        Auth::requireLogin();
        
        $model = new Message();
        $message = $model->findById($id);
        
        if (!$message) {
            Flash::set("Message not found", "danger");
            header('Location: ' . BASE_URL . '/messages');
            exit;
        }
        
        // Check permission
        if ($message['recipient_id'] != $_SESSION['user_id'] && $message['sender_id'] != $_SESSION['user_id']) {
            Flash::set("Unauthorized access", "danger");
            header('Location: ' . BASE_URL . '/messages');
            exit;
        }
        
        // Mark as read if recipient
        if ($message['recipient_id'] == $_SESSION['user_id'] && !$message['is_read']) {
            $model->markAsRead($id);
        }
        
        require_once __DIR__ . '/../Views/messages/read.php';
    }
}
