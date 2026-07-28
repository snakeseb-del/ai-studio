<?php
/** @var array $jobs */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Scheduler</title>
</head>
<body>
    <h1>Scheduler</h1>
    <ul>
        <?php foreach ($jobs as $job): ?>
            <li><?= htmlspecialchars($job['name'] ?? 'Untitled') ?> (<?= htmlspecialchars($job['status'] ?? 'unknown') ?>)</li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
