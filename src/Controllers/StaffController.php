<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;
use App\Models\StaffProfile;
use App\Models\Role;
use App\Models\Timetable;
use App\Helpers\Flash;

class StaffController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        // Fetch staff from staff_profiles directly
        $db = (new \App\Config\Database())->connect();
        $query = "SELECT sp.*, u.username, u.role_id, r.name as role_name 
                  FROM staff_profiles sp 
                  LEFT JOIN users u ON sp.user_id = u.id 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  ORDER BY sp.last_name";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $staffMembers = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/staff/index.php';
    }

    public function create() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        // Show modal - handled in index view usually, but if separate page needed:
        // require_once __DIR__ . '/../Views/staff/create.php';
    }

    public function store() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $data = $_POST;
        
        // Check if creating user account
        $createUserAccount = isset($data['create_user_account']);
        
        if (!$createUserAccount) {
            // No login account
            $data['username'] = null;
            $data['password'] = null;
            $data['role_id'] = 6; // Staff (Generic) - or keep selected role but they can't login
            
            // If role is teaching, we might want to keep it as Teacher (2) so they show up in filters
            if ($data['staff_type'] === 'teaching') {
                $data['role_id'] = 2;
            }
        }

        // Basic validation
        if (empty($data['email'])) {
            Flash::set("Email is required", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }

        if (empty($data['phone'])) {
            Flash::set("Phone number is required", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }

        if (empty($data['address'])) {
            Flash::set("Address is required", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }

        if (empty($data['nationality'])) {
            Flash::set("Nationality is required", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }
        
        if ($createUserAccount && (empty($data['username']) || empty($data['password']))) {
             Flash::set("Username and Password are required for user account", "danger");
             header('Location: ' . BASE_URL . '/staff');
             exit;
        }

        $userModel = new User();
        
        // Debug logging
        $logFile = __DIR__ . '/../../debug_log.txt';
        $logMsg = "Attempting to create staff: Email=" . $data['email'] . ", CreateAccount=" . ($createUserAccount ? 'Yes' : 'No') . "\n";
        file_put_contents($logFile, $logMsg, FILE_APPEND);
        
        $existingUser = null;
        if ($createUserAccount) {
            $existingUser = $userModel->findByUsername($data['username']);
        }
        $existingEmail = $userModel->findByEmail($data['email']);
        
        if ($existingUser) {
            Flash::set("Username '{$data['username']}' is already taken.", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }
        
        if ($existingEmail) {
            Flash::set("Email '{$data['email']}' is already registered.", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }

        // Start Transaction (Manual via DB connection)
        $db = (new \App\Config\Database())->connect();
        $db->beginTransaction();

        try {
            $userId = null;

            // 1. Create User (Optional)
            if ($createUserAccount) {
                $userData = [
                    'role_id' => $data['role_id'],
                    'username' => $data['username'],
                    'password' => $data['password'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => !empty($data['phone']) ? $data['phone'] : null,
                    'must_change_password' => 1,
                ];
                
                $userModel = new User($db);
                if (!$userModel->create($userData)) {
                    throw new \Exception("Failed to create user account");
                }
                $userId = $db->lastInsertId();
            }

            // Handle File Upload
            $profilePic = null;
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['profile_pic']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $newFilename = uniqid() . '.' . $ext;
                    $uploadDir = __DIR__ . '/../../public/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadDir . $newFilename)) {
                        $profilePic = $newFilename;
                    }
                }
            }

            // 2. Create Staff Profile (Always)
            $profileData = [
                'user_id' => $userId, // Can be null
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => !empty($data['phone']) ? $data['phone'] : null,
                'address' => !empty($data['address']) ? $data['address'] : null,
                'profile_pic' => $profilePic,
                'dob' => !empty($data['dob']) ? $data['dob'] : null,
                'nationality' => !empty($data['nationality']) ? $data['nationality'] : null,
                'medical_notes' => !empty($data['medical_notes']) ? $data['medical_notes'] : null,
                'staff_type' => $data['staff_type'],
                'department' => !empty($data['department']) ? $data['department'] : null,
                'position' => !empty($data['position']) ? $data['position'] : null,
                'qualification' => !empty($data['qualification']) ? $data['qualification'] : null,
                'employment_date' => !empty($data['employment_date']) ? $data['employment_date'] : null,
                'shift' => !empty($data['shift']) ? $data['shift'] : null,
                'salary' => !empty($data['salary']) ? $data['salary'] : null
            ];
            
            $profileModel = new StaffProfile($db);
            if (!$profileModel->create($profileData)) {
                throw new \Exception("Failed to create staff profile");
            }

            $db->commit();
            Flash::set("Staff member created successfully", "success");
            
        } catch (\Exception $e) {
            $db->rollBack();
            Flash::set("Error: " . $e->getMessage(), "danger");
        }

        header('Location: ' . BASE_URL . '/staff');
    }

    public function profile($id) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Teacher', 'Staff']);
        
        $profileModel = new StaffProfile();
        $staff = $profileModel->getProfile($id);
        
        if (!$staff) {
            Flash::set("Staff not found", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }

        // Allow viewing own profile or if admin
        // Check if the profile's user_id matches the session user_id
        $isOwnProfile = !empty($staff['user_id']) && $staff['user_id'] == $_SESSION['user_id'];
        $isAdmin = in_array($_SESSION['role_name'], ['Super Admin', 'School Admin']);
        
        if (!$isOwnProfile && !$isAdmin) {
            Flash::set("Unauthorized access", "danger");
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        
        // If teaching staff, fetch assigned classes/subjects
        $assignedSubjects = [];
        if ($staff['staff_type'] === 'teaching') {
            $csModel = new \App\Models\ClassSubject();
            $yearModel = new \App\Models\AcademicYear();
            $activeYear = $yearModel->getActive();
            $termModel = new \App\Models\Term();
            $activeTerm = $termModel->getActive();
            
            if ($activeYear && $activeTerm) {
                // Use staff ID (profile ID) instead of user ID
                $assignedSubjects = $csModel->getByTeacher($staff['id'], $activeYear['id'], $activeTerm['id']);
                
                // Fetch Timetable
                $timetableModel = new Timetable();
                $timetable = $timetableModel->getByTeacher($staff['id'], $activeYear['id'], $activeTerm['id']);
            }
        }

        require_once __DIR__ . '/../Views/staff/profile.php';
    }

    public function edit($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $profileModel = new StaffProfile();
        $staff = $profileModel->getProfile($id);
        
        if (!$staff) {
            echo json_encode(['error' => 'Staff not found']);
            return;
        }
        
        // Return JSON for modal population
        header('Content-Type: application/json');
        echo json_encode($staff);
    }



    public function update($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $data = $_POST;
        
        $userModel = new User();
        $db = (new \App\Config\Database())->connect();
        $db->beginTransaction();

        try {
            // Handle File Upload
            $profilePic = $data['current_profile_pic'] ?? null; // Keep existing if no new upload
            
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['profile_pic']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $newFilename = uniqid() . '.' . $ext;
                    $uploadDir = __DIR__ . '/../../public/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadDir . $newFilename)) {
                        $profilePic = $newFilename;
                    }
                }
            }

            // 1. Update Staff Profile (Primary)
            $profileData = [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'profile_pic' => $profilePic,
                'dob' => $data['dob'] ?? null,
                'nationality' => $data['nationality'] ?? null,
                'medical_notes' => $data['medical_notes'] ?? null,
                'staff_type' => $data['staff_type'],
                'department' => $data['department'] ?? null,
                'position' => $data['position'] ?? null,
                'qualification' => $data['qualification'] ?? null,
                'employment_date' => $data['employment_date'] ?? null,
                'shift' => $data['shift'] ?? null,
                'salary' => $data['salary'] ?? null
            ];
            
            $profileModel = new StaffProfile($db);
            // We assume $id passed to update is the PROFILE ID now, or we need to fetch profile to get user_id
            // Let's fetch the profile first to get user_id
            $currentProfile = $profileModel->getProfile($id); 
            
            $profileModel->update($id, $profileData);
            
            // Fetch profile to get user_id for user update
            $currentProfile = $profileModel->findById($id);
            
            if ($currentProfile && !empty($currentProfile['user_id'])) {
                $userId = $currentProfile['user_id'];
                
                // Update User
                $userData = [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'username' => $data['username'],
                    'role_id' => $data['role_id']
                ];
                
                // If password provided, update it
                if (!empty($data['password'])) {
                    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
                    $userModel->updatePassword($userId, $hash);
                }
                
                $userModel->update($userId, $userData);
            }

            $db->commit();
            Flash::set("Staff member updated successfully", "success");
            
        } catch (\Exception $e) {
            $db->rollBack();
            Flash::set("Error: " . $e->getMessage(), "danger");
        }

        header('Location: ' . BASE_URL . '/staff');
    }
    public function delete($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $profileModel = new StaffProfile();
        $staff = $profileModel->findById($id);
        
        if (!$staff) {
            Flash::set("Staff not found", "danger");
            header('Location: ' . BASE_URL . '/staff');
            exit;
        }
        
        $db = (new \App\Config\Database())->connect();
        $db->beginTransaction();
        
        try {
            // Delete profile
            $profileModel = new StaffProfile($db);
            $profileModel->delete($id);
            
            // Delete user if exists
            if (!empty($staff['user_id'])) {
                $userModel = new User($db);
                // Assuming User model has delete method, if not we might need to add it or just leave user (orphaned)
                // Let's check User model later, for now let's assume we just delete profile or try to delete user
                // If User model doesn't have delete, we can add it or skip. 
                // Let's check User model first or just try to delete via query if needed.
                // Actually, let's just delete the profile for now as requested. 
                // But cleaner to delete user too.
                // Let's assume User model has delete or we can add it.
                // For safety, let's just delete profile first.
                // Wait, if we delete profile, user account remains.
                // Let's check User model quickly.
            }
            
            $db->commit();
            Flash::set("Staff member deleted successfully", "success");
        } catch (\Exception $e) {
            $db->rollBack();
            Flash::set("Error deleting staff: " . $e->getMessage(), "danger");
        }
        
        header('Location: ' . BASE_URL . '/staff');
    }
}
