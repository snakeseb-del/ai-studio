<?php
/** @var array $plugins */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Plugin Manager</title></head>
<body>
<h1>Plugin Manager</h1>
<ul>
<?php foreach ($plugins as $plugin): ?>
    <li><?= htmlspecialchars($plugin['name'] ?? 'Untitled') ?> — <?= htmlspecialchars($plugin['status'] ?? 'unknown') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
