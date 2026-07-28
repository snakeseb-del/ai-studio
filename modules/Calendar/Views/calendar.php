<?php
/** @var array $items */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Calendar</title></head>
<body>
<h1>Calendar</h1>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars($item['title'] ?? 'Untitled') ?> — <?= htmlspecialchars($item['date'] ?? '') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
