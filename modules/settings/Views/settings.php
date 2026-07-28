<?php
/** @var array $items */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Settings</title></head>
<body>
<h1>Settings</h1>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars($item['name'] ?? 'Untitled') ?> = <?= htmlspecialchars($item['value'] ?? '') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
