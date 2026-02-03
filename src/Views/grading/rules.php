<!DOCTYPE html>
<html>
<head>
    <title>Grading Rules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Grading Rules</h2>
        <a href="<?php echo BASE_URL; ?>/grading" class="btn btn-secondary mb-3">Back to Schemes</a>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5>Add Rule</h5>
                <form method="POST" action="<?php echo BASE_URL; ?>/grading/add-rule" class="row g-3">
                    <input type="hidden" name="scheme_id" value="<?php echo $schemeId; ?>">
                    <div class="col-md-2">
                        <input type="text" name="grade_label" class="form-control" placeholder="Label (e.g., A)" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="min_score" class="form-control" placeholder="Min Score" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="max_score" class="form-control" placeholder="Max Score" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="remark" class="form-control" placeholder="Remark (e.g., Excellent)">
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="gpa_point" class="form-control" placeholder="GPA Point">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Label</th>
                    <th>Range</th>
                    <th>Remark</th>
                    <th>GPA Point</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rules as $rule): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rule['grade_label']); ?></td>
                    <td><?php echo $rule['min_score'] . ' - ' . $rule['max_score']; ?></td>
                    <td><?php echo htmlspecialchars($rule['remark']); ?></td>
                    <td><?php echo $rule['gpa_point']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
