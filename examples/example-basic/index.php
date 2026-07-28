<?php
require_once __DIR__ . '/../../bootstrap.php';

// Basic AI Studio integration example
$container = ai_studio_container();
$moduleManager = $container->get('module_manager');
$modules = $moduleManager->getModules();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>AI Studio Example Basic</title>
</head>
<body>
    <h1>AI Development Studio - Example Basic</h1>
    <p>Modules discovered: <?php echo count($modules); ?></p>
</body>
</html>
