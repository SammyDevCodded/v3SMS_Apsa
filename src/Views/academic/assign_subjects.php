<!DOCTYPE html>
<html>
<head>
    <title>Assign Subjects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/dashboard">School System</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/academic-years">Years</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/terms">Terms</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/classes">Classes</a></li>
                </ul>
                <a href="<?php echo BASE_URL; ?>/logout" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Assign Subjects to Class</h2>
        
        <?php if ($activeYear && $activeTerm): ?>
            <div class="alert alert-info">
                Active Session: <strong><?php echo htmlspecialchars($activeYear['name']); ?></strong> - 
                <strong><?php echo htmlspecialchars($activeTerm['name']); ?></strong>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>/classes/assign-subject-post">
                        <div class="mb-3">
                            <label>Class</label>
                            <select name="class_id" class="form-control" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label>Subject</label>
                            <select name="subject_id" class="form-control" required>
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>">
                                        <?php echo htmlspecialchars($subject['name']); ?> 
                                        <?php echo $subject['code'] ? '('.$subject['code'].')' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Teacher (Optional)</label>
                            <select name="teacher_id" class="form-control">
                                <option value="">Select Teacher</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>">
                                        <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Assign Subject</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Please set an Active Academic Year and Term first.</div>
        <?php endif; ?>
    </div>
</body>
</html>
