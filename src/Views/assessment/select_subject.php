<!DOCTYPE html>
<html>
<head>
    <title>Select Subject - Assessment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Select Subject for Assessment</h2>
            <a href="<?php echo BASE_URL; ?>/assessment" class="btn btn-secondary">Back</a>
        </div>

        <div class="card">
            <div class="card-header">
                Exam Session: <strong><?php echo htmlspecialchars($session['name']); ?></strong>
            </div>
            <div class="card-body">
                <?php if (empty($subjects)): ?>
                    <div class="alert alert-info">No subjects found assigned to you for this session.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($subjects as $subject): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($subject['subject_name']); ?></h5>
                                        <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($subject['class_name']); ?></h6>
                                        <p class="card-text">
                                            <small>Code: <?php echo htmlspecialchars($subject['subject_code']); ?></small><br>
                                            <small>Type: <?php echo ucfirst($subject['assessment_type'] ?? 'Combined'); ?></small>
                                        </p>
                                        <a href="<?php echo BASE_URL; ?>/assessment/enter-scores/<?php echo $subject['id']; ?>" class="btn btn-primary w-100">
                                            Enter Scores
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
