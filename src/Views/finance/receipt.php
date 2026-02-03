<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .receipt-box { border: 2px solid #000; padding: 20px; max-width: 600px; margin: 0 auto; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="no-print mb-3 text-center">
            <a href="<?php echo BASE_URL; ?>/finance/payment" class="btn btn-secondary">Back</a>
            <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
        </div>

        <div class="receipt-box">
            <h2 class="text-center">School Management System</h2>
            <h4 class="text-center">Payment Receipt</h4>
            <hr>
            <div class="row">
                <div class="col-6">
                    <strong>Receipt No:</strong> <?php echo htmlspecialchars($payment['receipt_number']); ?><br>
                    <strong>Date:</strong> <?php echo $payment['payment_date']; ?>
                </div>
                <div class="col-6 text-end">
                    <strong>Student:</strong> <?php echo htmlspecialchars($payment['first_name'] . ' ' . $payment['last_name']); ?><br>
                    <strong>ID:</strong> <?php echo htmlspecialchars($payment['username']); ?>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-6"><strong>Payment Method:</strong></div>
                <div class="col-6 text-end"><?php echo htmlspecialchars($payment['payment_method']); ?></div>
            </div>
            <div class="row mt-3">
                <div class="col-6"><h4>Amount Paid:</h4></div>
                <div class="col-6 text-end"><h4><?php echo number_format($payment['amount'], 2); ?></h4></div>
            </div>
            <hr>
            <p class="text-center text-muted">Thank you for your payment.</p>
        </div>
    </div>
</body>
</html>
