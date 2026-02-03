<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Payment History</h1>
        <a href="<?php echo BASE_URL; ?>/finance/payments/create" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i> Record Payment
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Recent Transactions</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Receipt No</th>
                            <th>Student</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo date('Y-m-d', strtotime($payment['payment_date'])); ?></td>
                                <td><?php echo htmlspecialchars($payment['receipt_number'] ?? ''); ?></td>
                                <td>
                                    <?php echo htmlspecialchars(($payment['first_name'] ?? '') . ' ' . ($payment['last_name'] ?? '')); ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($payment['admission_number'] ?? ''); ?></small>
                                </td>
                                <td class="fw-bold text-success">$<?php echo number_format($payment['amount'] ?? 0, 2); ?></td>
                                <td><?php echo htmlspecialchars($payment['payment_method'] ?? ''); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/finance/payments/receipt/<?php echo $payment['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
