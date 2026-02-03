<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Academic Years</h2>
    </div>

    <div class="row">
        <!-- Create New Year Form -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Create New Year</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>/academic-years/create">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g., 2023-2024" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i> Create Year
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Academic Years List -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Existing Academic Years</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($years as $year): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($year['name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($year['start_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($year['end_date'])); ?></td>
                                    <td>
                                        <?php if ($year['is_active']): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!$year['is_active']): ?>
                                            <form method="POST" action="<?php echo BASE_URL; ?>/academic-years/set-active" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $year['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-success" title="Set as Active">
                                                    <i class="fas fa-check"></i> Activate
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                <i class="fas fa-check"></i> Active
                                            </button>
                                        <?php endif; ?>
                                        
                                        <!-- Archive Button (Optional/Future) -->
                                        <!-- 
                                        <form method="POST" action="<?php echo BASE_URL; ?>/academic-years/archive" style="display:inline;" onsubmit="return confirm('Are you sure you want to archive this year?');">
                                            <input type="hidden" name="id" value="<?php echo $year['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-warning" title="Archive">
                                                <i class="fas fa-archive"></i>
                                            </button>
                                        </form>
                                        -->
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
