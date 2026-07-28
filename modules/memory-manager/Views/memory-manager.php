<?php
/** @var array $memories */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Memory Manager</title></head>
<body>
<h1>Memory Manager</h1>
<ul>
<?php foreach ($memories as $memory): ?>
    <li><?= htmlspecialchars($memory['key'] ?? 'key') ?> = <?= htmlspecialchars($memory['value'] ?? '') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
