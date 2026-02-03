<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Enter Scores</h1>
        <a href="<?php echo BASE_URL; ?>/assessments" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Assessments
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <?php echo htmlspecialchars($assessment['name']); ?> 
                (Max: <?php echo $assessment['max_score']; ?>)
            </h6>
        </div>
        <div class="card-body">
            <?php
            // Check if any scores are submitted or approved to lock the form
            $isLocked = false;
            $statusLabel = 'Draft';
            $statusColor = 'secondary';
            
            foreach ($scoresMap as $s) {
                if ($s['status'] === 'submitted') {
                    $isLocked = true;
                    $statusLabel = 'Submitted';
                    $statusColor = 'primary';
                    break;
                } elseif ($s['status'] === 'approved') {
                    $isLocked = true;
                    $statusLabel = 'Approved';
                    $statusColor = 'success';
                    break;
                }
            }
            
            // Admin can edit anyway? Maybe not for now to enforce workflow.
            ?>
            
            <div class="mb-3">
                <span class="badge bg-<?php echo $statusColor; ?> fs-6">Status: <?php echo $statusLabel; ?></span>
                <?php if ($isLocked): ?>
                    <div class="alert alert-info mt-2">
                        <i class="fas fa-lock me-2"></i> Scores are locked because they have been submitted or approved.
                    </div>
                <?php endif; ?>
            </div>

            <form method="POST" action="<?php echo BASE_URL; ?>/scores/save">
                <input type="hidden" name="assessment_id" value="<?php echo $assessmentId; ?>">
                
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Admission No.</th>
                                <th>Score (Max: <?php echo $assessment['max_score']; ?>)</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <?php 
                                $currentScore = isset($scoresMap[$student['id']]) ? $scoresMap[$student['id']]['score_obtained'] : '';
                                $currentRemark = isset($scoresMap[$student['id']]) ? $scoresMap[$student['id']]['remarks'] : '';
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['admission_number']); ?></td>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="<?php echo $assessment['max_score']; ?>" 
                                               class="form-control" name="scores[<?php echo $student['id']; ?>]" 
                                               value="<?php echo $currentScore; ?>" 
                                               <?php echo $isLocked ? 'readonly' : ''; ?>>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="remarks[<?php echo $student['id']; ?>]" 
                                               value="<?php echo htmlspecialchars($currentRemark); ?>"
                                               <?php echo $isLocked ? 'readonly' : ''; ?>>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!$isLocked): ?>
                    <div class="mt-4">
                        <button type="submit" name="action" value="save_draft" class="btn btn-secondary me-2">
                            <i class="fas fa-save me-2"></i> Save Draft
                        </button>
                        <button type="submit" name="action" value="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to submit? You will not be able to edit scores after submission.');">
                            <i class="fas fa-check-circle me-2"></i> Submit for Approval
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
