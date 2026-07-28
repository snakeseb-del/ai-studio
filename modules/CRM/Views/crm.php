<?php
/** @var array $items */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>CRM</title></head>
<body>
<h1>CRM</h1>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars($item['name'] ?? 'Untitled') ?> — <?= htmlspecialchars($item['company'] ?? '') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
