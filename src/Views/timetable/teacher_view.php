<!DOCTYPE html>
<html>
<head>
    <title>My Timetable - <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>My Timetable</h3>
            <a href="<?php echo BASE_URL; ?>/timetable" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <!-- Timetable Grid -->
        <div class="row">
            <?php 
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            foreach ($days as $day): 
                $dayEntries = array_filter($entries, function($e) use ($day) {
                    return $e['day_of_week'] === $day;
                });
            ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header text-center fw-bold bg-light">
                            <?php echo $day; ?>
                        </div>
                        <div class="card-body p-2">
                            <?php if (empty($dayEntries)): ?>
                                <p class="text-muted text-center small">No classes</p>
                            <?php else: ?>
                                <?php foreach ($dayEntries as $entry): ?>
                                    <div class="card mb-2 border-info">
                                        <div class="card-body p-2">
                                            <h6 class="card-title mb-1"><?php echo htmlspecialchars($entry['subject_name']); ?></h6>
                                            <p class="card-text small mb-1 fw-bold">
                                                <?php echo htmlspecialchars($entry['class_name']); ?>
                                            </p>
                                            <p class="card-text small mb-1">
                                                <i class="far fa-clock"></i> <?php echo substr($entry['start_time'], 0, 5) . ' - ' . substr($entry['end_time'], 0, 5); ?>
                                            </p>
                                            <?php if($entry['room']): ?>
                                                <p class="card-text small mb-1 text-muted">
                                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($entry['room']); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
