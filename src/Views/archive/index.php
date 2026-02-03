<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Archive & System Logs</h1>
        <a href="<?php echo BASE_URL; ?>/archive/export?<?php echo http_build_query($_GET); ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Export Report
        </a>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Archive</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo BASE_URL; ?>/archive">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select name="category" id="category" class="form-select">
                            <option value="">All Categories</option>
                            <option value="ACADEMIC" <?php echo ($filters['category'] == 'ACADEMIC') ? 'selected' : ''; ?>>Academic</option>
                            <option value="FINANCE" <?php echo ($filters['category'] == 'FINANCE') ? 'selected' : ''; ?>>Finance</option>
                            <option value="USER" <?php echo ($filters['category'] == 'USER') ? 'selected' : ''; ?>>User Management</option>
                            <option value="AUTH" <?php echo ($filters['category'] == 'AUTH') ? 'selected' : ''; ?>>Authentication</option>
                            <option value="ASSESSMENT" <?php echo ($filters['category'] == 'ASSESSMENT') ? 'selected' : ''; ?>>Assessment</option>
                            <option value="GRADING" <?php echo ($filters['category'] == 'GRADING') ? 'selected' : ''; ?>>Grading</option>
                            <option value="REPORT_CARD" <?php echo ($filters['category'] == 'REPORT_CARD') ? 'selected' : ''; ?>>Report Card</option>
                            <option value="SYSTEM" <?php echo ($filters['category'] == 'SYSTEM') ? 'selected' : ''; ?>>System</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="user_id" class="form-label">User</label>
                        <select name="user_id" id="user_id" class="form-select">
                            <option value="">All Users</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>" <?php echo ($filters['user_id'] == $user['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($user['username'] . ' (' . $user['first_name'] . ' ' . $user['last_name'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="term_id" class="form-label">Term</label>
                        <select name="term_id" id="term_id" class="form-select">
                            <option value="">All Terms</option>
                            <?php foreach ($terms as $term): ?>
                                <option value="<?php echo $term['id']; ?>" <?php echo ($filters['term_id'] == $term['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($term['name'] . ' (' . $term['year'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" value="<?php echo htmlspecialchars($filters['search']); ?>" placeholder="Search details...">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="date_from" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" value="<?php echo htmlspecialchars($filters['date_from']); ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="date_to" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" value="<?php echo htmlspecialchars($filters['date_to']); ?>">
                    </div>
                    <div class="col-md-6 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i> Filter</button>
                        <a href="<?php echo BASE_URL; ?>/archive" class="btn btn-secondary"><i class="fas fa-undo me-1"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>User</th>
                            <th>Term</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No records found matching your criteria.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?php echo date('M d, Y H:i', strtotime($log['created_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            $colors = [
                                                'ACADEMIC' => 'info',
                                                'FINANCE' => 'success',
                                                'USER' => 'warning',
                                                'SYSTEM' => 'secondary',
                                                'ASSESSMENT' => 'primary',
                                                'REPORT_CARD' => 'dark',
                                                'AUTH' => 'danger',
                                                'GRADING' => 'primary'
                                            ];
                                            echo $colors[$log['category']] ?? 'secondary';
                                        
                                        ?>">
                                            <?php echo htmlspecialchars($log['category']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($log['username']); ?></td>
                                    <td><?php echo htmlspecialchars($log['term_name'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($log['action']); ?></td>
                                    <td>
                                        <?php 
                                            $details = $log['details'];
                                            if (strlen($details) > 50) {
                                                echo htmlspecialchars(substr($details, 0, 50)) . '...';
                                            } else {
                                                echo htmlspecialchars($details);
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info btn-circle view-details" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailsModal"
                                                data-date="<?php echo date('M d, Y H:i', strtotime($log['created_at'])); ?>"
                                                data-category="<?php echo htmlspecialchars($log['category']); ?>"
                                                data-user="<?php echo htmlspecialchars($log['username']); ?>"
                                                data-action="<?php echo htmlspecialchars($log['action']); ?>"
                                                data-details="<?php echo htmlspecialchars($log['details']); ?>"
                                                data-ip="<?php echo htmlspecialchars($log['ip_address']); ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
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

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">Log Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Date:</strong> <span id="modal-date"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>Category:</strong> <span id="modal-category"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>User:</strong> <span id="modal-user"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>IP Address:</strong> <span id="modal-ip"></span>
                    </div>
                </div>
                <div class="mb-3">
                    <strong>Action:</strong>
                    <p id="modal-action" class="text-muted"></p>
                </div>
                <div class="mb-3">
                    <strong>Full Details:</strong>
                    <div class="bg-light p-3 rounded border" style="max-height: 300px; overflow-y: auto;">
                        <pre id="modal-details" class="mb-0" style="white-space: pre-wrap;"></pre>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailsModal = document.getElementById('detailsModal');
    detailsModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        
        const date = button.getAttribute('data-date');
        const category = button.getAttribute('data-category');
        const user = button.getAttribute('data-user');
        const action = button.getAttribute('data-action');
        const details = button.getAttribute('data-details');
        const ip = button.getAttribute('data-ip');
        
        detailsModal.querySelector('#modal-date').textContent = date;
        detailsModal.querySelector('#modal-category').textContent = category;
        detailsModal.querySelector('#modal-user').textContent = user;
        detailsModal.querySelector('#modal-action').textContent = action;
        detailsModal.querySelector('#modal-details').textContent = details;
        detailsModal.querySelector('#modal-ip').textContent = ip;
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
