<!DOCTYPE html>
<html>
<head>
    <title>Compose Message</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group">
                    <a href="<?php echo BASE_URL; ?>/messages" class="list-group-item list-group-item-action">Inbox</a>
                    <a href="<?php echo BASE_URL; ?>/messages/sent" class="list-group-item list-group-item-action">Sent</a>
                    <a href="<?php echo BASE_URL; ?>/messages/compose" class="list-group-item list-group-item-action active">Compose</a>
                </div>
            </div>
            <div class="col-md-9">
                <h3>Compose Message</h3>
                
                <div class="card">
                    <div class="card-body">
                        <form action="<?php echo BASE_URL; ?>/messages/store" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Recipient</label>
                                <select name="recipient_id" class="form-select" required>
                                    <option value="">Select Recipient</option>
                                    <?php if ($_SESSION['role'] === 'Super Admin' || $_SESSION['role'] === 'School Admin'): ?>
                                        <option value="all_teachers" class="fw-bold">-- All Teachers --</option>
                                    <?php endif; ?>
                                    
                                    <optgroup label="Admins">
                                        <?php foreach ($admins as $admin): ?>
                                            <option value="<?php echo $admin['id']; ?>"><?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    
                                    <optgroup label="Teachers">
                                        <?php foreach ($teachers as $teacher): ?>
                                            <option value="<?php echo $teacher['id']; ?>"><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea name="body" class="form-control" rows="10" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
