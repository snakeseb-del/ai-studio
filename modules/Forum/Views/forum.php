<?php
/** @var array $items */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Forum</title></head>
<body>
<h1>Forum</h1>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars($item['title'] ?? 'Untitled') ?> — <?= (int) ($item['replies'] ?? 0) ?> replies</li>
<?php endforeach; ?>
</ul>
</body>
</html>
