<?php

session_start();

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Core/Auth.php';

// Autoloader (Simple implementation)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

// Define BASE_URL
$scriptName = $_SERVER['SCRIPT_NAME'];
$scriptDir = dirname($scriptName);
if ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') {
    $scriptDir = '';
}
$scriptDir = str_replace('\\', '/', $scriptDir);
define('BASE_URL', $scriptDir);

$router = new Router();

// Define Routes
$router->add('GET', '/', 'AuthController', 'loginForm');
$router->add('GET', '/login', 'AuthController', 'loginForm');
$router->add('POST', '/login', 'AuthController', 'login');
$router->add('GET', '/logout', 'AuthController', 'logout');
$router->add('GET', '/change-password', 'AuthController', 'changePasswordForm');
$router->add('POST', '/change-password', 'AuthController', 'changePassword');
$router->add('GET', '/dashboard', 'DashboardController', 'index');
$router->add('GET', '/academic-years', 'AcademicController', 'index');
$router->add('POST', '/academic-years/create', 'AcademicController', 'create');
$router->add('POST', '/academic-years/set-active', 'AcademicController', 'setActive');
$router->add('GET', '/terms', 'TermController', 'index');
$router->add('POST', '/terms/create', 'TermController', 'create');
$router->add('POST', '/terms/set-active', 'TermController', 'setActive');
$router->add('GET', '/classes', 'ClassController', 'index');
$router->add('POST', '/classes/create', 'ClassController', 'createClass');
$router->add('GET', '/classes/assign', 'ClassController', 'assignSubjectForm');
$router->add('POST', '/classes/assign', 'ClassController', 'assignSubject');
$router->add('GET', '/users', 'UserController', 'index');
$router->add('GET', '/users/create', 'UserController', 'createForm');
$router->add('POST', '/users/create', 'UserController', 'create');
$router->add('GET', '/classes/assign-students', 'ClassController', 'assignStudentForm');
$router->add('POST', '/classes/assign-students', 'ClassController', 'assignStudent');
$router->add('GET', '/grading', 'GradingController', 'index');
$router->add('POST', '/grading/create', 'GradingController', 'create');
$router->add('GET', '/grading/rules', 'GradingController', 'viewRules');
$router->add('POST', '/grading/rules/add', 'GradingController', 'addRule');
$router->add('GET', '/assessments', 'AssessmentController', 'index');
$router->add('POST', '/assessments/create', 'AssessmentController', 'create');
$router->add('GET', '/assessments/enter-scores', 'AssessmentController', 'enterScoresForm');
$router->add('POST', '/assessments/save-scores', 'AssessmentController', 'saveScores');
$router->add('GET', '/report-card', 'ReportCardController', 'index');
// Legacy Finance Routes Removed
// $router->add('GET', '/finance', 'FinanceController', 'index');
// $router->add('POST', '/finance/create-fee', 'FinanceController', 'createFee');
// $router->add('GET', '/finance/bill', 'FinanceController', 'billStudentForm');
// Student Routes
$router->add('GET', '/students', 'StudentController', 'index');
$router->add('GET', '/students/register', 'StudentController', 'register');
$router->add('POST', '/students/store', 'StudentController', 'store');
$router->add('GET', '/students/profile/{id}', 'StudentController', 'profile');
$router->add('POST', '/students/update/{id}', 'StudentController', 'update');
$router->add('POST', '/students/delete/{id}', 'StudentController', 'delete');

// User Routes (Additional)
$router->add('GET', '/users/edit/{id}', 'UserController', 'edit');
$router->add('POST', '/users/update/{id}', 'UserController', 'update');
$router->add('GET', '/users/delete/{id}', 'UserController', 'delete');
$router->add('GET', '/users/suspend/{id}', 'UserController', 'suspend');
$router->add('GET', '/users/activate/{id}', 'UserController', 'activate');

// Impersonation
$router->add('GET', '/impersonate/{id}', 'AuthController', 'impersonate');
$router->add('GET', '/stop-impersonating', 'AuthController', 'stopImpersonating');

// Academic Year Routes
$router->add('GET', '/academic-years', 'AcademicController', 'index');
$router->add('POST', '/academic-years/create', 'AcademicController', 'create');
$router->add('POST', '/academic-years/set-active', 'AcademicController', 'setActive');

// Term Routes
$router->add('GET', '/terms', 'TermController', 'index');
$router->add('POST', '/terms/create', 'TermController', 'create');
$router->add('POST', '/terms/set-active', 'TermController', 'setActive');

