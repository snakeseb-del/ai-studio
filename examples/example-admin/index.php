<?php
require_once __DIR__ . '/../../bootstrap.php';

$container = ai_studio_container();
$router = $container->get('router_manager');
$modules = $container->get('module_manager')->getModules();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>AI Studio Admin Example</title>
</head>
<body>
    <h1>AI Studio Admin Example</h1>
    <p>Available routes: <?php echo count($router->getRoutes()); ?></p>
    <p>Enabled modules: <?php echo count(array_filter($modules, function($m){ return !empty($m['enabled']); })); ?></p>
</body>
</html>
