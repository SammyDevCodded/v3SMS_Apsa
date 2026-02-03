<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Confirm Carry Forward</h1>
        <a href="<?php echo BASE_URL; ?>/finance/carry-forward" class="btn btn-secondary shadow-sm">Cancel</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Outstanding Balances Found</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Admission No</th>
                            <th class="text-end">Outstanding Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        foreach ($balances as $balance): 
                            $total += $balance['outstanding_balance'];
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($balance['first_name'] . ' ' . $balance['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($balance['admission_number']); ?></td>
                                <td class="text-end fw-bold text-danger">$<?php echo number_format($balance['outstanding_balance'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-dark">
                            <td colspan="2" class="text-end fw-bold">Total Arrears:</td>
                            <td class="text-end fw-bold">$<?php echo number_format($total, 2); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <form method="POST" action="<?php echo BASE_URL; ?>/finance/carry-forward/process">
                <input type="hidden" name="source_year_id" value="<?php echo $_POST['source_year_id']; ?>">
                <input type="hidden" name="source_term_id" value="<?php echo $_POST['source_term_id']; ?>">
                <input type="hidden" name="target_year_id" value="<?php echo $_POST['target_year_id']; ?>">
                <input type="hidden" name="target_term_id" value="<?php echo $_POST['target_term_id']; ?>">
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle me-2"></i> Confirm & Process
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