// Class & Subject Routes
$router->add('GET', '/classes', 'ClassController', 'index');
$router->add('POST', '/classes/create', 'ClassController', 'createClass');
$router->add('GET', '/classes/edit/{id}', 'ClassController', 'edit');
$router->add('POST', '/classes/update/{id}', 'ClassController', 'update');
$router->add('GET', '/classes/profile/{id}', 'ClassController', 'getProfile');
$router->add('GET', '/classes/delete/{id}', 'ClassController', 'delete');
$router->add('GET', '/subjects', 'SubjectController', 'index');
$router->add('POST', '/subjects/create', 'SubjectController', 'create');
$router->add('GET', '/subjects/edit/{id}', 'SubjectController', 'edit');
$router->add('POST', '/subjects/update/{id}', 'SubjectController', 'update');
$router->add('GET', '/subjects/delete/{id}', 'SubjectController', 'delete');
$router->add('GET', '/subjects/profile/{id}', 'SubjectController', 'getProfile');

// Assignment Routes
$router->add('GET', '/classes/assign-subjects', 'ClassController', 'assignSubjectForm');
$router->add('POST', '/classes/assign-subject-post', 'ClassController', 'assignSubject');
$router->add('GET', '/classes/assign-students', 'ClassController', 'assignStudentForm');
$router->add('POST', '/classes/assign-student-post', 'ClassController', 'assignStudent');

// Academic Data Routes (Attendance & Comments)
$router->add('GET', '/academic/attendance', 'AcademicDataController', 'attendanceForm');
$router->add('POST', '/academic/attendance/save', 'AcademicDataController', 'saveAttendance');
$router->add('GET', '/academic/comments', 'AcademicDataController', 'commentsForm');
$router->add('POST', '/academic/comments/save', 'AcademicDataController', 'saveComments');

// Grading Routes
$router->add('GET', '/grading', 'GradingController', 'index');
$router->add('POST', '/grading/create', 'GradingController', 'create');
$router->add('GET', '/grading/rules/{id}', 'GradingController', 'viewRules');
$router->add('POST', '/grading/add-rule', 'GradingController', 'addRule');
$router->add('GET', '/grading/audit', 'GradingController', 'auditLog');

// Assessment Routes
$router->add('GET', '/assessments', 'AssessmentController', 'index');
$router->add('POST', '/assessments/create', 'AssessmentController', 'create');

// Score Routes
$router->add('GET', '/scores/entry/{id}', 'ScoreController', 'entryForm');
$router->add('POST', '/scores/save', 'ScoreController', 'save');
$router->add('GET', '/scores/approval', 'ScoreController', 'approvalList');
$router->add('POST', '/scores/approve', 'ScoreController', 'approve');

// Report Routes
$router->add('GET', '/reports/student/{id}', 'ReportController', 'generate');
$router->add('GET', '/reports/class/{id}', 'ReportController', 'generateClass');

// Finance Routes
$router->add('GET', '/finance', 'FinanceController', 'index');
$router->add('GET', '/finance/fees', 'FeeController', 'index');
$router->add('GET', '/finance/fees/create', 'FeeController', 'create');
$router->add('POST', '/finance/fees/store', 'FeeController', 'store');
$router->add('POST', '/finance/fees/create', 'FinanceController', 'createFee'); // Keeping legacy for now, but should migrate
$router->add('GET', '/finance/billing', 'BillingController', 'index');
$router->add('GET', '/finance/billing/create', 'BillingController', 'create');
$router->add('POST', '/finance/billing/store', 'BillingController', 'store');
// Legacy billing route, can be removed if no longer used
// $router->add('POST', '/finance/billing/create', 'FinanceController', 'billStudent');
$router->add('GET', '/finance/payments', 'PaymentController', 'index');
$router->add('GET', '/finance/payments/create', 'PaymentController', 'create');
$router->add('GET', '/finance/payments/search-student', 'PaymentController', 'searchStudent');
$router->add('POST', '/finance/payments/store', 'PaymentController', 'store');
$router->add('GET', '/finance/payments/receipt/{id}', 'PaymentController', 'receipt');
// Legacy payment routes
// $router->add('GET', '/finance/payment', 'FinanceController', 'payment');

$router->add('GET', '/finance/reports', 'FinancialReportController', 'index');
$router->add('GET', '/finance/reports/statement', 'FinancialReportController', 'statement');

$router->add('GET', '/finance/carry-forward', 'CarryForwardController', 'index');
$router->add('POST', '/finance/carry-forward/preview', 'CarryForwardController', 'preview');
$router->add('POST', '/finance/carry-forward/process', 'CarryForwardController', 'process');

// Audit & Archive Routes
$router->add('GET', '/admin/audit', 'AuditController', 'index');
$router->add('POST', '/academic-years/archive', 'AcademicController', 'archive');

