<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Payment Receipt</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary shadow-sm me-2">
                <i class="fas fa-print me-2"></i> Print
            </button>
            <a href="<?php echo BASE_URL; ?>/finance/payments/create" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i> New Payment
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4 border-top-primary">
                <div class="card-body p-5">
                    <!-- Receipt Header -->
                    <div class="text-center mb-5">
                        <h2 class="fw-bold text-uppercase text-primary mb-2">School Management System</h2>
                        <p class="text-muted mb-0">123 Education Lane, Knowledge City</p>
                        <p class="text-muted">Tel: +123 456 7890 | Email: finance@school.com</p>
                        <hr class="my-4">
                        <h4 class="fw-bold">PAYMENT RECEIPT</h4>
                    </div>

                    <!-- Receipt Details -->
                    <div class="row mb-4">
                        <div class="col-6">
                            <h6 class="text-muted text-uppercase small fw-bold">Billed To:</h6>
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars(($payment['first_name'] ?? '') . ' ' . ($payment['last_name'] ?? '')); ?></h5>
                            <p class="mb-0">ID: <?php echo htmlspecialchars($payment['admission_number'] ?? ''); ?></p>
                        </div>
                        <div class="col-6 text-end">
                            <h6 class="text-muted text-uppercase small fw-bold">Receipt Info:</h6>
                            <p class="mb-1"><strong>No:</strong> <?php echo htmlspecialchars($payment['receipt_number'] ?? ''); ?></p>
                            <p class="mb-1"><strong>Date:</strong> <?php echo date('d M, Y', strtotime($payment['payment_date'])); ?></p>
                            <p class="mb-0"><strong>Method:</strong> <?php echo htmlspecialchars($payment['payment_method'] ?? ''); ?></p>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="table-responsive mb-4">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th class="text-end">Amount Paid</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['fee_name']); ?></td>
                                        <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($item['fee_type']); ?></span></td>
                                        <td class="text-end fw-bold"><?php echo number_format($item['amount_allocated'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <td colspan="2" class="text-end fw-bold text-uppercase">Total Amount Paid</td>
                                    <td class="text-end fw-bold fs-5"><?php echo number_format($payment['amount'], 2); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Footer -->
                    <div class="row mt-5">
                        <div class="col-6">
                            <p class="mb-0 small text-muted">Received By:</p>
                            <p class="fw-bold border-bottom d-inline-block pb-1" style="min-width: 200px;">
                                <?php echo htmlspecialchars($payment['cashier_first'] . ' ' . $payment['cashier_last']); ?>
                            </p>
                        </div>
                        <div class="col-6 text-end">
                            <p class="mb-0 small text-muted">Authorized Signature</p>
                        </div>
                    </div>
                    
                    <div class="text-center mt-5 pt-4 border-top">
                        <p class="small text-muted fst-italic">Thank you for your payment. Please keep this receipt for your records.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
