<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill Student</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; }
        input, select { padding: 0.5rem; width: 100%; max-width: 300px; }
        button { padding: 0.5rem 1rem; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Bill Student</h1>
    <a href="<?php echo BASE_URL; ?>/finance">Back to Finance</a>

    <form action="<?php echo BASE_URL; ?>/finance/bill" method="POST" style="margin-top: 2rem;">
        <div class="form-group">
            <label>Student ID</label>
            <input type="number" name="student_id" required placeholder="Enter Student ID">
        </div>
        <div class="form-group">
            <label>Fee Structure</label>
            <select name="fee_structure_id" required>
                <?php foreach ($fees as $fee): ?>
                    <option value="<?php echo $fee['id']; ?>">
                        <?php echo htmlspecialchars($fee['name']); ?> - <?php echo $fee['amount']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit">Bill Student</button>
    </form>
</body>
</html>
