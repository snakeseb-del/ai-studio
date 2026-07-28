<?php
/** @var array $items */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Marketplace</title></head>
<body>
<h1>Marketplace</h1>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars($item['name'] ?? 'Untitled') ?> — <?= htmlspecialchars($item['category'] ?? 'general') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
