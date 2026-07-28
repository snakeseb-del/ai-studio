<?php
/** @var array $workflows */
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Workflow Builder</title></head>
<body>
<h1>Workflow Builder</h1>
<ul>
<?php foreach ($workflows as $workflow): ?>
    <li><?= htmlspecialchars($workflow['name'] ?? 'Untitled') ?> — <?= htmlspecialchars($workflow['status'] ?? 'draft') ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
