<?php
/** @var array $insights */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>UX Analyzer</title>
</head>
<body>
    <h1>UX Analyzer</h1>
    <ul>
        <?php foreach ($insights as $insight): ?>
            <li><?= htmlspecialchars($insight['title'] ?? 'Untitled') ?> — <?= (int) ($insight['score'] ?? 0) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
