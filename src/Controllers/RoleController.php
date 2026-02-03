<?php

namespace App\Controllers;

use App\Models\Role;
use App\Core\Auth;

class RoleController {
    public function index() {
        Auth::requireRole(['Super Admin']);
        $roleModel = new Role();
        $roles = $roleModel->getAll();
        require_once __DIR__ . '/../Views/roles/index.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin']);
        require_once __DIR__ . '/../Views/roles/create.php';
    }

    public function store() {
        Auth::requireRole(['Super Admin']);
        $data = [
            'name' => $_POST['name'],
            'description' => $_POST['description']
        ];
        
        $roleModel = new Role();
        if ($roleModel->create($data)) {
            header('Location: ' . BASE_URL . '/roles');
        } else {
            $error = "Failed to create role.";
            require_once __DIR__ . '/../Views/roles/create.php';
        }
    }

    public function edit($id) {
        Auth::requireRole(['Super Admin']);
        $roleModel = new Role();
        $role = $roleModel->findById($id);
        require_once __DIR__ . '/../Views/roles/edit.php';
    }

    public function update($id) {
        Auth::requireRole(['Super Admin']);
        $data = [
            'name' => $_POST['name'],
            'description' => $_POST['description']
        ];
        
        $roleModel = new Role();
        if ($roleModel->update($id, $data)) {
            header('Location: ' . BASE_URL . '/roles');
        } else {
            $error = "Failed to update role.";
            $role = $roleModel->findById($id);
            require_once __DIR__ . '/../Views/roles/edit.php';
        }
    }

    public function delete($id) {
        Auth::requireRole(['Super Admin']);
        $roleModel = new Role();
        $roleModel->delete($id);
        header('Location: ' . BASE_URL . '/roles');
    }
}
