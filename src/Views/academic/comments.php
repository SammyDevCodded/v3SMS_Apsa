<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manage Report Comments</h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Select Class</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo BASE_URL; ?>/academic/comments" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Select Class...</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['id']; ?>" <?php echo ($classId == $class['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($students)): ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Enter Comments</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo BASE_URL; ?>/academic/comments/save">
                <input type="hidden" name="class_id" value="<?php echo $classId; ?>">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Teacher's Comment</th>
                                <th>Headmaster's Comment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($student['username']); ?></small>
                                </td>
                                <td>
                                    <textarea name="students[<?php echo $student['id']; ?>][teacher]" class="form-control" rows="2"><?php echo htmlspecialchars($student['teacher_comment']); ?></textarea>
                                </td>
                                <td>
                                    <textarea name="students[<?php echo $student['id']; ?>][headmaster]" class="form-control" rows="2"><?php echo htmlspecialchars($student['headmaster_comment']); ?></textarea>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Save Comments</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
