<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\Auth;
use App\Models\AuditLog;

class AuthController {
    public function loginForm() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        if (!\App\Core\CSRF::validate($_POST['csrf_token'] ?? '')) {
            $error = "Invalid CSRF token";
            require_once __DIR__ . '/../Views/auth/login.php';
            return;
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        $logFile = __DIR__ . '/../../login_debug.log';
        file_put_contents($logFile, "Login Attempt: Username=$username, Password=$password\n", FILE_APPEND);
        if ($user) {
            file_put_contents($logFile, "User Found: Hash=" . $user['password_hash'] . "\n", FILE_APPEND);
            file_put_contents($logFile, "Verify Result: " . (password_verify($password, $user['password_hash']) ? 'TRUE' : 'FALSE') . "\n", FILE_APPEND);
        } else {
            file_put_contents($logFile, "User Not Found\n", FILE_APPEND);
        }

        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['status'] !== 'active') {
                $error = "Account is suspended. Please contact administrator.";
                require_once __DIR__ . '/../Views/auth/login.php';
                return;
            }

            // Login Successful
            Auth::login($user);
            
            // Audit Log
            $audit = new AuditLog();
            $audit->log($user['id'], 'Login', 'User logged in', 'AUTH');

            header('Location: ' . BASE_URL . '/dashboard');
            exit();
        } else {
            $error = "Invalid username or password";
            require_once __DIR__ . '/../Views/auth/login.php';
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $audit = new AuditLog();
            $audit->log($_SESSION['user_id'], 'Logout', 'User logged out');
        }
        
        Auth::logout();
        header('Location: ' . BASE_URL . '/login');
        exit();
    }

    public function changePasswordForm() {
        Auth::requireLogin();
        require_once __DIR__ . '/../Views/auth/change_password.php';
    }

    public function changePassword() {
        Auth::requireLogin();
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($password !== $confirm_password) {
            $error = "Passwords do not match";
            require_once __DIR__ . '/../Views/auth/change_password.php';
            return;
        }

        if (strlen($password) < 6) {
            $error = "Password must be at least 6 characters";
            require_once __DIR__ . '/../Views/auth/change_password.php';
            return;
        }

        $userModel = new User();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $userModel->updatePassword($_SESSION['user_id'], $hash);

        // Update session or redirect
        header('Location: ' . BASE_URL . '/dashboard');
        exit();
    }
    
    public function impersonate($userId) {
        Auth::requireRole(['Super Admin']);
        
        $userModel = new User();
        $user = $userModel->findById($userId);
        
        if ($user) {
            // Store original user session
            $_SESSION['impersonator_id'] = $_SESSION['user_id'];
            
            // Login as target user
            Auth::login($user);
            
            header('Location: ' . BASE_URL . '/dashboard');
            exit();
        }
    }

    public function stopImpersonating() {
        // Debug logging
        error_log("Stop Impersonating called.");
        error_log("Session impersonator_id: " . ($_SESSION['impersonator_id'] ?? 'Not Set'));

        if (isset($_SESSION['impersonator_id'])) {
            $userModel = new User();
            $originalUser = $userModel->findById($_SESSION['impersonator_id']);
            
            error_log("Original User found: " . ($originalUser ? 'Yes' : 'No'));

            if ($originalUser) {
                // Fetch role name as findById doesn't include it
                $roleModel = new \App\Models\Role(); 
                $role = $roleModel->findById($originalUser['role_id']);
                
                error_log("Role found: " . ($role ? 'Yes' : 'No'));
                if ($role) {
                     error_log("Role Name: " . $role['name']);
                }

                $originalUser['role_name'] = $role['name'];

                Auth::login($originalUser);
                unset($_SESSION['impersonator_id']);
                
                error_log("Redirecting to users.");
                header('Location: ' . BASE_URL . '/users');
                exit();
            }
        }
        error_log("Redirecting to dashboard (fallback).");
        header('Location: ' . BASE_URL . '/dashboard');
        exit();
    }

    public function forgotPasswordForm() {
        require_once __DIR__ . '/../Views/auth/forgot_password.php';
    }

    public function forgotPassword() {
        if (!\App\Core\CSRF::validate($_POST['csrf_token'] ?? '')) {
            $error = "Invalid CSRF token";
            require_once __DIR__ . '/../Views/auth/forgot_password.php';
            return;
        }

        $email = $_POST['email'] ?? '';
        $userModel = new User();
        
        $db = new \App\Config\Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {
            $resetModel = new \App\Models\PasswordReset();
            $token = $resetModel->createToken($email);
            
            $success = "Password reset link sent to your email.";
            require_once __DIR__ . '/../Views/auth/forgot_password.php';
        } else {
            $error = "Email not found.";
            require_once __DIR__ . '/../Views/auth/forgot_password.php';
        }
    }

    public function resetPasswordForm() {
        require_once __DIR__ . '/../Views/auth/reset_password.php';
    }

    public function resetPassword() {
        if (!\App\Core\CSRF::validate($_POST['csrf_token'] ?? '')) {
            $error = "Invalid CSRF token";
            require_once __DIR__ . '/../Views/auth/reset_password.php';
            return;
        }

        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($password !== $confirm) {
            $error = "Passwords do not match";
            require_once __DIR__ . '/../Views/auth/reset_password.php';
            return;
        }

        $resetModel = new \App\Models\PasswordReset();
        $email = $resetModel->verifyToken($token);

        if ($email) {
            $userModel = new User();
            $db = new \App\Config\Database();
            $conn = $db->connect();
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch();
            
            if ($user) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $userModel->updatePassword($user['id'], $hash);
                $resetModel->deleteToken($email);
                
                header('Location: ' . BASE_URL . '/login?reset=success');
                exit;
            }
        }

        $error = "Invalid or expired token";
        require_once __DIR__ . '/../Views/auth/reset_password.php';
    }
}
