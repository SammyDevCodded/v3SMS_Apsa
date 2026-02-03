<?php
// verify_delete_assessment.php

require_once __DIR__ . '/src/Config/Database.php';
require_once __DIR__ . '/src/Models/ExamSession.php';

use App\Models\ExamSession;
use App\Config\Database;

// 1. Create a dummy session
$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("INSERT INTO exam_sessions (academic_year_id, term_id, name, start_date, end_date, status) VALUES (1, 1, 'Test Delete Session', '2024-01-01', '2024-01-10', 'active')");
$stmt->execute();
$sessionId = $conn->lastInsertId();

echo "Created test session with ID: " . $sessionId . "\n";

// 2. Verify it exists
$model = new ExamSession();
$session = $model->findById($sessionId);

if ($session) {
    echo "Session found in database.\n";
} else {
    echo "Error: Session not found immediately after creation.\n";
    exit;
}

// 3. Delete it using the model
echo "Attempting to delete session...\n";
if ($model->delete($sessionId)) {
    echo "Delete method returned true.\n";
} else {
    echo "Delete method returned false.\n";
}

// 4. Verify it is gone
$session = $model->findById($sessionId);
if (!$session) {
    echo "SUCCESS: Session successfully deleted from database.\n";
} else {
    echo "FAILURE: Session still exists in database.\n";
}
