<!DOCTYPE html>
<html>
<head>
    <title>Student Billing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Bill Student</h2>
        <a href="<?php echo BASE_URL; ?>/finance" class="btn btn-secondary mb-3">Back</a>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Student billed successfully!</div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/finance/billing/create">
                    <div class="mb-3">
                        <label>Student</label>
                        <select name="student_id" class="form-control" required>
                            <option value="">Select Student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>">
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?> 
                                    (<?php echo htmlspecialchars($student['username']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label>Fee Type</label>
                        <select name="fee_structure_id" class="form-control" required>
                            <option value="">Select Fee</option>
                            <?php foreach ($fees as $fee): ?>
                                <option value="<?php echo $fee['id']; ?>">
                                    <?php echo htmlspecialchars($fee['name']); ?> - <?php echo number_format($fee['amount'], 2); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Bill Student</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