// Password Reset Routes
$router->add('GET', '/forgot-password', 'AuthController', 'forgotPasswordForm');
$router->add('POST', '/forgot-password', 'AuthController', 'forgotPassword');
$router->add('GET', '/reset-password', 'AuthController', 'resetPasswordForm');
$router->add('POST', '/reset-password', 'AuthController', 'resetPassword');

// Archive Routes
$router->add('POST', '/notifications/mark-all-read', 'NotificationController', 'markAllRead');

// Message Routes
$router->add('GET', '/messages', 'MessageController', 'index');
$router->add('GET', '/messages/sent', 'MessageController', 'sent');
$router->add('GET', '/messages/compose', 'MessageController', 'compose');
$router->add('POST', '/messages/store', 'MessageController', 'store');
$router->add('GET', '/messages/read/{id}', 'MessageController', 'read');

// Assessment Routes
$router->add('GET', '/assessment', 'AssessmentController', 'index');
$router->add('POST', '/assessment/create-session', 'AssessmentController', 'createSession');
$router->add('GET', '/assessment/enter-scores/{id}', 'AssessmentController', 'enterScores');
$router->add('POST', '/assessment/save-scores', 'AssessmentController', 'saveScores');
$router->add('POST', '/assessment/submit-scores', 'AssessmentController', 'submitScores');
$router->add('POST', '/assessment/approve-scores', 'AssessmentController', 'approveScores');
// Helper route for selecting session (if needed, or handle in JS)
// For now, let's assume the link in index.php points to enter-scores/{class_subject_id}
// But wait, index.php links to enter-scores-select/{session_id}. 
// I need a route to select class subject first.
$router->add('GET', '/assessment/enter-scores-select/{id}', 'AssessmentController', 'selectClassSubject');
$router->add('POST', '/assessment/delete-session/{id}', 'AssessmentController', 'deleteSession');

// Staff Routes
$router->add('GET', '/staff', 'StaffController', 'index');
$router->add('POST', '/staff/store', 'StaffController', 'store');
$router->add('GET', '/staff/profile/{id}', 'StaffController', 'profile');
$router->add('GET', '/staff/edit/{id}', 'StaffController', 'edit');
$router->add('POST', '/staff/update/{id}', 'StaffController', 'update');
$router->add('GET', '/staff/delete/{id}', 'StaffController', 'delete');

// Subject Teacher Assignment Routes
$router->add('GET', '/subject-teachers', 'SubjectTeacherController', 'index');
$router->add('GET', '/subject-teachers/manage/{id}', 'SubjectTeacherController', 'manage');
$router->add('POST', '/subject-teachers/assign', 'SubjectTeacherController', 'assign');
$router->add('POST', '/subject-teachers/remove', 'SubjectTeacherController', 'remove');

// System Settings Routes
$router->add('GET', '/settings', 'SettingsController', 'index');
$router->add('POST', '/settings/update', 'SettingsController', 'update');

// Result Generation Routes
$router->add('POST', '/results/calculate/{classSubjectId}/{sessionId}', 'ResultController', 'calculate');
$router->add('GET', '/results/report/{studentId}', 'ResultController', 'viewReport');

// Subject Assignment Page Routes
$router->add('GET', '/subject-assignment', 'SubjectAssignmentController', 'index');
$router->add('GET', '/subject-assignment/get-teacher-assignments/{id}', 'SubjectAssignmentController', 'getTeacherAssignments');
$router->add('POST', '/subject-assignment/save-teacher-subjects', 'SubjectAssignmentController', 'saveTeacherAssignments');
$router->add('GET', '/subject-assignment/get-class-subjects/{id}', 'SubjectAssignmentController', 'getClassSubjects');
$router->add('POST', '/subject-assignment/save-class-subjects', 'SubjectAssignmentController', 'saveClassSubjects');
$router->add('GET', '/subject-assignment/get-all-class-subjects-grouped', 'SubjectAssignmentController', 'getAllClassSubjectsGrouped');
$router->add('POST', '/subject-assignment/bulk-assign', 'SubjectAssignmentController', 'bulkAssignTeacher');

// Timetable Routes
$router->add('GET', '/timetable', 'TimetableController', 'index');
$router->add('GET', '/timetable/get-data/{id}', 'TimetableController', 'getTeacherData');
$router->add('GET', '/timetable/get-class-data/{id}', 'TimetableController', 'getClassData');
$router->add('POST', '/timetable/store', 'TimetableController', 'store');
$router->add('GET', '/timetable/delete/{id}', 'TimetableController', 'delete');

// Run the router
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
