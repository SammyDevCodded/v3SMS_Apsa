<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudentGuardian;
use App\Models\AcademicYear;
use App\Core\Auth;
use App\Config\Database;
use PDO;

class StudentController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Super User']);
        
        $studentModel = new Student();
        
        // Pagination Parameters
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $search = $_GET['search'] ?? '';
        
        if ($page < 1) $page = 1;
        if ($limit < 1) $limit = 10;
        
        $offset = ($page - 1) * $limit;
        
        // Fetch Data
        $students = $studentModel->getPaginated($limit, $offset, $search);
        $totalRecords = $studentModel->countTotal($search);
        $totalPages = ceil($totalRecords / $limit);
        
        // Fetch classes for the modal
        $db = (new Database())->connect();
        $stmt = $db->query("SELECT * FROM classes ORDER BY level, name");
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/students/index.php';
    }

    public function register() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Super User']);
        
        // Get classes for dropdown
        $db = (new Database())->connect();
        $stmt = $db->query("SELECT * FROM classes ORDER BY level, name");
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once __DIR__ . '/../Views/students/register.php';
    }

    public function store() {
        Auth::requireRole(['Super Admin', 'School Admin', 'Super User']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->connect();
            
            try {
                $db->beginTransaction();

                // Validation
                if (empty($_POST['class_id'])) {
                    throw new \Exception("Class assignment is required.");
                }

                // 1. Duplicate Detection
                $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE first_name = ? AND last_name = ? AND dob = ?");
                $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['dob']]);
                if ($stmt->fetchColumn() > 0) {
                    throw new \Exception("Possible duplicate student found (Name + DOB match).");
                }

                // 2. Auto-generate Admission Number
                $yearModel = new AcademicYear();
                $activeYear = $yearModel->getActive();
                // Assuming activeYear has 'name' like '2023-2024' or similar, or we use current date
                // If 'year' key is missing, parse it from name or use date('Y')
                $year = date('Y');
                if ($activeYear && isset($activeYear['name'])) {
                    // Extract first year from name if possible (e.g. 2023-2024 -> 2023)
                    if (preg_match('/(\d{4})/', $activeYear['name'], $matches)) {
                        $year = $matches[1];
                    }
                }
                
                $stmt = $db->query("SELECT admission_number FROM students WHERE admission_number LIKE 'STU-$year-%' ORDER BY id DESC LIMIT 1");
                $lastAdm = $stmt->fetchColumn();
                $seq = 1;
                if ($lastAdm) {
                    $parts = explode('-', $lastAdm);
                    $seq = (int)end($parts) + 1;
                }
                $admissionNumber = sprintf("STU-%s-%04d", $year, $seq);

                // 3. Handle File Upload
                $profilePicPath = null;
                if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = __DIR__ . '/../../public/uploads/profiles/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    
                    $fileExt = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                    
                    if (in_array($fileExt, $allowed)) {
                        $fileName = $admissionNumber . '_' . time() . '.' . $fileExt;
                        $destPath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destPath)) {
                            $profilePicPath = 'uploads/profiles/' . $fileName;
                        }
                    }
                }

                // 4. Create Student Profile (Independent of User)
                $studentData = [
                    'user_id' => null, // Decoupled
                    'first_name' => $_POST['first_name'],
                    'last_name' => $_POST['last_name'],
                    'email' => $_POST['email'] ?? null,
                    'phone' => $_POST['phone'] ?? null,
                    'admission_number' => $admissionNumber,
                    'admission_date' => $_POST['admission_date'],
                    'dob' => $_POST['dob'],
                    'nationality' => $_POST['nationality'],
                    'address' => $_POST['address'],
                    'profile_pic' => $profilePicPath,
                    'medical_notes' => $_POST['medical_notes']
                ];

                $studentModel = new Student($db);
                $studentId = $studentModel->create($studentData);
                
                if (!$studentId) {
                    throw new \Exception("Failed to create student profile.");
                }

                // 5. Create Guardian
                if (!empty($_POST['parent_first_name']) && !empty($_POST['parent_last_name'])) {
                    $guardianData = [
                        'student_id' => $studentId,
                        'first_name' => $_POST['parent_first_name'],
                        'last_name' => $_POST['parent_last_name'],
                        'relationship' => $_POST['relationship'],
                        'phone' => $_POST['parent_phone'],
                        'email' => $_POST['parent_email'],
                        'address' => $_POST['address'] // Assuming same address as student initially
                    ];
                    
                    $guardianModel = new StudentGuardian($db);
                    $guardianModel->create($guardianData);
                }

                // 6. Enroll in Class
                if (!empty($_POST['class_id']) && $activeYear) {
                    $stmt = $db->prepare("INSERT INTO student_classes (student_id, class_id, academic_year_id) VALUES (?, ?, ?)");
                    $stmt->execute([$studentId, $_POST['class_id'], $activeYear['id']]);
                }
                
                // Audit Log
                $audit = new \App\Models\AuditLog();
                $audit->log($_SESSION['user_id'], 'Register Student', "Registered student: $admissionNumber ($studentId)", 'ACADEMIC');

                $db->commit();
                \App\Helpers\Flash::set("Student registered successfully! Admission No: $admissionNumber", "success");
                header('Location: ' . BASE_URL . '/students');
                exit();

            } catch (\Exception $e) {
                $db->rollBack();
                \App\Helpers\Flash::set("Error: " . $e->getMessage(), "danger");
                header('Location: ' . BASE_URL . '/students');
                exit();
            }
        }
    }

    public function update($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentModel = new Student();
            $student = $studentModel->getById($id);
            
            if (!$student) {
                \App\Helpers\Flash::set("Student not found.", "danger");
                header('Location: ' . BASE_URL . '/students');
                exit();
            }

            // Handle File Upload
            $profilePicPath = $student['profile_pic'];
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/profiles/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExt = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                
                if (in_array($fileExt, $allowed)) {
                    $fileName = $student['admission_number'] . '_' . time() . '.' . $fileExt;
                    $destPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destPath)) {
                        $profilePicPath = 'uploads/profiles/' . $fileName;
                    }
                }
            }

            $data = [
                'first_name' => $_POST['first_name'],
                'last_name' => $_POST['last_name'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'dob' => $_POST['dob'],
                'admission_date' => $_POST['admission_date'],
                'nationality' => $_POST['nationality'],
                'address' => $_POST['address'],
                'medical_notes' => $_POST['medical_notes'],
                'profile_pic' => $profilePicPath
            ];
            
            // Removed User update logic as we are now decoupled

            if ($studentModel->update($id, $data)) {
                $audit = new \App\Models\AuditLog();
                $audit->log($_SESSION['user_id'], 'Update Student', "Updated profile for student ID: $id", 'USER');
                
                \App\Helpers\Flash::set("Student profile updated.", "success");
            } else {
                \App\Helpers\Flash::set("Failed to update profile.", "danger");
            }
            
            $redirect = $_POST['redirect_to'] ?? '/students/profile/' . $id;
            header('Location: ' . BASE_URL . $redirect);
            exit();
        }
    }

    public function profile($id) {
        Auth::requireRole(['Super Admin', 'School Admin', 'Super User', 'Teacher', 'Parent']);
        
        $db = (new Database())->connect();
        
        $studentModel = new Student($db);
        $student = $studentModel->getById($id); 
        
        if (!$student) {
            die("Student not found");
        }

        // Fetch Current Class
        $stmt = $db->prepare("
            SELECT c.name, ay.name as year_name 
            FROM classes c 
            JOIN student_classes sc ON c.id = sc.class_id 
            JOIN academic_years ay ON sc.academic_year_id = ay.id 
            WHERE sc.student_id = ? AND ay.is_active = 1 
            LIMIT 1
        ");
        $stmt->execute([$id]);
        $currentClass = $stmt->fetch(PDO::FETCH_ASSOC);

        // Fetch Guardians
        $guardianModel = new StudentGuardian($db);
        $parents = $guardianModel->getByStudentId($id);
        
        // Fetch Academic History (Summary)
        $stmt = $db->prepare("
            SELECT ay.name as year, t.name as term, c.name as class_name, 
                   AVG(s.total_score) as average_score, COUNT(s.id) as subjects_count
            FROM scores s
            JOIN class_subjects cs ON s.class_subject_id = cs.id
            JOIN classes c ON cs.class_id = c.id
            JOIN terms t ON cs.term_id = t.id
            JOIN academic_years ay ON cs.academic_year_id = ay.id
            WHERE s.student_id = ?
            GROUP BY ay.id, t.id
            ORDER BY ay.start_date DESC, t.start_date DESC
        ");
        $stmt->execute([$id]);
        $academicHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Financial History (Summary)
        $stmt = $db->prepare("
            SELECT 
                (SELECT SUM(amount_billed) FROM student_fees WHERE student_id = ?) as total_billed,
                (SELECT SUM(amount_paid) FROM student_fees WHERE student_id = ?) as total_paid,
                (SELECT SUM(amount) FROM payments WHERE student_id = ?) as total_payments
        ");
        $stmt->execute([$id, $id, $id]);
        $financialSummary = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Fetch Payments
        $stmt = $db->prepare("SELECT * FROM payments WHERE student_id = ? ORDER BY payment_date DESC");
        $stmt->execute([$id]);
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate Age and Birthday
        $dob = new \DateTime($student['dob']);
        $now = new \DateTime();
        $age = $now->diff($dob)->y;
        
        $currentYear = $now->format('Y');
        $birthday = new \DateTime($currentYear . '-' . $dob->format('m-d'));
        
        if ($birthday < $now->setTime(0, 0, 0)) {
            $birthday->modify('+1 year');
        }
        
        $daysUntilBirthday = $now->diff($birthday)->days;
        $isBirthdayToday = ($now->format('m-d') === $dob->format('m-d'));

        require_once __DIR__ . '/../Views/students/profile.php';
    }

    public function delete($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->connect();
            
            try {
                $studentModel = new Student($db);
                $student = $studentModel->getById($id);
                
                if (!$student) {
                    throw new \Exception("Student not found.");
                }

                // Optional: Check for dependencies (e.g., payments, scores) and prevent delete or cascade
                // For now, assuming cascade or soft delete logic is handled or we just delete.
                // The migration had ON DELETE SET NULL/CASCADE so it might be safe-ish, 
                // but usually we want to prevent deleting students with financial records.
                
                // Let's just delete for now as per request.
                if ($studentModel->delete($id)) {
                    // Audit Log
                    $audit = new \App\Models\AuditLog();
                    $audit->log($_SESSION['user_id'], 'Delete Student', "Deleted student: {$student['admission_number']} ($id)", 'ACADEMIC');
                    
                    \App\Helpers\Flash::set("Student deleted successfully.", "success");
                } else {
                    throw new \Exception("Failed to delete student.");
                }

            } catch (\Exception $e) {
                \App\Helpers\Flash::set("Error: " . $e->getMessage(), "danger");
            }
            
            header('Location: ' . BASE_URL . '/students');
            exit();
        }
    }
}
