<!DOCTYPE html>
<html>
<head>
    <title>Record Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Record Payment</h2>
        <a href="<?php echo BASE_URL; ?>/finance" class="btn btn-secondary mb-3">Back</a>

        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/finance/payment/search">
                    <div class="input-group">
                        <input type="text" name="student_id" class="form-control" placeholder="Enter Student ID (User ID)" required>
                        <button type="submit" class="btn btn-primary">Search Fees</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (isset($fees) && !empty($fees)): ?>
            <h4>Outstanding Fees for <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Fee</th>
                        <th>Billed</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fees as $fee): ?>
                    <?php $balance = $fee['amount_billed'] - $fee['amount_paid']; ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fee['fee_name']); ?></td>
                        <td><?php echo number_format($fee['amount_billed'], 2); ?></td>
                        <td><?php echo number_format($fee['amount_paid'], 2); ?></td>
                        <td><?php echo number_format($balance, 2); ?></td>
                        <td>
                            <?php if ($balance > 0): ?>
                                <form method="POST" action="<?php echo BASE_URL; ?>/finance/payment/record" class="row g-2 align-items-center">
                                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                    <input type="hidden" name="student_fee_id" value="<?php echo $fee['id']; ?>">
                                    <div class="col-auto">
                                        <input type="number" step="0.01" name="amount" class="form-control form-control-sm" 
                                               placeholder="Amount" max="<?php echo $balance; ?>" required>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-sm btn-success">Pay</button>
                                    </div>
                                </form>
                            <?php else: ?>
                                <span class="badge bg-success">Paid</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif (isset($fees)): ?>
            <div class="alert alert-info">No fees found for this student.</div>
        <?php endif; ?>
    </div>
</body>
</html>
