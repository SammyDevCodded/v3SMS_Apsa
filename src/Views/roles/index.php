<!DOCTYPE html>
<html>
<head>
    <title>Manage Roles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/dashboard">School System</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/users">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/roles">Roles</a></li>
                </ul>
                <span class="navbar-text me-3">
                    Logged in as: <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role_name'] ?? 'User'; ?>)
                </span>
                <a href="<?php echo BASE_URL; ?>/logout" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Roles</h2>
        <a href="<?php echo BASE_URL; ?>/roles/create" class="btn btn-primary mb-3">Add New Role</a>
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role): ?>
                <tr>
                    <td><?php echo $role['id']; ?></td>
                    <td><?php echo htmlspecialchars($role['name']); ?></td>
                    <td><?php echo htmlspecialchars($role['description']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/roles/edit/<?php echo $role['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?php echo BASE_URL; ?>/roles/delete/<?php echo $role['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
