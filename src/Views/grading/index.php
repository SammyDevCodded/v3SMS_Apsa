<!DOCTYPE html>
<html>
<head>
    <title>Grading Schemes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/dashboard">School System</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/grading">Grading</a></li>
                </ul>
                <a href="<?php echo BASE_URL; ?>/logout" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Grading Schemes</h2>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5>Create New Scheme</h5>
                <form method="POST" action="<?php echo BASE_URL; ?>/grading/create" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control" placeholder="Scheme Name (e.g., WAEC)" required>
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-control">
                            <option value="letter">Letter Grade (A, B, C)</option>
                            <option value="number">Number Grade (1, 2, 3)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="description" class="form-control" placeholder="Description">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Create</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schemes as $scheme): ?>
                <tr>
                    <td><?php echo htmlspecialchars($scheme['name']); ?></td>
                    <td><?php echo ucfirst($scheme['type']); ?></td>
                    <td><?php echo htmlspecialchars($scheme['description']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/grading/rules/<?php echo $scheme['id']; ?>" class="btn btn-sm btn-info">Manage Rules</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
