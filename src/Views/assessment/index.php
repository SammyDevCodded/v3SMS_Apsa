<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Assessment Dashboard</h2>
        <?php if (isset($_SESSION['role_name']) && ($_SESSION['role_name'] === 'Super Admin' || $_SESSION['role_name'] === 'School Admin')): ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSessionModal">
                <i class="fas fa-plus"></i> New Exam Session
            </button>
        <?php endif; ?>
    </div>

    <?php \App\Helpers\Flash::display(); ?>

    <!-- Exam Sessions List -->
    <div class="card mb-4">
        <div class="card-header">Exam Sessions</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $session): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($session['name']); ?></td>
                                <td><?php echo htmlspecialchars($session['year_name']); ?></td>
                                <td><?php echo htmlspecialchars($session['term_name']); ?></td>
                                <td>
                                    <?php echo date('M d', strtotime($session['start_date'])) . ' - ' . date('M d', strtotime($session['end_date'])); ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $session['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($session['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($session['status'] === 'active'): ?>
                                        <a href="<?php echo BASE_URL; ?>/assessment/enter-scores-select/<?php echo $session['id']; ?>" class="btn btn-sm btn-info text-white">
                                            <i class="fas fa-edit"></i> Enter Scores
                                        </a>
                                    <?php endif; ?>
                                    <?php if (isset($_SESSION['role_name']) && ($_SESSION['role_name'] === 'Super Admin' || $_SESSION['role_name'] === 'School Admin')): ?>
                                        <form action="<?php echo BASE_URL; ?>/assessment/delete-session/<?php echo $session['id']; ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this assessment? This action cannot be undone.');">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create Session Modal -->
<div class="modal fade" id="createSessionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo BASE_URL; ?>/assessment/create-session" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Create Exam Session</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Session Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. End of Term 1 Exams" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Session</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<script>
// Move modal to body to avoid stacking context issues with .fade-in
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('createSessionModal');
    if (modal) {
        document.body.appendChild(modal);
    }
});
</script>
