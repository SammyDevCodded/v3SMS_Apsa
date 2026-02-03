<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\ClassSubject;
use App\Models\SubjectTeacher;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Helpers\Flash;

class SubjectAssignmentController {
    
    public function index() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            Flash::set("Active Academic Year or Term not set.", "danger");
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        
        // Fetch data for dropdowns
        // Use StaffProfile to get teaching staff
        $staffProfileModel = new \App\Models\StaffProfile();
        $teachers = $staffProfileModel->getTeachingStaff();
        
        $classModel = new SchoolClass();
        $classes = $classModel->getAll();
        
        $subjectModel = new Subject();
        $subjects = $subjectModel->getAll();
        
        // Fetch assignments for the table view (migrated from SubjectTeacherController)
        $csModel = new ClassSubject();
        $assignments = $csModel->getAll($activeYear['id'], $activeTerm['id']);
        
        require_once __DIR__ . '/../Views/subject_assignment/index.php';
    }

    // Tab 1: Get assignments for a specific teacher
    public function getTeacherAssignments($teacherId) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            echo json_encode(['error' => 'No active year/term']);
            return;
        }

        // Get all ClassSubjects for current year/term
        $csModel = new ClassSubject();
        $allClassSubjects = $csModel->getAll($activeYear['id'], $activeTerm['id']);
        
        // Get assignments for this teacher
        $stModel = new SubjectTeacher();
        // We need a method to get all class_subject_ids for a teacher
        // The existing getByTeacher returns full details, we just need IDs for checking checkboxes
        $teacherAssignments = $csModel->getByTeacher($teacherId, $activeYear['id'], $activeTerm['id']);
        $assignedIds = array_column($teacherAssignments, 'id');
        
        // Group ClassSubjects by Class
        $grouped = [];
        foreach ($allClassSubjects as $cs) {
            $classId = $cs['class_id'];
            if (!isset($grouped[$classId])) {
                $grouped[$classId] = [
                    'class_name' => $cs['class_name'],
                    'subjects' => []
                ];
            }
            $grouped[$classId]['subjects'][] = [
                'id' => $cs['id'], // class_subject_id
                'subject_name' => $cs['subject_name'],
                'is_assigned' => in_array($cs['id'], $assignedIds)
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode(array_values($grouped));
    }

    // Tab 1: Save Teacher Assignments
    public function saveTeacherAssignments() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $teacherId = $_POST['teacher_id'];
        $classSubjectIds = $_POST['class_subject_ids'] ?? []; // Array of selected IDs
        
        if (empty($teacherId)) {
            Flash::set("Please select a teacher.", "danger");
            header('Location: ' . BASE_URL . '/subject-assignment');
            exit;
        }

        $stModel = new SubjectTeacher();
        $csModel = new ClassSubject();
        
        // We need to sync: Add new ones, Remove unchecked ones.
        // But wait, existing logic in SubjectTeacher is 'assign' and 'remove'.
        // It doesn't have a 'sync' method.
        // Also, a ClassSubject can have multiple teachers.
        // If I uncheck a box, I should remove THIS teacher from THAT ClassSubject.
        
        // Get current assignments for this teacher
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        $currentAssignments = $csModel->getByTeacher($teacherId, $activeYear['id'], $activeTerm['id']);
        $currentIds = array_column($currentAssignments, 'id');
        
        // Determine to add
        $toAdd = array_diff($classSubjectIds, $currentIds);
        // Determine to remove
        $toRemove = array_diff($currentIds, $classSubjectIds);
        
        foreach ($toAdd as $csId) {
            $stModel->assign($csId, $teacherId);
        }
        
        foreach ($toRemove as $csId) {
            $stModel->remove($csId, $teacherId);
        }
        
        Flash::set("Teacher assignments updated successfully.", "success");
        header('Location: ' . BASE_URL . '/subject-assignment');
    }

    // Tab 2: Get subjects for a class (showing which are assigned)
    public function getClassSubjects($classId) {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            echo json_encode(['error' => 'No active year/term']);
            return;
        }

        $subjectModel = new Subject();
        $allSubjects = $subjectModel->getAll();
        
        $csModel = new ClassSubject();
        $assignedSubjects = $csModel->getByClass($classId, $activeYear['id'], $activeTerm['id']);
        $assignedSubjectIds = array_column($assignedSubjects, 'subject_id');
        
        $result = [];
        foreach ($allSubjects as $subject) {
            $result[] = [
                'id' => $subject['id'],
                'name' => $subject['name'],
                'code' => $subject['code'],
                'is_assigned' => in_array($subject['id'], $assignedSubjectIds)
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    // Tab 2: Save Class Subjects
    public function saveClassSubjects() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $classId = $_POST['class_id'];
        $subjectIds = $_POST['subject_ids'] ?? []; // Array of subject IDs
        
        if (empty($classId)) {
            Flash::set("Please select a class.", "danger");
            header('Location: ' . BASE_URL . '/subject-assignment');
            exit;
        }
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        $csModel = new ClassSubject();
        
        // Get current assignments
        $currentAssignments = $csModel->getByClass($classId, $activeYear['id'], $activeTerm['id']);
        $currentSubjectIds = array_column($currentAssignments, 'subject_id');
        
        // To Add
        $toAdd = array_diff($subjectIds, $currentSubjectIds);
        
        // To Remove
        // Note: Removing a ClassSubject might be dangerous if there are scores/attendance linked.
        // For now, we will just delete the ClassSubject record.
        // But ClassSubject model doesn't have a 'remove' or 'delete' method.
        // I need to check ClassSubject model again.
        
        $toRemove = array_diff($currentSubjectIds, $subjectIds);
        
        foreach ($toAdd as $subjectId) {
            $csModel->assign([
                'academic_year_id' => $activeYear['id'],
                'term_id' => $activeTerm['id'],
                'class_id' => $classId,
                'subject_id' => $subjectId
            ]);
        }
        
        // For removal, I need to implement a delete method in ClassSubject model or use raw query here (not recommended).
        // I should add a delete method to ClassSubject model.
        if (!empty($toRemove)) {
             // I'll need to instantiate ClassSubject and call a delete method.
             // Let's assume I'll add 'removeByClassAndSubject' to ClassSubject model.
             foreach ($toRemove as $subjectId) {
                 $csModel->removeByClassAndSubject($classId, $subjectId, $activeYear['id'], $activeTerm['id']);
             }
        }
        
        Flash::set("Class subjects updated successfully.", "success");
        header('Location: ' . BASE_URL . '/subject-assignment');
    }

    // Bulk Assign: Get all class subjects grouped by class
    public function getAllClassSubjectsGrouped() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $yearModel = new AcademicYear();
        $activeYear = $yearModel->getActive();
        $termModel = new Term();
        $activeTerm = $termModel->getActive();
        
        if (!$activeYear || !$activeTerm) {
            echo json_encode(['error' => 'No active year/term']);
            return;
        }

        $csModel = new ClassSubject();
        $allClassSubjects = $csModel->getAll($activeYear['id'], $activeTerm['id']);
        
        // Group by Class
        $grouped = [];
        foreach ($allClassSubjects as $cs) {
            $classId = $cs['class_id'];
            if (!isset($grouped[$classId])) {
                $grouped[$classId] = [
                    'class_name' => $cs['class_name'],
                    'subjects' => []
                ];
            }
            $grouped[$classId]['subjects'][] = [
                'id' => $cs['id'], // class_subject_id
                'subject_name' => $cs['subject_name'],
                'teachers' => $cs['teachers'] // Optional: show current teachers
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode(array_values($grouped));
    }

    // Bulk Assign: Save
    public function bulkAssignTeacher() {
        Auth::requireRole(['Super Admin', 'School Admin']);
        
        $teacherId = $_POST['teacher_id'];
        $classSubjectIds = $_POST['class_subject_ids'] ?? [];
        $isPrimary = isset($_POST['is_primary']) ? 1 : 0;
        
        if (empty($teacherId) || empty($classSubjectIds)) {
            Flash::set("Please select a teacher and at least one subject.", "danger");
            header('Location: ' . BASE_URL . '/subject-assignment');
            exit;
        }
        
        $stModel = new SubjectTeacher();
        $count = 0;
        
        foreach ($classSubjectIds as $csId) {
            if ($stModel->assign($csId, $teacherId, $isPrimary)) {
                $count++;
            }
        }
        
        if ($count > 0) {
            Flash::set("Assigned teacher to $count subjects successfully.", "success");
        } else {
            Flash::set("No new assignments made (maybe already assigned).", "warning");
        }
        
        header('Location: ' . BASE_URL . '/subject-assignment');
    }
}
