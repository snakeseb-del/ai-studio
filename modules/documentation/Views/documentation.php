<?php
/** @var array $docs */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Documentation</title></head>
<body>
<h1>Documentation</h1>
<ul>
<?php foreach ($docs as $doc): ?>
    <li><?= htmlspecialchars($doc['title'] ?? 'Untitled') ?> (<?= htmlspecialchars($doc['category'] ?? 'general') ?>)</li>
<?php endforeach; ?>
</ul>
</body>
</html>
