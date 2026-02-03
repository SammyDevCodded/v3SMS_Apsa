<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Carry Forward Balances</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Select Terms</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>/finance/carry-forward/preview">
                        
                        <h6 class="fw-bold mb-3">From (Source Term):</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Academic Year</label>
                                <select class="form-select" name="source_year_id" required>
                                    <?php foreach ($years as $year): ?>
                                        <option value="<?php echo $year['id']; ?>"><?php echo htmlspecialchars($year['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Term</label>
                                <select class="form-select" name="source_term_id" required>
                                    <?php foreach ($terms as $term): ?>
                                        <option value="<?php echo $term['id']; ?>"><?php echo htmlspecialchars($term['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-3">To (Target Term):</h6>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Academic Year</label>
                                <select class="form-select" name="target_year_id" required>
                                    <?php foreach ($years as $year): ?>
                                        <option value="<?php echo $year['id']; ?>"><?php echo htmlspecialchars($year['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Term</label>
                                <select class="form-select" name="target_term_id" required>
                                    <?php foreach ($terms as $term): ?>
                                        <option value="<?php echo $term['id']; ?>"><?php echo htmlspecialchars($term['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            This action will calculate all unpaid balances from the Source Term and create new "Arrears" records in the Target Term.
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Preview Balances</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
