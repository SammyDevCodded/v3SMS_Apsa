<!DOCTYPE html>
<html>
<head>
    <title>Finance Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/dashboard">School System</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/finance/fees">Fee Structures</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/finance/billing">Student Billing</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/finance/payment">Record Payment</a></li>
                </ul>
                <a href="<?php echo BASE_URL; ?>/logout" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Finance Dashboard</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Fee Structures</div>
                    <div class="card-body">
                        <p class="card-text">Manage tuition and other fees.</p>
                        <a href="<?php echo BASE_URL; ?>/finance/fees" class="btn btn-light btn-sm">Manage</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Billing</div>
                    <div class="card-body">
                        <p class="card-text">Bill students for fees.</p>
                        <a href="<?php echo BASE_URL; ?>/finance/billing" class="btn btn-light btn-sm">Go to Billing</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning text-dark mb-3">
                    <div class="card-header">Payments</div>
                    <div class="card-body">
                        <p class="card-text">Record student payments.</p>
                        <a href="<?php echo BASE_URL; ?>/finance/payments" class="btn btn-light btn-sm">Record Payment</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
