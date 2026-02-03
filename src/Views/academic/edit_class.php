<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Class</h1>
        <a href="<?php echo BASE_URL; ?>/classes" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Classes
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Class Details</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo BASE_URL; ?>/classes/update/<?php echo $class['id']; ?>">
                <div class="mb-3">
                    <label for="name" class="form-label">Class Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($class['name']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="level" class="form-label">Level (Sorting Order)</label>
                    <input type="number" class="form-control" id="level" name="level" value="<?php echo htmlspecialchars($class['level']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="grading_scheme_id" class="form-label">Grading Scheme</label>
                    <select class="form-select" id="grading_scheme_id" name="grading_scheme_id">
                        <option value="">Select Grading Scheme (Optional)</option>
                        <?php foreach ($gradingSchemes as $scheme): ?>
                            <option value="<?php echo $scheme['id']; ?>" <?php echo ($class['grading_scheme_id'] == $scheme['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($scheme['name']); ?> (<?php echo ucfirst($scheme['type']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Assigning a grading scheme will automatically apply it to report cards for students in this class.</div>
                </div>

                <div class="mb-3">
                    <label for="capacity" class="form-label">Capacity</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" value="<?php echo htmlspecialchars($class['capacity'] ?? 50); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="Active" <?php echo ($class['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo ($class['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="class_teacher_id" class="form-label">Class Teacher</label>
                    <select class="form-select" id="class_teacher_id" name="class_teacher_id">
                        <option value="">Select Teacher (Optional)</option>
                        <?php if(isset($teachers)): ?>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['id']; ?>" <?php echo ($class['class_teacher_id'] == $teacher['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Class</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
