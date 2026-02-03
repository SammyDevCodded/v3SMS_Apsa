<!DOCTYPE html>
<html>
<head>
    <title>Manage Timetable - <?php echo htmlspecialchars($class['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Timetable: <?php echo htmlspecialchars($class['name']); ?></h3>
            <a href="<?php echo BASE_URL; ?>/timetable" class="btn btn-secondary">Back to List</a>
        </div>



        <!-- Add Entry Form -->
        <div class="card mb-4">
            <div class="card-header">Add Timetable Entry</div>
            <div class="card-body">
                <form action="<?php echo BASE_URL; ?>/timetable/store" method="POST" class="row g-3">
                    <input type="hidden" name="class_id" value="<?php echo $class['id']; ?>">
                    
                    <div class="col-md-2">
                        <label class="form-label">Day</label>
                        <select name="day_of_week" class="form-select" required>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Subject</label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">Select Subject</option>
                            <?php foreach ($classSubjects as $cs): ?>
                                <option value="<?php echo $cs['subject_id']; ?>"><?php echo htmlspecialchars($cs['subject_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Teacher</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">Select Teacher</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['id']; ?>"><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Room</label>
                        <input type="text" name="room" class="form-control" placeholder="Optional">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Add Entry</button>
                    </div>
                </form>
            </div>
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
                                    <div class="card mb-2 border-primary">
                                        <div class="card-body p-2">
                                            <h6 class="card-title mb-1"><?php echo htmlspecialchars($entry['subject_name']); ?></h6>
                                            <p class="card-text small mb-1">
                                                <i class="far fa-clock"></i> <?php echo substr($entry['start_time'], 0, 5) . ' - ' . substr($entry['end_time'], 0, 5); ?>
                                            </p>
                                            <p class="card-text small mb-1 text-muted">
                                                <i class="far fa-user"></i> <?php echo htmlspecialchars($entry['first_name'] . ' ' . $entry['last_name']); ?>
                                            </p>
                                            <?php if($entry['room']): ?>
                                                <p class="card-text small mb-1 text-muted">
                                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($entry['room']); ?>
                                                </p>
                                            <?php endif; ?>
                                            <a href="<?php echo BASE_URL; ?>/timetable/delete/<?php echo $entry['id']; ?>" class="btn btn-danger btn-sm py-0 px-1 float-end" onclick="return confirm('Delete this entry?')">&times;</a>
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
