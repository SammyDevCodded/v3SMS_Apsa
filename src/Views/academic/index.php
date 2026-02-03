<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Academic Years</h2>
        <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php \App\Helpers\Flash::display(); ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Create New Academic Year</h6>
                </div>
                <div class="card-body">
                    <form action="<?php echo BASE_URL; ?>/academic-years/create" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. 2023-2024" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Create</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Existing Years</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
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
                                    <td><?php echo htmlspecialchars($year['start_date']); ?></td>
                                    <td><?php echo htmlspecialchars($year['end_date']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $year['is_active'] ? 'success' : 'secondary'; ?>">
                                            <?php echo $year['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/terms?year_id=<?php echo $year['id']; ?>" class="btn btn-sm btn-info text-white">Manage Terms</a>
                                        <?php if (!$year['is_active']): ?>
                                        <form action="<?php echo BASE_URL; ?>/academic-years/set-active" method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo $year['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success" title="Set Active">
                                                <i class="fas fa-check"></i>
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
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
