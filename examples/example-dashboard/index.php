<?php
require_once __DIR__ . '/../../bootstrap.php';

$container = ai_studio_container();
$moduleManager = $container->get('module_manager');
$moduleManager->discoverModules(AI_STUDIO_PATH . '/modules');
$available = array_keys($moduleManager->getDiscovered());
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>AI Studio Dashboard Example</title>
</head>
<body>
    <h1>AI Studio Dashboard Example</h1>
    <p>Discovered modules:</p>
    <ul>
        <?php foreach ($available as $module): ?>
            <li><?php echo htmlspecialchars($module); ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
