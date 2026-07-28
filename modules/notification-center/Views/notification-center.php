<?php
/** @var array $notifications */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Notification Center</title>
</head>
<body>
    <h1>Notification Center</h1>
    <ul>
        <?php foreach ($notifications as $notification): ?>
            <li><?= htmlspecialchars($notification['title'] ?? 'Untitled') ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
