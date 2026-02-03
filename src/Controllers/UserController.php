<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\Auth;
use App\Models\AuditLog;

class UserController {
    private $allowedRoles = ['Super Admin', 'Super User', 'School Admin'];

    private function checkPermission() {
        Auth::requireRole($this->allowedRoles);
    }

    private function getManageableRoles() {
        $currentUserRole = $_SESSION['role_name'];
        $allRoles = (new \App\Models\Role())->getAll();
        
        if ($currentUserRole === 'Super Admin') {
            return $allRoles;
        }

        $manageable = [];
        foreach ($allRoles as $role) {
            if ($currentUserRole === 'Super User') {
                if ($role['name'] !== 'Super Admin') {
                    $manageable[] = $role;
                }
            } elseif ($currentUserRole === 'School Admin') {
                if (in_array($role['name'], ['Teacher', 'Student', 'Parent', 'Staff'])) {
                    $manageable[] = $role;
                }
            }
        }
        return $manageable;
    }

    private function canManageUser($userRoleName) {
        $currentUserRole = $_SESSION['role_name'];
        if ($currentUserRole === 'Super Admin') return true;
        if ($currentUserRole === 'Super User' && $userRoleName !== 'Super Admin') return true;
        if ($currentUserRole === 'School Admin' && in_array($userRoleName, ['Teacher', 'Student', 'Parent', 'Staff'])) return true;
        return false;
    }

    public function index() {
        $this->checkPermission();
        $userModel = new User();
        $allUsers = $userModel->getAll();
        
        $users = [];
        foreach ($allUsers as $user) {
            if ($this->canManageUser($user['role_name'])) {
                $users[] = $user;
            }
        }
        
        require_once __DIR__ . '/../Views/users/index.php';
    }

    public function createForm() {
        $this->checkPermission();
        $roles = $this->getManageableRoles();
        require_once __DIR__ . '/../Views/users/create.php';
    }

    public function create() {
        $this->checkPermission();
        
        // Verify role permission
        $roleModel = new \App\Models\Role();
        $targetRole = $roleModel->findById($_POST['role_id']);
        
        if (!$targetRole || !$this->canManageUser($targetRole['name'])) {
            die("Unauthorized to assign this role.");
        }

        $data = [
            'role_id' => $_POST['role_id'],
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'first_name' => $_POST['first_name'],
            'last_name' => $_POST['last_name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone']
        ];

        $userModel = new User();
        if ($userModel->create($data)) {
            $audit = new AuditLog();
            $audit->log($_SESSION['user_id'], 'Create User', "Created user: " . $data['username'] . " (Role: " . $targetRole['name'] . ")", 'USER');
            header('Location: ' . BASE_URL . '/users');
        } else {
            $error = "Failed to create user.";
            $roles = $this->getManageableRoles();
            require_once __DIR__ . '/../Views/users/create.php';
        }
    }

    public function edit($id) {
        $this->checkPermission();
        $userModel = new User();
        $user = $userModel->findById($id);
        
        // Check if can edit this user
        // Need to get role name of user. findById doesn't return role_name by default in my previous implementation?
        // Wait, User::findById in my previous step:
        // "SELECT * FROM users WHERE id = :id"
        // It does NOT join roles. I need to fetch role name or join.
        
        // Let's fix User::findById to join roles or fetch role separately.
        // Or just fetch role by ID.
        $roleModel = new \App\Models\Role();
        $userRole = $roleModel->findById($user['role_id']);
        
        if (!$this->canManageUser($userRole['name'])) {
             die("Unauthorized to edit this user.");
        }

        $roles = $this->getManageableRoles();
        require_once __DIR__ . '/../Views/users/edit.php';
    }

    public function update($id) {
        $this->checkPermission();
        
        // Check if can edit this user (target user)
        $userModel = new User();
        $currentUserData = $userModel->findById($id);
        $roleModel = new \App\Models\Role();
        $currentRole = $roleModel->findById($currentUserData['role_id']);
        
        if (!$this->canManageUser($currentRole['name'])) {
             die("Unauthorized to edit this user.");
        }

        // Check if new role is allowed
        $newRole = $roleModel->findById($_POST['role_id']);
        if (!$this->canManageUser($newRole['name'])) {
             die("Unauthorized to assign this role.");
        }

        $data = [
            'role_id' => $_POST['role_id'],
            'username' => $_POST['username'],
            'first_name' => $_POST['first_name'],
            'last_name' => $_POST['last_name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone']
        ];

        if ($userModel->update($id, $data)) {
            $audit = new AuditLog();
            $audit->log($_SESSION['user_id'], 'Update User', "Updated user: " . $data['username'], 'USER');
            header('Location: ' . BASE_URL . '/users');
        } else {
            $error = "Failed to update user.";
            $user = $userModel->findById($id);
            $roles = $this->getManageableRoles();
            require_once __DIR__ . '/../Views/users/edit.php';
        }
    }

    public function delete($id) {
        $this->checkPermission();
        $userModel = new User();
        $user = $userModel->findById($id);
        $roleModel = new \App\Models\Role();
        $role = $roleModel->findById($user['role_id']);
        
        if ($this->canManageUser($role['name'])) {
            $userModel->delete($id);
            $audit = new AuditLog();
            $audit->log($_SESSION['user_id'], 'Delete User', "Deleted user ID: $id", 'USER');
        }
        header('Location: ' . BASE_URL . '/users');
    }

    public function suspend($id) {
        $this->checkPermission();
        $userModel = new User();
        $user = $userModel->findById($id);
        $roleModel = new \App\Models\Role();
        $role = $roleModel->findById($user['role_id']);
        
        if ($this->canManageUser($role['name'])) {
            $userModel->setStatus($id, 'suspended');
            $audit = new AuditLog();
            $audit->log($_SESSION['user_id'], 'Suspend User', "Suspended user ID: $id", 'USER');
        }
        header('Location: ' . BASE_URL . '/users');
    }

    public function activate($id) {
        $this->checkPermission();
        $userModel = new User();
        $user = $userModel->findById($id);
        $roleModel = new \App\Models\Role();
        $role = $roleModel->findById($user['role_id']);
        
        if ($this->canManageUser($role['name'])) {
            $userModel->setStatus($id, 'active');
            $audit = new AuditLog();
            $audit->log($_SESSION['user_id'], 'Activate User', "Activated user ID: $id", 'USER');
        }
        header('Location: ' . BASE_URL . '/users');
    }
}
