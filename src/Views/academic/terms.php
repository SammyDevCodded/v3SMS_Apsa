<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Terms</h2>
        <a href="<?php echo BASE_URL; ?>/academic-years" class="btn btn-secondary">Back to Years</a>
    </div>

    <?php \App\Helpers\Flash::display(); ?>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Create New Term</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo BASE_URL; ?>/terms/create" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year_id" class="form-select" required>
                        <option value="">Select Year</option>
                        <?php foreach ($years as $year): ?>
                            <option value="<?php echo $year['id']; ?>"><?php echo htmlspecialchars($year['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Term Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g., Term 1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Create</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Existing Terms</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Term</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($terms as $term): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($term['academic_year_name']); ?></td>
                            <td><?php echo htmlspecialchars($term['name']); ?></td>
                            <td><?php echo $term['start_date']; ?></td>
                            <td><?php echo $term['end_date']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $term['is_active'] ? 'success' : 'secondary'; ?>">
                                    <?php echo $term['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!$term['is_active']): ?>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/terms/set-active" style="display:inline;">
                                        <input type="hidden" name="id" value="<?php echo $term['id']; ?>">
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
