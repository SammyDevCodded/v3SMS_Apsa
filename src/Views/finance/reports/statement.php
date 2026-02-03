<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Student Statement</h1>
        <button onclick="window.print()" class="btn btn-secondary shadow-sm">
            <i class="fas fa-print me-2"></i> Print Statement
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body p-5">
            <!-- Header -->
            <div class="text-center mb-5">
                <h2 class="fw-bold text-uppercase text-primary">School Management System</h2>
                <h4 class="text-muted">Statement of Account</h4>
            </div>

            <!-- Student Info -->
            <div class="row mb-4 bg-light p-3 rounded">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Student Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></p>
                    <p class="mb-0"><strong>Admission No:</strong> <?php echo htmlspecialchars($student['admission_number']); ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1"><strong>Date:</strong> <?php echo date('d M, Y'); ?></p>
                </div>
            </div>

            <!-- Fees Breakdown -->
            <h5 class="fw-bold text-primary mb-3">Fee Breakdown</h5>
            <div class="table-responsive mb-5">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Academic Period</th>
                            <th>Fee Description</th>
                            <th class="text-end">Billed</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalBilled = 0;
                        $totalPaid = 0;
                        $totalBalance = 0;
                        ?>
                        <?php foreach ($fees as $fee): ?>
                            <?php 
                            $balance = $fee['amount_billed'] - $fee['amount_paid'];
                            $totalBilled += $fee['amount_billed'];
                            $totalPaid += $fee['amount_paid'];
                            $totalBalance += $balance;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fee['year_name'] . ' - ' . $fee['term_name']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($fee['name']); ?>
                                    <span class="badge bg-secondary ms-2"><?php echo htmlspecialchars($fee['fee_type']); ?></span>
                                </td>
                                <td class="text-end"><?php echo number_format($fee['amount_billed'], 2); ?></td>
                                <td class="text-end"><?php echo number_format($fee['amount_paid'], 2); ?></td>
                                <td class="text-end fw-bold <?php echo $balance > 0 ? 'text-danger' : 'text-success'; ?>">
                                    <?php echo number_format($balance, 2); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-secondary fw-bold">
                            <td colspan="2" class="text-end">Totals:</td>
                            <td class="text-end"><?php echo number_format($totalBilled, 2); ?></td>
                            <td class="text-end"><?php echo number_format($totalPaid, 2); ?></td>
                            <td class="text-end text-primary"><?php echo number_format($totalBalance, 2); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Payment History -->
            <h5 class="fw-bold text-primary mb-3">Payment History</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Receipt No</th>
                            <th>Method</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($payments)): ?>
                            <tr><td colspan="4" class="text-center text-muted">No payments recorded.</td></tr>
                        <?php else: ?>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?php echo date('d M, Y', strtotime($payment['payment_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($payment['receipt_number']); ?></td>
                                    <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                    <td class="text-end fw-bold">$<?php echo number_format($payment['amount'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
