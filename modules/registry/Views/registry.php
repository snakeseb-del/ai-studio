<?php
/** @var array $entries */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Registry</title>
</head>
<body>
    <h1>Registry</h1>
    <ul>
        <?php foreach ($entries as $entry): ?>
            <li><?= htmlspecialchars($entry['name'] ?? 'Untitled') ?> = <?= htmlspecialchars($entry['value'] ?? '') ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
