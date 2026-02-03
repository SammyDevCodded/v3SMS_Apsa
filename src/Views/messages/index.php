<!DOCTYPE html>
<html>
<head>
    <title>Inbox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/../layouts/header.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group">
                    <a href="<?php echo BASE_URL; ?>/messages" class="list-group-item list-group-item-action active">Inbox</a>
                    <a href="<?php echo BASE_URL; ?>/messages/sent" class="list-group-item list-group-item-action">Sent</a>
                    <a href="<?php echo BASE_URL; ?>/messages/compose" class="list-group-item list-group-item-action">Compose</a>
                </div>
            </div>
            <div class="col-md-9">
                <h3>Inbox</h3>

                
                <div class="list-group">
                    <?php if (empty($messages)): ?>
                        <div class="list-group-item">No messages found.</div>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <a href="<?php echo BASE_URL; ?>/messages/read/<?php echo $message['id']; ?>" class="list-group-item list-group-item-action <?php echo !$message['is_read'] ? 'fw-bold bg-light' : ''; ?>">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($message['subject']); ?></h5>
                                    <small><?php echo date('M d, H:i', strtotime($message['created_at'])); ?></small>
                                </div>
                                <p class="mb-1">From: <?php echo htmlspecialchars($message['first_name'] . ' ' . $message['last_name']); ?></p>
                                <small class="text-muted"><?php echo substr(htmlspecialchars($message['body']), 0, 50) . '...'; ?></small>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
