<?php

namespace App\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Core\Auth;

class ClassController {
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classModel = new SchoolClass();
        $classes = $classModel->getAll();
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        // Add student counts
        foreach ($classes as &$class) {
            $class['student_count'] = $activeYear ? $classModel->getStudentCount($class['id'], $activeYear['id']) : 0;
        }
        
        $gradingModel = new \App\Models\GradingScheme();
        $gradingSchemes = $gradingModel->getAll();
        
        $staffProfileModel = new \App\Models\StaffProfile();
        $teachers = $staffProfileModel->getTeachingStaff();
        
        require_once __DIR__ . '/../Views/academic/classes.php';
    }

    public function createClass() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        $data = [
            'name' => $_POST['name'],
            'level' => $_POST['level'],
            'grading_scheme_id' => !empty($_POST['grading_scheme_id']) ? $_POST['grading_scheme_id'] : null,
            'class_teacher_id' => !empty($_POST['class_teacher_id']) ? $_POST['class_teacher_id'] : null,
            'status' => $_POST['status'] ?? 'Active',
            'capacity' => $_POST['capacity'] ?? 50
        ];
        
        $model = new SchoolClass();
        
        // Check for duplicate name
        if ($model->findByName($data['name'])) {
            die("Error: A class with the name '" . htmlspecialchars($data['name']) . "' already exists. <a href='" . BASE_URL . "/classes'>Go Back</a>");
        }

        try {
            if ($model->create($data)) {
                $audit = new \App\Models\AuditLog();
                $schemeInfo = $data['grading_scheme_id'] ? " with Scheme ID: " . $data['grading_scheme_id'] : "";
                $audit->log($_SESSION['user_id'], 'Create Class', "Created class: " . $data['name'] . $schemeInfo);
                header('Location: ' . BASE_URL . '/classes');
            } else {
                echo "Error creating class";
            }
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) {
                die("Error: A class with this name already exists. <a href='" . BASE_URL . "/classes'>Go Back</a>");
            }
            die("Database Error: " . $e->getMessage());
        }
    }


    
    public function assignSubjectForm() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classModel = new SchoolClass();
        $classes = $classModel->getAll();
        
        $subjectModel = new Subject();
        $subjects = $subjectModel->getAll();
        
        $staffProfileModel = new \App\Models\StaffProfile();
        $teachers = $staffProfileModel->getTeachingStaff();
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        $termModel = new \App\Models\Term();
        $activeTerm = $termModel->getActive();
        
        require_once __DIR__ . '/../Views/academic/assign_subjects.php';
    }

    public function assignSubject() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        $termModel = new \App\Models\Term();
        $activeTerm = $termModel->getActive();

        if (!$activeYear || !$activeTerm) {
            die("No active Year or Term set.");
        }

        $data = [
            'academic_year_id' => $activeYear['id'],
            'term_id' => $activeTerm['id'],
            'class_id' => $_POST['class_id'],
            'subject_id' => $_POST['subject_id']
        ];
        
        $model = new \App\Models\ClassSubject();
        $classSubjectId = $model->assign($data);
        
        if ($classSubjectId) {
            // Assign Teacher if selected
            if (!empty($_POST['teacher_id'])) {
                $stModel = new \App\Models\SubjectTeacher();
                $stModel->assign($classSubjectId, $_POST['teacher_id'], 1, $activeYear['id'], $activeTerm['id']); // Assign as primary
            }
            
            header('Location: ' . BASE_URL . '/classes/assign-subjects');
        } else {
            echo "Error assigning subject (or already assigned)";
        }
    }
    
    public function assignStudentForm() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classModel = new SchoolClass();
        $classes = $classModel->getAll();
        
        $studentModel = new \App\Models\Student();
        $students = $studentModel->getAll();
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        require_once __DIR__ . '/../Views/academic/assign_students.php';
    }

    public function assignStudent() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        if (!$activeYear) {
            die("No active Year set.");
        }

        $model = new \App\Models\StudentClass();
        if ($model->assign($_POST['student_id'], $_POST['class_id'], $activeYear['id'])) {
            header('Location: ' . BASE_URL . '/classes/assign-students');
        } else {
            echo "Error assigning student";
        }
    }

    public function edit($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classModel = new SchoolClass();
        $class = $classModel->findById($id);
        
        if (!$class) {
            die("Class not found");
        }
        
        $gradingModel = new \App\Models\GradingScheme();
        $gradingSchemes = $gradingModel->getAll();
        
        $staffProfileModel = new \App\Models\StaffProfile();
        $teachers = $staffProfileModel->getTeachingStaff();
        
        require_once __DIR__ . '/../Views/academic/edit_class.php';
    }

    public function update($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $data = [
            'name' => $_POST['name'],
            'level' => $_POST['level'],
            'grading_scheme_id' => !empty($_POST['grading_scheme_id']) ? $_POST['grading_scheme_id'] : null,
            'class_teacher_id' => !empty($_POST['class_teacher_id']) ? $_POST['class_teacher_id'] : null,
            'status' => $_POST['status'] ?? 'Active',
            'capacity' => $_POST['capacity'] ?? 50
        ];
        
        $model = new SchoolClass();
        if ($model->update($id, $data)) {
            $audit = new \App\Models\AuditLog();
            $audit->log($_SESSION['user_id'], 'Update Class', "Updated class ID: $id", 'ACADEMIC');
            header('Location: ' . BASE_URL . '/classes');
        } else {
            echo "Error updating class";
        }
    }


    public function getProfile($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classModel = new SchoolClass();
        $class = $classModel->findById($id);
        
        if (!$class) {
            http_response_code(404);
            echo json_encode(['error' => 'Class not found']);
            return;
        }
        
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        try {
            $studentClassModel = new \App\Models\StudentClass();
            $students = $activeYear ? $studentClassModel->getStudentsByClass($id, $activeYear['id']) : [];
            
            $class['student_count'] = count($students);
            
            // Get teacher name
            if ($class['class_teacher_id']) {
                $staffProfileModel = new \App\Models\StaffProfile();
                $staff = $staffProfileModel->findById($class['class_teacher_id']);
                
                if ($staff) {
                    $class['teacher_name'] = $staff['first_name'] . ' ' . $staff['last_name'];
                } else {
                    $class['teacher_name'] = 'Unknown';
                }
            } else {
                $class['teacher_name'] = 'Not Assigned';
            }

            // Get Academic History
            $scoreModel = new \App\Models\Score();
            $academicHistory = $activeYear ? $scoreModel->getClassPerformance($id, $activeYear['id']) : [];

            // Get Financial History
            $feeModel = new \App\Models\StudentFee();
            $financialHistory = $activeYear ? $feeModel->getClassFinancials($id, $activeYear['id']) : ['total_billed' => 0, 'total_paid' => 0];
            
            // Ensure financial history is an array with values
            if (!$financialHistory) {
                $financialHistory = ['total_billed' => 0, 'total_paid' => 0];
            }

            header('Content-Type: application/json');
            echo json_encode([
                'class' => $class,
                'students' => $students,
                'academic' => $academicHistory,
                'financial' => $financialHistory
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Server Error: ' . $e->getMessage()]);
        }
    }

    public function delete($id) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classModel = new SchoolClass();
        $yearModel = new \App\Models\AcademicYear();
        $activeYear = $yearModel->getActive();
        
        // Check if class has students
        $studentCount = $activeYear ? $classModel->getStudentCount($id, $activeYear['id']) : 0;
        
        if ($studentCount > 0) {
            // In a real app, we'd use flash messages here
            // For now, simple error page or redirect with error param
            die("Cannot delete class with assigned students. Please remove students first.");
        }
        
        if ($classModel->delete($id)) {
            $audit = new \App\Models\AuditLog();
            $audit->log($_SESSION['user_id'], 'Delete Class', "Deleted class ID: $id", 'ACADEMIC');
            header('Location: ' . BASE_URL . '/classes');
        } else {
            echo "Error deleting class";
        }
    }
}
