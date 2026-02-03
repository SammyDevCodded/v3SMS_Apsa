<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Enter Scores</h3>
        <div>
            <button class="btn btn-success" onclick="saveScores()">
                <i class="fas fa-save"></i> Save Draft
            </button>
            <a href="<?php echo BASE_URL; ?>/assessment" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <?php \App\Helpers\Flash::display(); ?>

    <div class="card">
        <div class="card-body">
            <form id="scoreForm">
                <input type="hidden" id="classSubjectId" value="<?php echo $classSubjectId; ?>">
                <input type="hidden" id="sessionId" value="<?php echo $activeSession['id']; ?>">
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Admission No</th>
                                <th>Student Name</th>
                                <th>Class Score (30%)</th>
                                <th>Exam Score (70%)</th>
                                <th>Total (100%)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr data-student-id="<?php echo $student['student_id']; ?>">
                                    <td><?php echo htmlspecialchars($student['admission_number']); ?></td>
                                    <td><?php echo htmlspecialchars($student['last_name'] . ' ' . $student['first_name']); ?></td>
                                    <td>
                                        <input type="number" class="form-control score-input class-score" 
                                               value="<?php echo $student['class_score']; ?>" 
                                               min="0" max="100" step="0.01"
                                               <?php echo ($student['status'] === 'submitted' || $student['status'] === 'approved') ? 'disabled' : ''; ?>
                                               onchange="calculateTotal(this)">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control score-input exam-score" 
                                               value="<?php echo $student['exam_score']; ?>" 
                                               min="0" max="100" step="0.01"
                                               <?php echo ($student['status'] === 'submitted' || $student['status'] === 'approved') ? 'disabled' : ''; ?>
                                               onchange="calculateTotal(this)">
                                    </td>
                                    <td class="total-cell">
                                        <?php 
                                            $total = ($student['class_score'] * 0.3) + ($student['exam_score'] * 0.7);
                                            echo number_format($total, 2);
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $student['status'] === 'approved' ? 'success' : 
                                                ($student['status'] === 'submitted' ? 'info' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($student['status'] ?? 'Draft'); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </form>
            
            <div class="mt-3 d-flex justify-content-end">
                <?php if (!empty($students) && $students[0]['status'] !== 'submitted' && $students[0]['status'] !== 'approved'): ?>
                    <form action="<?php echo BASE_URL; ?>/assessment/submit-scores" method="POST" class="me-2">
                        <input type="hidden" name="class_subject_id" value="<?php echo $classSubjectId; ?>">
                        <input type="hidden" name="session_id" value="<?php echo $activeSession['id']; ?>">
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to submit? You will not be able to edit scores after this.')">
                            Submit Scores
                        </button>
                    </form>
                <?php endif; ?>

                <?php if (isset($_SESSION['role_name']) && ($_SESSION['role_name'] === 'Super Admin' || $_SESSION['role_name'] === 'School Admin') && !empty($students) && $students[0]['status'] === 'submitted'): ?>
                    <form action="<?php echo BASE_URL; ?>/assessment/approve-scores" method="POST">
                        <input type="hidden" name="class_subject_id" value="<?php echo $classSubjectId; ?>">
                        <input type="hidden" name="session_id" value="<?php echo $activeSession['id']; ?>">
                        <button type="submit" class="btn btn-success">
                            Approve Scores
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function calculateTotal(input) {
        const row = input.closest('tr');
        const classScore = parseFloat(row.querySelector('.class-score').value) || 0;
        const examScore = parseFloat(row.querySelector('.exam-score').value) || 0;
        
        // Hardcoded weights for now (30/70) - ideally fetch from config
        const total = (classScore * 0.3) + (examScore * 0.7);
        row.querySelector('.total-cell').innerText = total.toFixed(2);
    }

    function saveScores() {
        const rows = document.querySelectorAll('tbody tr');
        const scores = [];
        const classSubjectId = document.getElementById('classSubjectId').value;
        const sessionId = document.getElementById('sessionId').value;

        rows.forEach(row => {
            const studentId = row.dataset.studentId;
            const classScore = row.querySelector('.class-score').value;
            const examScore = row.querySelector('.exam-score').value;
            
            if (classScore || examScore) {
                scores.push({
                    student_id: studentId,
                    class_subject_id: classSubjectId,
                    exam_session_id: sessionId,
                    class_score: classScore,
                    exam_score: examScore
                });
            }
        });

        fetch('<?php echo BASE_URL; ?>/assessment/save-scores', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ scores: scores })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show toast via global function if available, or alert
                if (typeof showToast === 'function') {
                    showToast('Scores saved successfully', 'success');
                } else {
                    alert('Scores saved successfully');
                }
            } else {
                alert('Error saving scores: ' + (data.message || 'Unknown error'));
            }
        });
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
