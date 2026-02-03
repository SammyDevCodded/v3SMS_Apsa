<!DOCTYPE html>
<html>
<head>
    <title>Edit Role</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Role</h2>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo BASE_URL; ?>/roles/update/<?php echo $role['id']; ?>">
            <div class="mb-3">
                <label>Role Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($role['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control"><?php echo htmlspecialchars($role['description']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?php echo BASE_URL; ?>/roles" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
