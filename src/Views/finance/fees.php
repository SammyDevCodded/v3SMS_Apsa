<!DOCTYPE html>
<html>
<head>
    <title>Fee Structures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Fee Structures</h2>
        <a href="<?php echo BASE_URL; ?>/finance" class="btn btn-secondary mb-3">Back</a>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5>Create New Fee</h5>
                <form method="POST" action="<?php echo BASE_URL; ?>/finance/fees/create" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control" placeholder="Fee Name (e.g., Tuition)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="description" class="form-control" placeholder="Description">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Create</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Amount</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fees as $fee): ?>
                <tr>
                    <td><?php echo htmlspecialchars($fee['name']); ?></td>
                    <td><?php echo number_format($fee['amount'], 2); ?></td>
                    <td><?php echo htmlspecialchars($fee['description']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
