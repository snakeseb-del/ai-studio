<?php
/** @var array $items */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Plugins</title></head>
<body>
<h1>Plugins</h1>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars($item['name'] ?? 'Untitled') ?> — <?= htmlspecialchars($item['status'] ?? 'unknown') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
