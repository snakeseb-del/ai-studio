<?php
/** @var array $items */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Shop</title></head>
<body>
<h1>Shop</h1>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars($item['name'] ?? 'Untitled') ?> — <?= htmlspecialchars($item['price'] ?? '0') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
