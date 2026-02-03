<!DOCTYPE html>
<html>
<head>
    <title>Assessments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Assessments</h2>
        
        <?php if (isset($_GET['class_subject_id'])): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Create New Assessment</h5>
                    <form method="POST" action="<?php echo BASE_URL; ?>/assessments/create" class="row g-3">
                        <input type="hidden" name="class_subject_id" value="<?php echo $_GET['class_subject_id']; ?>">
                        <div class="col-md-4">
                            <input type="text" name="name" class="form-control" placeholder="Name (e.g., Mid-Term)" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" step="0.01" name="max_score" class="form-control" placeholder="Max Score (e.g., 100)" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" step="0.01" name="weight" class="form-control" placeholder="Weight % (e.g., 30)" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Create</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php 
            $assessmentController = new \App\Controllers\AssessmentController();
            $assessments = $assessmentController->listByClassSubject($_GET['class_subject_id']);
            ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Max Score</th>
                        <th>Weight</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
            <div class="alert alert-info">Please select a Class-Subject to view assessments. (Go to 'Classes & Subjects' -> 'Assign Subjects' or similar view to link here)</div>
        <?php endif; ?>
    </div>
</body>
</html>
