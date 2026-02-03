<!DOCTYPE html>
<html>
<head>
    <title>Read Message</title>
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
                    <a href="<?php echo BASE_URL; ?>/messages/compose" class="list-group-item list-group-item-action">Compose</a>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><?php echo htmlspecialchars($message['subject']); ?></h5>
                        <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($message['created_at'])); ?></small>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>From:</strong> <?php echo htmlspecialchars($message['sender_first'] . ' ' . $message['sender_last']); ?><br>
                            <strong>To:</strong> <?php echo htmlspecialchars($message['recipient_first'] . ' ' . $message['recipient_last']); ?>
                        </div>
                        <hr>
                        <div class="message-body">
                            <?php echo nl2br(htmlspecialchars($message['body'])); ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo BASE_URL; ?>/messages/compose?reply_to=<?php echo $message['id']; ?>" class="btn btn-primary">Reply</a>
                        <a href="<?php echo BASE_URL; ?>/messages" class="btn btn-secondary">Back to Inbox</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
