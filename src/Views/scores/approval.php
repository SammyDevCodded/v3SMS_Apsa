<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Score Approval</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pending Submissions</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Assessment</th>
                            <th>Submitted Scores</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($assessments)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No pending submissions found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($assessments as $assessment): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($assessment['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($assessment['class_name']); ?></td>
                                    <td><?php echo htmlspecialchars($assessment['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($assessment['name']); ?></td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?php echo $assessment['submitted_count']; ?> Pending
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="<?php echo BASE_URL; ?>/scores/entry/<?php echo $assessment['id']; ?>" class="btn btn-sm btn-info me-2" target="_blank">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            
                                            <form method="POST" action="<?php echo BASE_URL; ?>/scores/approve" class="me-2">
                                                <input type="hidden" name="assessment_id" value="<?php echo $assessment['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve all submitted scores for this assessment?');">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            
                                            <form method="POST" action="<?php echo BASE_URL; ?>/scores/reject">
                                                <input type="hidden" name="assessment_id" value="<?php echo $assessment['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject and return to teacher?');">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
